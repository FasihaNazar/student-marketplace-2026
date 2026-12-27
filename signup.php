<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role             = $_POST['role'] ?? 'buyer';

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check karein ke email pehle se registered toh nahi
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            // Password ko securely hash karein
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                $_SESSION['user_id']   = $stmt->insert_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role']      = $role;

                header("Location: home.php"); // apna role selection ya home.php page
                exit();
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white flex flex-col md:flex-row overflow-x-hidden">

  <!-- Left Side: Image -->
  <div class="w-full md:w-[46%] min-h-[300px] md:h-screen bg-[#e3e0fc] overflow-hidden flex-shrink-0">
    <img src="assets/left.png" alt="Student Marketplace" class="w-full h-full object-cover" />
  </div>

  <!-- Right Side: Sign Up Form -->
  <div class="w-full md:w-[54%] min-h-screen flex items-center justify-center p-8 md:p-14 bg-white">
    <div class="w-full max-w-[520px]">

      <!-- Headings -->
      <div class="text-center mb-10">
        <h1 class="text-3xl md:text-[38px] font-bold text-black tracking-tight">
          Create Your Account
        </h1>
        <p class="text-gray-700 text-base md:text-lg mt-2">
          Join student marketplace and get started
        </p>
        <h2 class="text-2xl md:text-[28px] font-bold text-black mt-7">
          Sign up
        </h2>
      </div>

      <!-- Error Message Display -->
      <?php if (!empty($error)): ?>
        <div class="mb-5 p-3 rounded-md bg-red-50 border border-red-200 text-red-600 text-sm text-center">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <!-- Sign Up Form -->
      <form action="signup.php" method="POST" class="space-y-5">

        <!-- Full Name & Phone Number Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <input
            type="text"
            name="full_name"
            placeholder="Full Name"
            required
            class="w-full h-[52px] px-4 border border-gray-400 text-gray-800 placeholder-gray-500 text-base focus:outline-none focus:border-[#4b3ca7] focus:ring-1 focus:ring-[#4b3ca7]"
          />
          <input
            type="tel"
            name="phone"
            placeholder="Phone Number"
            class="w-full h-[52px] px-4 border border-gray-400 text-gray-800 placeholder-gray-500 text-base focus:outline-none focus:border-[#4b3ca7] focus:ring-1 focus:ring-[#4b3ca7]"
          />
        </div>

        <!-- Email Address -->
        <div>
          <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
            class="w-full h-[52px] px-4 border border-gray-400 text-gray-800 placeholder-gray-500 text-base focus:outline-none focus:border-[#4b3ca7] focus:ring-1 focus:ring-[#4b3ca7]"
          />
        </div>

        <!-- Password -->
        <div>
          <input
            type="password"
            name="password"
            placeholder="Password"
            required
            class="w-full h-[52px] px-4 border border-gray-400 text-gray-800 placeholder-gray-500 text-base focus:outline-none focus:border-[#4b3ca7] focus:ring-1 focus:ring-[#4b3ca7]"
          />
        </div>

        <!-- Confirm Password -->
        <div>
          <input
            type="password"
            name="confirm_password"
            placeholder="Confirm Password"
            required
            class="w-full h-[52px] px-4 border border-gray-400 text-gray-800 placeholder-gray-500 text-base focus:outline-none focus:border-[#4b3ca7] focus:ring-1 focus:ring-[#4b3ca7]"
          />
        </div>

        <!-- Create Account Button -->
        <div class="pt-3 flex justify-center">
          <button
            type="submit"
            name="register"
            class="w-[240px] h-[56px] bg-[#7880ba] hover:bg-[#656da8] text-white font-semibold text-lg rounded-[20px] border border-[#5a6194] transition cursor-pointer shadow-sm"
          >
            Create Account
          </button>
        </div>

      </form>

      <!-- Sign In Link -->
      <p class="text-center mt-6 text-gray-600 font-semibold text-base">
        Already have an account?
        <a href="login.php" class="text-[#3d23a6] hover:underline font-bold ml-1">Sign in</a>
      </p>

    </div>
  </div>

</body>
</html>