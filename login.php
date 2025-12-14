    <?php
    require_once 'db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM teachers WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $teacher = $result->fetch_assoc();
            if (password_verify($password, $teacher['password'])) {
                $_SESSION['teacher_id'] = $teacher['id'];
                $_SESSION['teacher_name'] = $teacher['name'];
                $_SESSION['is_admin'] = $teacher['is_admin'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Email not found.";
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Login | Student Violation Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100">
    <div class="max-w-md mx-auto mt-20 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">Teacher Login</h2>
    <?php if(isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>
    <form method="POST" class="grid gap-4">
        <input type="email" name="email" placeholder="Email" class="border rounded p-2" required>
        <input type="password" name="password" placeholder="Password" class="border rounded p-2" required>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Login</button>
        <p class="text-gray-600">Not registered? <a href="register.php" class="text-blue-600">Register here</a></p>
    </form>
    </div>
    </body>
    </html>