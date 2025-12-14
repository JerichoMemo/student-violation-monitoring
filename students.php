<?php
require_once 'db.php';
if(!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

// Determine role safely
$role = isset($_SESSION['teacher_role']) ? $_SESSION['teacher_role'] : 'teacher';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $gender = $_POST['gender'];
    $teacher_id = $_SESSION['teacher_id'];

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO students (name, year_level, section, gender, teacher_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $year_level, $section, $gender, $teacher_id);
        $stmt->execute();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Only admin or the teacher who added can delete
    if ($role === 'admin') {
        $conn->query("DELETE FROM students WHERE id=$id");
    } else {
        $conn->query("DELETE FROM students WHERE id=$id AND teacher_id=".$_SESSION['teacher_id']);
    }
}

// Fetch students with the teacher who added them
$result = $conn->query("SELECT s.*, t.name AS teacher_name FROM students s JOIN teachers t ON s.teacher_id = t.id ORDER BY s.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students | SVM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php include 'navbar.php'; ?>

<div class="max-w-6xl mx-auto mt-24 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">Students</h2>

    <form method="POST" class="mb-6 grid grid-cols-5 gap-4">
        <input type="text" name="name" placeholder="Student Name" class="border rounded p-2" required>
        <select name="year_level" class="border rounded p-2" required>
            <option value="">Select Year Level</option>
            <optgroup label="Junior High School">
                <option value="Grade 7">Grade 7</option>
                <option value="Grade 8">Grade 8</option>
                <option value="Grade 9">Grade 9</option>
                <option value="Grade 10">Grade 10</option>
            </optgroup>
            <optgroup label="Senior High School">
                <option value="Grade 11">Grade 11</option>
                <option value="Grade 12">Grade 12</option>
            </optgroup>
            <optgroup label="College">
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </optgroup>
        </select>
        <input type="text" name="section" placeholder="Section" class="border rounded p-2">
        <select name="gender" class="border rounded p-2" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <button type="submit" name="add_student" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Student</button>
    </form>

    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Year Level</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Section</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Added By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Added</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['year_level']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['section']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['gender']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['teacher_name']) ?></td>
                    <td class="px-6 py-4"><?= $row['created_at'] ?></td>
                    <td class="px-6 py-4">
                        <?php if ($role==='admin' || $_SESSION['teacher_id']==$row['teacher_id']): ?>
                            <a href="students.php?delete=<?= $row['id'] ?>" class="text-red-500 hover:text-red-700">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No students found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
