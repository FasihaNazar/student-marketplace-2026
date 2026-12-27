<?php
session_start();
require 'db.php';

// Agar user login nahi hai toh login page par bhej dein
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_item'])) {
    $seller_id      = $_SESSION['user_id'];
    $item_name      = trim($_POST['item_name'] ?? '');
    $brand          = trim($_POST['brand'] ?? '');
    $item_condition = trim($_POST['condition'] ?? '');
    $price          = floatval($_POST['price'] ?? 0);
    $stock          = isset($_POST['stock']) ? max(1, (int)$_POST['stock']) : 1;
    $contact_number = trim($_POST['contact_number'] ?? '');
    $category       = 'gadgets';
    $image_path     = '';

    if (empty($item_name) || empty($brand) || empty($item_condition) || $price <= 0 || $stock < 1 || empty($contact_number)) {
        $error = "Please fill in all fields properly.";
    } else {
        // Image Upload Handling
        if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_ext = strtolower(pathinfo($_FILES['item_image']['name'], PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png'];

            if (!in_array($file_ext, $allowed)) {
                $error = "Only JPG, JPEG, and PNG images are allowed.";
            } elseif ($_FILES['item_image']['size'] > 5 * 1024 * 1024) {
                $error = "Image size must be less than 5MB.";
            } else {
                $new_filename = 'gadget_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $target_path  = $upload_dir . $new_filename;

                if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target_path)) {
                    $image_path = $target_path;
                } else {
                    $error = "Failed to upload image. Please try again.";
                }
            }
        }

        // Database mein Insert karein (stock ke sath)
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO listings (seller_id, category, title, author_or_brand, item_condition, price, stock, contact_number, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssdiss", $seller_id, $category, $item_name, $brand, $item_condition, $price, $stock, $contact_number, $image_path);

            if ($stmt->execute()) {
                header("Location: item-submitted.php");
                exit();
            } else {
                $error = "Database error: " . $stmt->error;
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
  <title>Sell Gadgets & Items - Seller Portal | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    select.condition-select {
      text-align: center;
      text-align-last: center;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white px-6 py-6 md:px-12 md:py-6 relative">

  <!-- Back Button -->
  <a href="seller-dashboard.php" title="Back to Seller Portal"
     class="fixed top-2 left-2 z-50 w-8 h-8 bg-white border-[2px] border-black text-black rounded-full flex items-center justify-center hover:bg-gray-100 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </a>

  <div class="max-w-[1160px] mx-auto pt-3">

    <!-- Top Header Bar -->
    <div class="relative flex items-center justify-between mb-6">
      <?php include 'navbar.php'; ?>

      <!-- Center Title -->
      <div class="hidden md:block absolute left-1/2 -translate-x-1/2 top-4">
        <h1 class="text-[#5e5ce6] text-3xl md:text-[34px] font-bold tracking-wide">
          Seller Portal
        </h1>
      </div>
    </div>

    <!-- Mobile Title -->
    <h1 class="md:hidden text-center text-[#5e5ce6] text-3xl font-bold mb-4">
      Seller Portal
    </h1>

    <!-- Success / Error Messages -->
    <?php if (!empty($error)): ?>
      <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm text-center font-medium">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="mb-5 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm text-center font-medium">
        <?php echo htmlspecialchars($success); ?>
        <a href="my-listings.php" class="underline font-bold ml-2">View My Listings →</a>
      </div>
    <?php endif; ?>

    <!-- Main Form -->
    <form action="sell-gadgets.php" method="POST" enctype="multipart/form-data">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-6">

        <!-- Left Column: Form Fields -->
        <div class="lg:col-span-7">
          <div class="mb-6">
            <h2 class="text-3xl md:text-[34px] font-bold text-black">
              Sell Gadgets and items
            </h2>
            <p class="text-gray-900 text-lg md:text-[20px] mt-1">
              Fill in the details below to list your item
            </p>
          </div>

          <div class="space-y-4">

            <!-- Item Name -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
              <label for="item_name" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Item Name:
              </label>
              <input
                type="text"
                id="item_name"
                name="item_name"
                required
                class="w-full h-[52px] px-5 bg-[#f2f2f2] border border-gray-400 rounded-full text-gray-800 text-base focus:outline-none focus:border-[#5e5ce6]"
              />
            </div>

            <!-- Brand -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
              <label for="brand" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Brand:
              </label>
              <input
                type="text"
                id="brand"
                name="brand"
                required
                class="w-full h-[52px] px-5 bg-[#f2f2f2] border border-gray-400 rounded-full text-gray-800 text-base focus:outline-none focus:border-[#5e5ce6]"
              />
            </div>

            <!-- Condition Dropdown -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
              <label for="condition" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Condition:
              </label>
              <div class="relative w-full">
                <select
                  id="condition"
                  name="condition"
                  required
                  class="condition-select w-full h-[52px] px-6 bg-[#f2f2f2] border border-gray-400 rounded-full text-gray-500 text-lg focus:outline-none focus:border-[#5e5ce6] cursor-pointer"
                  onchange="this.classList.remove('text-gray-500'); this.classList.add('text-gray-800');"
                >
                  <option value="" disabled selected hidden>used or new?</option>
                  <option value="used" class="text-gray-800">Used</option>
                  <option value="new" class="text-gray-800">New</option>
                </select>
                <div class="pointer-events-none absolute right-5 top-1/2 -translate-y-1/2 text-gray-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Price -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 pt-3">
              <label for="price" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Price:
              </label>
              <input
                type="number"
                id="price"
                name="price"
                required
                class="w-full sm:w-[290px] h-[48px] px-4 bg-[#f2f2f2] border border-gray-400 rounded-none text-gray-800 text-base focus:outline-none focus:border-[#5e5ce6]"
              />
            </div>

            <!-- Quantity / Stock -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
              <label for="stock" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Quantity:
              </label>
              <input
                type="number"
                id="stock"
                name="stock"
                min="1"
                value="1"
                required
                class="w-full sm:w-[290px] h-[48px] px-4 bg-[#f2f2f2] border border-gray-400 rounded-none text-gray-800 text-base focus:outline-none focus:border-[#5e5ce6]"
              />
            </div>

            <!-- Contact Number -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
              <label for="contact_number" class="sm:w-[175px] text-lg md:text-[20px] text-black flex-shrink-0">
                Contact Number:
              </label>
              <input
                type="tel"
                id="contact_number"
                name="contact_number"
                required
                class="w-full sm:w-[290px] h-[44px] px-4 bg-[#f2f2f2] border border-gray-400 rounded-none text-gray-800 text-base focus:outline-none focus:border-[#5e5ce6]"
              />
            </div>

          </div>
        </div>

        <!-- Right Column: Item Image Upload Box -->
        <div class="lg:col-span-5 flex lg:justify-end">
          <div class="w-full max-w-[380px] border border-gray-400 rounded-[28px] p-7 bg-white">
            <h3 class="text-xl md:text-[24px] font-bold text-black mb-5">
              Item Image
            </h3>

            <label for="item_image"
                   class="w-full h-[300px] bg-[#f4f2fc] border-2 border-dashed border-[#b4ace8] rounded-[20px] flex flex-col items-center justify-center cursor-pointer hover:bg-[#ece8fa] transition overflow-hidden relative">

              <div id="upload-placeholder" class="flex flex-col items-center text-center px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-[#6952c7] mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M12 12v8m0-8l-3 3m3-3l3 3" />
                </svg>
                <span class="text-[#1f1f29] font-bold text-lg">Upload Image</span>
                <span class="text-gray-600 text-sm mt-1">JPG, PNG (Max. 5MB)</span>
              </div>

              <img id="image-preview" src="" alt="Preview" class="hidden w-full h-full object-cover" />

              <input
                type="file"
                id="item_image"
                name="item_image"
                accept="image/png, image/jpeg, image/jpg"
                class="hidden"
                onchange="previewItemImage(event)"
              />
            </label>
          </div>
        </div>

      </div>

      <!-- Bottom Full-Width Submit Item Button -->
      <div class="mt-8">
        <button
          type="submit"
          name="submit_item"
          class="w-full h-[64px] bg-[#8f82f4] hover:bg-[#7b6ce8] text-white font-bold text-2xl md:text-[28px] rounded-full transition cursor-pointer shadow-none"
        >
          Submit item
        </button>
      </div>

    </form>

  </div>

  <script>
    function previewItemImage(event) {
      const file = event.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('upload-placeholder');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      };
      reader.readAsDataURL(file);
    }
  </script>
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