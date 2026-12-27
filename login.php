<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            // Hashed password verify karein
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];

                header("Location: home.php"); // apna role selection ya home.php page likhein
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with this email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In - Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts (Serif for Heading & Sans for Form) -->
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

  <!-- Right Side: Sign In Form -->
  <div class="w-full md:w-[54%] min-h-screen flex items-center justify-center p-8 md:p-16 bg-white">
    <div class="w-full max-w-[440px]">

      <!-- Heading -->
      <div class="mb-14">
        <h1 class="font-serif-heading text-2xl md:text-[26px] font-bold text-black">
          Sign In
        </h1>
      </div>
<!-- Error Message Display -->
      <?php if (!empty($error)): ?>
        <div class="mb-6 p-3 rounded-md bg-red-50 border border-red-200 text-red-600 text-sm text-center">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>
      <!-- Sign In Form (Ready for PHP & MySQL) -->
      <form action="login.php" method="POST" class="space-y-9">

        <!-- Email (Bottom Border Only) -->
        <div>
          <input
            type="email"
            name="email"
            placeholder="Email"
            required
            class="w-full pb-2.5 bg-transparent border-b border-gray-300 text-gray-800 placeholder-gray-400 text-sm md:text-base focus:outline-none focus:border-black transition"
          />
        </div>

        <!-- Password (Bottom Border Only) -->
        <div>
          <input
            type="password"
            name="password"
            placeholder="Password"
            required
            class="w-full pb-2.5 bg-transparent border-b border-gray-300 text-gray-800 placeholder-gray-400 text-sm md:text-base focus:outline-none focus:border-black transition"
          />
        </div>

        <!-- Sign In Button -->
        <div class="pt-6">
          <button
            type="submit"
            name="login"
            class="w-full h-[46px] bg-black hover:bg-gray-800 text-white font-semibold text-sm rounded-[6px] shadow-none transition cursor-pointer"
          >
            Sign In
          </button>
        </div>

        <!-- Forget Password Link -->
        <div class="text-right pt-2">
          <a href="forgot-password.php" class="text-xs font-semibold text-[#3b82f6] hover:underline">
            Forget Password?
          </a>
        </div>

      </form>

    </div>
  </div>

</body>
</html>