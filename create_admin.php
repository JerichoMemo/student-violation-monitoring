<?php
require_once 'db.php';

$name = "Admin";
$email = "admin@example.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$is_admin = 1;

$stmt = $conn->prepare("INSERT INTO teachers (name, email, password, is_admin) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $name, $email, $password, $is_admin);
if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}
?>
