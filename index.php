<?php
require_once 'db.php';
$result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home | Student Violation Monitoring</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php include 'navbar.php'; ?>

<div class="max-w-6xl mx-auto mt-24 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">Welcome to Student Violation Monitoring System</h2>
    <p class="text-gray-600 mb-4">Here’s a quick overview of all students currently in the system:</p>

    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Added</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td class="px-6 py-4"><?= htmlspecialchars($row['name']) ?></td>
              <td class="px-6 py-4"><?= htmlspecialchars($row['year_level']) ?></td>
              <td class="px-6 py-4"><?= htmlspecialchars($row['section']) ?></td>
              <td class="px-6 py-4"><?= $row['created_at'] ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No students yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
</div>

</body>
</html>
