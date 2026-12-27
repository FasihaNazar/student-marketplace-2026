<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Successful | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white flex flex-col">

  <!-- Reusable Navbar (Logo + Logout Button) -->
  <?php include 'navbar.php'; ?>

  <div class="max-w-[1160px] w-full mx-auto px-6 py-6 md:px-12 md:py-8 flex flex-col justify-between flex-grow">

    <!-- Center Content -->
    <div class="flex-1 flex flex-col items-center justify-center text-center -mt-6">

      <!-- Success Tick Image (assets/popz.png) -->
      <div class="w-44 h-44 md:w-56 md:h-56 flex items-center justify-center mb-4">
        <img src="assets/popz.png" alt="Order Successful" class="w-full h-full object-contain" />
      </div>

      <!-- Heading -->
      <h1 class="text-[#5e5ce6] text-2xl md:text-[32px] font-bold tracking-wide leading-tight">
        CONGRATULATIONS
      </h1>
      <h2 class="text-[#5e5ce6] text-2xl md:text-[30px] font-bold tracking-wide mt-1 mb-3">
        Order successful!
      </h2>

      <!-- Subtitle -->
      <p class="text-black text-lg md:text-[22px] font-normal">
        Your order has been placed
      </p>

    </div>

    <!-- Bottom Link: Go to home -->
    <div class="mt-8 mb-4 text-center">
      <a href="home.php" class="text-[#3f20ba] text-2xl md:text-[32px] font-bold hover:underline">
        Go to home
      </a>
    </div>

  </div>

</body>
</html>