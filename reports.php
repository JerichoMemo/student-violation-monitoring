<?php
require_once 'db.php';
if(!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$role = isset($_SESSION['teacher_role']) ? $_SESSION['teacher_role'] : 'teacher';
$teacher_id = $_SESSION['teacher_id'];

// Add report
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_report'])) {
    $student_id = $_POST['student_id'];
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO reports (student_id, teacher_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $student_id, $teacher_id, $comment);
    $stmt->execute();
}

// Delete report
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($role==='admin') {
        $conn->query("DELETE FROM reports WHERE id=$id");
    } else {
        $conn->query("DELETE FROM reports WHERE id=$id AND teacher_id=$teacher_id");
    }
}

// Fetch reports
$result = $conn->query("
    SELECT r.*, s.name AS student_name, t.name AS teacher_name
    FROM reports r
    JOIN students s ON r.student_id = s.id
    JOIN teachers t ON r.teacher_id = t.id
    ORDER BY r.created_at DESC
");

// Fetch students for dropdown
$students = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports | SVM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php include 'navbar.php'; ?>

<div class="max-w-6xl mx-auto mt-24 bg-white shadow-md rounded-lg p-6">
<h2 class="text-2xl font-bold mb-4 text-gray-700">Reports</h2>

<form method="POST" class="grid grid-cols-6 gap-4 mb-6">
    <select name="student_id" class="border rounded p-2 col-span-2" required>
        <option value="">Select Student</option>
        <?php while($s = $students->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endwhile; ?>
    </select>
    <textarea name="comment" placeholder="Add a comment or report" class="border rounded p-2 col-span-3" required></textarea>
    <button type="submit" name="add_report" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded col-span-1">Add</button>
</form>

<table class="min-w-full divide-y divide-gray-200">
<thead class="bg-gray-50">
<tr>
    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Report/Comment</th>
    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Added</th>
    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Added By</th>
    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
</tr>
</thead>
<tbody class="bg-white divide-y divide-gray-200">
<?php if($result->num_rows>0): ?>
    <?php while($row=$result->fetch_assoc()): ?>
<tr>
    <td class="px-6 py-4"><?= htmlspecialchars($row['student_name']) ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['comment']) ?></td>
    <td class="px-6 py-4"><?= $row['created_at'] ?></td>
    <td class="px-6 py-4"><?= htmlspecialchars($row['teacher_name']) ?></td>
    <td class="px-6 py-4">
        <?php if($role==='admin' || $teacher_id==$row['teacher_id']): ?>
            <a href="reports.php?delete=<?= $row['id'] ?>" class="text-red-500 hover:text-red-700">Delete</a>
        <?php endif; ?>
    </td>
</tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No reports found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</body>
</html>
