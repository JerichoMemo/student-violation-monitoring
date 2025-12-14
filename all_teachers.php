<?php
require_once 'db.php';
require_once 'auth.php'; // Require login

// Fetch all teachers
$result = $conn->query("SELECT * FROM teachers ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Teachers | Student Violation Monitoring</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-700">
<?php include 'navbar.php'; ?>

<div class="max-w-6xl mx-auto mt-10 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4">List of Accounts</h2>

    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50 text-sm font-medium">
            <tr>
                <th class="px-6 py-3 text-left uppercase">Profile</th>
                <th class="px-6 py-3 text-left uppercase">Name</th>
                <th class="px-6 py-3 text-left uppercase">Email</th>
                <th class="px-6 py-3 text-left uppercase">Title/Appellation</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200 text-sm">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="px-6 py-4">
                        <?php if ($row['profile_picture']): ?>
                            <img src="uploads/<?= htmlspecialchars($row['profile_picture']) ?>" alt="Profile Picture" class="w-12 h-12 object-cover rounded-full">
                        <?php else: ?>
                            <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-gray-600">N/A</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['subjects']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-gray-500">No teachers found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
