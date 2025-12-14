<nav class="bg-blue-600 text-white shadow p-4 flex justify-between items-center sticky top-0 z-50">
    <!-- Left side: logo + main links -->
    <div class="flex items-center space-x-4">
        <h1 class="text-xl font-semibold">🎓 SVM System</h1>
        <a href="index.php" class="bg-blue-500 hover:bg-blue-700 px-3 py-2 rounded-lg">Home</a>
        <a href="students.php" class="bg-blue-500 hover:bg-blue-700 px-3 py-2 rounded-lg">Students</a>
        <a href="violations.php" class="bg-blue-500 hover:bg-blue-700 px-3 py-2 rounded-lg">Violations</a>
        <a href="reports.php" class="bg-blue-500 hover:bg-blue-700 px-3 py-2 rounded-lg">Reports</a>
        <a href="punishments.php" class="bg-blue-500 hover:bg-blue-700 px-3 py-2 rounded-lg">Punishments</a>
    </div>

    <!-- Right side: teacher name + hamburger -->
    <div class="relative flex items-center space-x-2">
        <?php if(isset($_SESSION['teacher_name'])): ?>
            <span class="font-medium"><?= htmlspecialchars($_SESSION['teacher_name']) ?></span>
        <?php endif; ?>

        <!-- Hamburger button -->
        <button id="burger" class="text-white text-2xl font-bold focus:outline-none">☰</button>

        <!-- Dropdown menu -->
        <div id="menu" class="hidden absolute right-0 mt-12 w-48 bg-white text-gray-700 shadow-lg rounded-lg overflow-hidden">
            <?php if(isset($_SESSION['teacher_name'])): ?>
                <a href="account_manager.php" class="block px-4 py-2 hover:bg-gray-100">Your Account</a>
                <a href="all_teachers.php" class="block px-4 py-2 hover:bg-gray-100">List of Account</a>
                <a href="logout.php" class="block px-4 py-2 text-red-500 hover:bg-gray-100">Logout</a>
            <?php else: ?>
                <a href="login.php" class="block px-4 py-2 hover:bg-gray-100">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');

// Toggle menu on burger click
burger.addEventListener('click', (e) => {
    e.stopPropagation(); // Prevent event bubbling
    menu.classList.toggle('hidden');
});

// Close menu when clicking outside
document.addEventListener('click', (e) => {
    if (!menu.contains(e.target) && !burger.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>
