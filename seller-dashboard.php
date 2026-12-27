<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Select Portal - Seller | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white flex flex-col">

  <!-- Reusable Navbar with Logout Button -->
  <?php include 'navbar.php'; ?>

  <!-- Main Container (centered below navbar) -->
  <div class="flex-1 flex flex-col items-center justify-center px-6 py-10">
    <div class="w-full max-w-[900px] flex flex-col items-center">

      <!-- Header Section -->
      <div class="text-center mb-10">
        <p class="text-[#2319a1] text-xl md:text-[26px] font-bold tracking-wide">
          Select Portal
        </p>
        <h1 class="text-3xl md:text-[42px] font-bold text-black mt-2 leading-tight">
          What do you like to sell?
        </h1>
        <p class="text-gray-800 text-base md:text-lg mt-2">
          Choose a category to get started
        </p>
      </div>

      <!-- Two Category Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 w-full max-w-[780px] items-stretch">

        <!-- Left Card: Sell Books (assets/b.png) -->
        <a href="sell-books.php"
           class="flex flex-col items-center justify-between text-center bg-white border border-gray-300 rounded-[26px] p-8 md:p-10 hover:border-[#3b20c9] transition cursor-pointer">
          <div class="w-28 h-28 md:w-32 md:h-32 flex items-center justify-center mb-4">
            <img src="assets/b.png" alt="Sell Books" class="w-full h-full object-contain" />
          </div>
          <div>
            <h2 class="text-[#381ee0] text-2xl md:text-[28px] font-bold mb-2">
              Sell Books
            </h2>
            <p class="text-black text-base md:text-[18px] leading-snug">
              list your books for<br />students to buy
            </p>
          </div>
        </a>

        <!-- Right Card: Sell Gadgets (assets/l.png) -->
        <a href="sell-gadgets.php"
           class="flex flex-col items-center justify-between text-center bg-white border border-gray-300 rounded-[26px] p-8 md:p-10 hover:border-[#3b20c9] transition cursor-pointer">
          <div class="w-28 h-28 md:w-32 md:h-32 flex items-center justify-center mb-4">
            <img src="assets/l.png" alt="Sell Gadgets" class="w-full h-full object-contain" />
          </div>
          <div>
            <h2 class="text-[#381ee0] text-2xl md:text-[28px] font-bold leading-tight">
              Sell Gadgets
            </h2>
            <p class="text-[#381ee0] text-sm md:text-base font-bold mb-2">
              (/ study related items)
            </p>
            <p class="text-black text-base md:text-[18px] leading-snug">
              lists your items<br />for students to buy
            </p>
          </div>
        </a>

      </div>


     <!-- Bottom Links: View My Listings & Go to Home -->
      <div class="mt-10 flex flex-col items-center gap-3">
        <a href="my-listings.php" class="text-[#3b1ec9] text-xl md:text-[22px] font-semibold hover:underline">
          View My Listings
        </a>
        <a href="home.php" class="text-[#3b1ec9] text-2xl md:text-[28px] font-bold hover:underline">
          Go to Home
        </a>
      </div>

    </div>
  </div>

<!-- Floating Orders Button (Seller - No Shadow) -->
<a href="seller-orders.php"
   class="fixed bottom-6 right-6 z-50 bg-[#3212d8] hover:bg-[#270eb0] text-white font-semibold px-6 py-3 rounded-full shadow-none flex items-center gap-2 transition"
   style="box-shadow: none !important;">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
  </svg>
  <span>Orders</span>
</a>
</body>
</html>