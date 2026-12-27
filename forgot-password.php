<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $email            = trim($_POST['email'] ?? '');
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($email) || empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and Confirm password do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check karein ke email database mein exist karta hai ya nahi
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Password ko hash kar ke database mein update karein
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $update->bind_param("ss", $hashed_password, $email);

            if ($update->execute()) {
                // Optional: user ko logged in rakhne ke liye session set kar dein
                $_SESSION['user_id'] = $user['id'];
                $success = "Password updated successfully! Redirecting to home page...";
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } else {
            $error = "No account found with this email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forget Password - Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .font-serif-heading {
      font-family: 'Merriweather', Georgia, serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white flex flex-col md:flex-row overflow-x-hidden">

  <!-- Left Side: Image (left1.png) -->
  <div class="w-full md:w-[46%] min-h-[300px] md:h-screen bg-[#e3e0fc] overflow-hidden flex-shrink-0">
    <img src="assets/left1.png" alt="Student Marketplace" class="w-full h-full object-cover" />
  </div>

  <!-- Right Side: Forget Password Form -->
  <div class="w-full md:w-[54%] min-h-screen flex items-center justify-center p-8 md:p-16 bg-white">
    <div class="w-full max-w-[440px]">

      <!-- Heading -->
      <div class="mb-8">
        <h1 class="font-serif-heading text-2xl md:text-[26px] font-bold text-black">
          Forget Password
        </h1>
      </div>

      <!-- Error / Success Messages -->
      <?php if (!empty($error)): ?>
        <div class="mb-6 p-3 rounded-md bg-red-50 border border-red-200 text-red-600 text-sm">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="mb-6 p-3 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
          <?php echo htmlspecialchars($success); ?>
        </div>
        <script>
          setTimeout(function () {
            window.location.href = 'home.php';
          }, 2000); // 2 seconds baad home.php par redirect
        </script>
      <?php endif; ?>

      <!-- Forget Password Form -->
      <form action="forgot-password.php" method="POST" class="space-y-8">

        <!-- 1. Email Address -->
        <div>
          <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
            class="w-full pb-2.5 bg-transparent border-b border-gray-300 text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-black transition"
          />
        </div>

        <!-- 2. New Password -->
        <div>
          <input
            type="password"
            name="new_password"
            placeholder="New Password"
            required
            class="w-full pb-2.5 bg-transparent border-b border-gray-300 text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-black transition"
          />
        </div>

        <!-- 3. Confirm New Password -->
        <div>
          <input
            type="password"
            name="confirm_password"
            placeholder="Confirm New Password"
            required
            class="w-full pb-2.5 bg-transparent border-b border-gray-300 text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-black transition"
          />
        </div>

        <!-- Update Password Button -->
        <div class="pt-4">
          <button
            type="submit"
            name="reset_password"
            class="w-full h-[46px] bg-black hover:bg-gray-800 text-white font-semibold text-sm rounded-[6px] shadow-none transition cursor-pointer"
          >
            Reset Password
          </button>
        </div>

      </form>

      <!-- Back to Login Link -->
      <div class="mt-6 text-center">
        <a href="login.php" class="text-sm text-gray-500 hover:text-black hover:underline">
          Back to Login
        </a>
      </div>

    </div>
  </div>

</body>
</html>