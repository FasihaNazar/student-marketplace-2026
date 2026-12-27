<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="w-full bg-white border-b border-gray-100 px-6 py-3 md:px-12">
  <div class="max-w-[1160px] mx-auto flex items-center justify-between">
    
    <!-- Left: Logo -->
    <a href="home.php" class="flex items-center">
      <img src="assets/title.png" alt="Student Marketplace" class="h-10 md:h-12 w-auto object-contain" />
    </a>

    <!-- Right: Logout Button -->
    <div class="flex items-center gap-4">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="text-sm font-semibold text-red-600 hover:text-red-700 border border-red-200 bg-red-50 hover:bg-red-100 px-4 py-1.5 rounded-lg transition">
          Logout
        </a>
      <?php else: ?>
        <a href="login.php" class="text-sm font-semibold text-[#3f20ba] hover:underline">
          Login
        </a>
      <?php endif; ?>
    </div>

  </div>
</header>