<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!empty($name) && !empty($email) && !empty($password)) {
        $stmt = $conn->prepare("INSERT INTO teachers (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Email already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Student Violation Monitoring</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-md mx-auto mt-20 bg-white shadow-md rounded-lg p-6">
<h2 class="text-2xl font-bold mb-4 text-gray-700">Teacher Registration</h2>
<?php if(isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>
<form method="POST" class="grid gap-4">
    <input type="text" name="name" placeholder="Full Name" class="border rounded p-2" required>
    <input type="email" name="email" placeholder="Email" class="border rounded p-2" required>
    <input type="password" name="password" placeholder="Password" class="border rounded p-2" required>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Register</button>
    <p class="text-gray-600">Already registered? <a href="login.php" class="text-blue-600">Login here</a></p>
</form>
</div>
</body>
</html>
