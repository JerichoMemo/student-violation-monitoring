<?php
require_once 'db.php';
require_once 'auth.php'; // Require login

$teacher_id = $_SESSION['teacher_id'];

// Fetch current teacher info
$stmt = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $subjects = $_POST['subjects'];

    // Handle profile picture upload
    $profile_picture = $teacher['profile_picture'];
    if (!empty($_FILES['profile_picture']['name'])) {
        $file = $_FILES['profile_picture'];
        $filename = time() . '_' . basename($file['name']);
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        move_uploaded_file($file['tmp_name'], $target_dir . $filename);
        $profile_picture = $filename;
    }

    $stmt = $conn->prepare("UPDATE teachers SET name = ?, subjects = ?, profile_picture = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $subjects, $profile_picture, $teacher_id);
    $stmt->execute();

    $_SESSION['teacher_name'] = $name; // Update session name
    header("Location: account_manager.php");
    exit;
}

// Delete account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account'])) {
    $stmt = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();

    session_destroy(); // logout user
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Account | Student Violation Monitoring</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-700">
<?php include 'navbar.php'; ?>

<div class="max-w-4xl mx-auto mt-10 bg-white shadow-md rounded-lg p-6">
<h2 class="text-2xl font-bold mb-4">My Account</h2>

<form method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
    <div class="col-span-1">
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($teacher['name']) ?>" class="border rounded p-2 w-full" required>
    </div>
    <div class="col-span-1">
        <label class="block mb-1 font-medium">Title/Appellation</label>
        <input type="text" name="subjects" value="<?= htmlspecialchars($teacher['subjects']) ?>" class="border rounded p-2 w-full">
    </div>
    <div class="col-span-2">
        <label class="block mb-1 font-medium">Profile Picture</label>
        <?php if ($teacher['profile_picture']): ?>
            <img src="uploads/<?= $teacher['profile_picture'] ?>" alt="Profile Picture" class="w-24 h-24 object-cover mb-2 rounded-full">
        <?php endif; ?>
        <input type="file" name="profile_picture" class="border rounded p-2 w-full">
    </div>
    <div class="col-span-2 flex justify-between items-center mt-4">
        <button type="submit" name="update_profile" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Update Profile
        </button>

        <button type="submit" name="delete_account" onclick="return confirm('Are you sure you want to delete your account? This cannot be undone.');" 
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            Delete Account
        </button>
    </div>
</form>
</div>
</body>
</html>
