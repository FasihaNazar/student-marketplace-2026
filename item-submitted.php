<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Item Submitted Successfully | Student Marketplace</title>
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
<body class="min-h-screen w-full bg-white px-6 py-6 md:px-12 md:py-8">

  <div class="max-w-[1160px] mx-auto flex flex-col min-h-[calc(100vh-4rem)]">

  <?php include 'navbar.php'; ?>

    <!-- Center Content -->
    <div class="flex-1 flex flex-col items-center justify-center text-center -mt-6">

      <!-- Success Tick Image (assets/popz.png) -->
      <div class="w-40 h-40 md:w-52 md:h-52 flex items-center justify-center mb-4">
        <img src="assets/popz.png" alt="Success" class="w-full h-full object-contain" />
      </div>

      <!-- Heading -->
      <h1 class="text-[#5e5ce6] text-2xl md:text-[32px] font-bold tracking-wide mb-3">
        Item submitted successfully!
      </h1>

      <!-- Subtitle -->
      <p class="text-black text-lg md:text-[22px] leading-snug mb-10">
        Your item has been listed on<br />the marketplace
      </p>

      <!-- View my listing Button (Links to my-listings.php) -->
      <div class="w-full max-w-[780px] mb-8">
        <a href="my-listings.php"
           class="w-full h-[64px] md:h-[72px] bg-[#7465c8] hover:bg-[#6252b8] text-white font-bold text-2xl md:text-[28px] rounded-[24px] flex items-center justify-center transition shadow-none">
          View my listing
        </a>
      </div>

      <!-- Bottom Link: Go to Home -->
      <a href="home.php" class="text-[#4c5bb8] text-2xl md:text-[28px] font-bold hover:underline">
        Go to Home
      </a>

    </div>

  </div>

</body>
</html>