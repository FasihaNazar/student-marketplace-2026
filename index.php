<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ccc5f8 0%, #d4cdfb 50%, #c4bbf6 100%);
      overflow: hidden;
    }
    .font-serif-title {
      font-family: 'Merriweather', Georgia, serif;
    }
  </style>
</head>
<body class="w-screen h-screen relative overflow-hidden">

  <!-- Top-Right Black Next Arrow Button -->
  <a href="signup.php" title="Next"
     class="fixed stop-4 right-5 z-50 w-10 h-10 bg-black text-white rounded-full flex items-center justify-center hover:bg-gray-800 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </a>

  <!-- Decorative Subtle White Sparkle -->
  <svg class="pointer-events-none fixed top-2 left-[63%] w-9 h-9 text-white/40 rotate-12 z-0" fill="currentColor" viewBox="0 0 24 24">
    <path d="M12 2l2.4 7.4L22 12l-7.6 2.6L12 22l-2.4-7.4L2 12l7.6-2.6z"/>
  </svg>

  <!-- Tilted Books Background Image (Clean Rounded Corners, No Cut) -->
  <div class="fixed left-[23.5%] top-[19%] w-[35%] h-[105%] z-10 pointer-events-none -rotate-[14deg] origin-center">
    <img src="assets/books-bg.png" alt="Books"
         class="w-full h-full object-cover rounded-[42px]" />
  </div>

  <!-- Left Side: Title Pills ("Student" & "Marketplace") -->
  <div class="fixed left-[3.5%] bottom-[13%] z-30 flex flex-col items-start gap-5">
    <div class="bg-[#6b6d78] text-white font-serif-title text-4xl md:text-[42px] px-16 py-4 rounded-full tracking-wide ml-8">
      Student
    </div>
    <div class="bg-[#6b6d78] text-white font-serif-title text-4xl md:text-[42px] px-12 py-4 rounded-full tracking-wide">
      Marketplace
    </div>
  </div>

  <!-- Right Side: Complete Homepage Image Card -->
  <div class="fixed right-[3.5%] top-[9%] bottom-[0%] w-[49%] min-w-[540px] z-20 flex items-end justify-end">
    <img src="assets/Homepage.png" alt="Student Marketplace Homepage"
         class="w-full h-full object-contain object-bottom rounded-t-[26px]" />
  </div>

</body>
</html>





