<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Choose Your Role - Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #ece8fd 0%, #e4dffa 50%, #f1effe 100%);
      overflow-x: hidden;
    }
    /* Subtle dot grid pattern */
    .dot-pattern {
      background-image: radial-gradient(#8e7ce3 2px, transparent 2px);
      background-size: 16px 16px;
    }
  </style>
</head>
<body class="min-h-screen w-full relative flex flex-col items-center justify-center p-6 overflow-hidden">

  <!-- Background Decorative Shapes & Dots -->
  <div class="pointer-events-none fixed top-[-12%] right-[-8%] w-[340px] h-[340px] rounded-full bg-[#b9a7f3]/60 z-0"></div>
  <div class="pointer-events-none fixed top-[25%] left-[-10%] w-[260px] h-[360px] rounded-full bg-[#dfd7fb]/80 z-0"></div>
  <div class="pointer-events-none fixed bottom-[-18%] left-[-6%] w-[320px] h-[300px] rounded-full bg-[#9270db]/75 z-0"></div>
  <div class="pointer-events-none fixed bottom-[-15%] right-[-5%] w-[360px] h-[300px] rounded-full bg-[#9e80e0]/80 z-0"></div>

  <!-- Top-left & Bottom-right Dot Patterns -->
  <div class="pointer-events-none fixed top-6 left-20 w-[120px] h-[80px] dot-pattern opacity-45 z-0"></div>
  <div class="pointer-events-none fixed bottom-6 right-16 w-[140px] h-[80px] dot-pattern opacity-45 z-0"></div>

  <!-- Top-Left Back Button (Takes user back to signup.php) -->
  <a href="signup.php" title="Back to Sign Up"
     class="fixed top-5 left-5 z-50 w-11 h-11 bg-white border-[3px] border-black text-black rounded-full flex items-center justify-center hover:bg-gray-100 transition shadow-sm">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </a>
<!-- Top-Right Logout Button (Matching Page Purple Theme) -->
  <a href="logout.php" title="Logout"
     class="fixed top-5 right-5 z-50 px-5 py-2 bg-[#4f2cc9] text-white text-sm font-semibold rounded-full border-2 border-[#1e1266] hover:bg-[#3a1ea0] transition shadow-sm">
    Logout
  </a>
  <!-- Main Content -->
  <div class="relative z-10 w-full max-w-[920px] flex flex-col items-center">

    <!-- Header Text -->
    <div class="text-center mb-8">
      <h1 class="text-3xl md:text-[42px] font-extrabold text-[#1e1266] tracking-wide uppercase">
        Student Marketplace
      </h1>
      <div class="w-16 h-[3px] bg-[#9b8ee0] mx-auto my-3 rounded-full"></div>
      <h2 class="text-xl md:text-[26px] font-bold text-[#1f1f29] mt-2">
        Welcome! Choose your role
      </h2>
      <p class="text-gray-600 text-sm md:text-base mt-1">
        Select an option below to get started
      </p>
    </div>

    <!-- Buyer & Seller Cards Grid (Static Cards, Only Continue Button Clickable) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-[780px] items-stretch justify-items-center">

      <!-- BUYER Card (Static Image: assets/buyer.png) -->
      <div class="relative w-full max-w-[350px] rounded-[28px] overflow-hidden bg-transparent">
        <img src="assets/buyer.png" alt="Buyer - Browse and buy items"
             class="w-full h-full object-contain block pointer-events-none select-none" />
        <!-- Clickable Area ONLY on "Continue →" Button -->
       <a href="buyer_dashboard1.php" aria-label="Continue as Buyer"
           class="absolute bottom-[5.5%] left-[13%] right-[13%] h-[11%] rounded-full cursor-pointer"></a>
      </div>

      <!-- SELLER Card (Static Image: assets/seller.png) -->
      <div class="relative w-full max-w-[350px] rounded-[28px] overflow-hidden bg-transparent">
        <img src="assets/seller.png" alt="Seller - Sell your items to students"
             class="w-full h-full object-contain block pointer-events-none select-none" />
        <!-- Clickable Area ONLY on "Continue →" Button -->
        <a href="seller-dashboard.php" aria-label="Continue as Seller"
           class="absolute bottom-[5.5%] left-[13%] right-[13%] h-[11%] rounded-full cursor-pointer"></a>
      </div>

    </div>

</body>
</html>