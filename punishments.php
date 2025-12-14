<?php
require_once 'db.php';

// Only logged-in users can access
if(!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

// Get current user role
$teacher_id = $_SESSION['teacher_id'];
$stmt = $conn->prepare("SELECT role, name FROM teachers WHERE id=?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result_role = $stmt->get_result();
$current_user = $result_role->fetch_assoc();

// Check if user exists
if(!$current_user) {
    header("Location: login.php");
    exit;
}

$role = $current_user['role'] ?? 'teacher';
$teacher_name = $current_user['name'] ?? '';

// Add punishment (only dean or admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_punishment']) && ($role == 'dean' || $role == 'admin')) {
    $student_id = $_POST['student_id'];
    $duration_days = intval($_POST['duration_days']);
    $fine = $_POST['fine'] ?? '';
    $description = $_POST['description'];

    if (!empty($student_id)) {
        $stmt = $conn->prepare("INSERT INTO punishments (student_id, teacher_id, duration_days, fine, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiss", $student_id, $teacher_id, $duration_days, $fine, $description);
        $stmt->execute();
    }
}

// Delete punishment (only dean/admin who added it or admin)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt_check = $conn->prepare("SELECT teacher_id FROM punishments WHERE id=?");
    $stmt_check->bind_param("i", $id);
    $stmt_check->execute();
    $punishment_check = $stmt_check->get_result()->fetch_assoc();

    if($role == 'admin' || ($role == 'dean' && $punishment_check['teacher_id'] == $teacher_id)) {
        $stmt_del = $conn->prepare("DELETE FROM punishments WHERE id=?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();
    }
}

// Fetch punishments
if($role == 'teacher') {
    $result = $conn->query("
        SELECT p.id, p.student_id, p.teacher_id, p.duration_days, p.fine, p.description, s.name AS student_name
        FROM punishments p
        JOIN students s ON p.student_id = s.id
        ORDER BY p.id DESC
    ");
} else {
    $result = $conn->query("
        SELECT p.id, p.student_id, p.teacher_id, p.duration_days, p.fine, p.description,
               s.name AS student_name, t.name AS added_by
        FROM punishments p
        JOIN students s ON p.student_id = s.id
        JOIN teachers t ON p.teacher_id = t.id
        ORDER BY p.id DESC
    ");
}

// Fetch all students for dropdown (dean/admin)
$students = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Punishments | SVM System</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php include 'navbar.php'; ?>

<div class="max-w-6xl mx-auto mt-24 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">Punishments</h2>

    <?php if($role == 'dean' || $role == 'admin'): ?>
    <!-- Add punishment form -->
    <form method="POST" class="grid grid-cols-6 gap-4 mb-6">
        <select name="student_id" class="border rounded p-2 col-span-2" required>
            <option value="">Select Student</option>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endwhile; ?>
        </select>
        <input type="number" name="duration_days" placeholder="Duration (days)" class="border rounded p-2 col-span-1">
        <input type="text" name="fine" placeholder="Fine (if any)" class="border rounded p-2 col-span-1">
        <textarea name="description" placeholder="Description" class="border rounded p-2 col-span-6"></textarea>
        <button type="submit" name="add_punishment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded col-span-1">Add</button>
    </form>
    <?php endif; ?>

    <!-- Punishments Table -->
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration (days)</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fine</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                <?php if($role != 'teacher'): ?>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Added By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['student_name']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['duration_days']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['fine']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['description']) ?></td>
                    <?php if($role != 'teacher'): ?>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['added_by']) ?></td>
                    <td class="px-6 py-4">
                        <a href="punishments.php?delete=<?= $row['id'] ?>" class="text-red-500 hover:text-red-700">Delete</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="<?= $role == 'teacher' ? 4 : 6 ?>" class="px-6 py-4 text-center text-gray-500">No punishments found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
