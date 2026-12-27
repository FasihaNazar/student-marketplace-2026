<?php
session_start();
require 'db.php';

// Item ID aur Quantity (URL, POST, ya seedha Session Cart se uthayega)
$item_id  = isset($_POST['item_id']) ? (int)$_POST['item_id'] : (isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0);
$quantity = isset($_POST['quantity']) && (int)$_POST['quantity'] > 0 ? (int)$_POST['quantity'] : (isset($_GET['quantity']) && (int)$_GET['quantity'] > 0 ? (int)$_GET['quantity'] : 1);

// Agar URL/POST se item_id 0 aaye, toh Session Cart se automatically le lein
if ($item_id <= 0 && !empty($_SESSION['cart'])) {
    $first_key = array_key_first($_SESSION['cart']);
    $item_id   = (int)$first_key;
    $quantity  = (int)$_SESSION['cart'][$first_key]['quantity'];
}

$cart_item = null;

if ($item_id > 0) {
    $stmt = $conn->prepare("SELECT id, title, price, image_path FROM listings WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $cart_item = $stmt->get_result()->fetch_assoc();
}
$subtotal = $cart_item ? ($cart_item['price'] * $quantity) : 0;
$total = $subtotal; // Shipping Free hai
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Volkhov:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .font-serif-title {
      font-family: 'Volkhov', Georgia, serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white relative">

 

<!-- Single-Line Header: Back + Logo | Checkout | Logout -->
  <header class="w-full max-w-[1280px] mx-auto px-4 md:px-10 py-4 flex items-center justify-between">

    <!-- Left: Back Arrow + Logo -->
    <div class="flex items-center gap-3">
      <a href="<?php echo ($item_id > 0) ? 'item-details.php?id=' . $item_id : 'buyer_dashboard1.php'; ?>" title="Back"
         class="w-9 h-9 bg-white border-[2.5px] border-black text-black rounded-full flex items-center justify-center hover:bg-gray-100 transition shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
      </a>
      <a href="home.php" class="flex items-center">
        <img src="assets/title.png" alt="Student Marketplace" class="h-10 md:h-12 w-auto object-contain" />
      </a>
    </div>

    <!-- Center: Checkout Title -->
    <h1 class="font-serif-title text-2xl md:text-[32px] font-bold text-black">
      Checkout
    </h1>

    <!-- Right: Logout / Login Button -->
    <div>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php"
           class="text-sm font-semibold text-red-600 hover:text-red-700 border border-red-200 bg-red-50 hover:bg-red-100 px-4 py-1.5 rounded-lg transition">
          Logout
        </a>
      <?php else: ?>
        <a href="login.php"
           class="text-sm font-semibold text-[#3f20ba] bg-white hover:bg-purple-50 border border-purple-200 px-4 py-1.5 rounded-lg transition">
          Login
        </a>
      <?php endif; ?>
    </div>

  </header>

  <!-- Main 2-Column Checkout Section -->
  <main class="w-full border-t border-gray-300">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 min-h-[calc(100vh-160px)]">

      <!-- Left Column: Checkout Form -->
      <div class="lg:col-span-6 px-6 md:px-14 py-10 bg-white">
        <form action="process-payment.php" method="POST" class="space-y-8 max-w-[460px] mx-auto lg:ml-auto lg:mr-6">
          <input type="hidden" name="item_id" value="<?php echo $item_id; ?>" />
          <input type="hidden" name="quantity" value="<?php echo $quantity; ?>" />

          <!-- Contact Section -->
          <div>
            <div class="flex items-center justify-between mb-3">
              <h2 class="font-serif-title text-2xl md:text-[26px] text-[#3a3a3a]">Contact</h2>
             
            </div>
            <input
              type="email"
              name="email"
              placeholder="Email Address"
              required
              class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
            />
          </div>

          <!-- Delivery Section -->
          <div>
            <h2 class="font-serif-title text-2xl md:text-[26px] text-[#3a3a3a] mb-3">Delivery</h2>
            <div class="space-y-3">
              <div class="relative">
                <select
                  name="country"
                  required
                  class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-500 bg-white appearance-none focus:outline-none focus:border-black"
                  onchange="this.classList.remove('text-gray-500'); this.classList.add('text-gray-800');"
                >
                  <option value="" disabled selected hidden>Country / Region</option>
                  <option value="Pakistan" class="text-gray-800">Pakistan</option>
                  <option value="United States" class="text-gray-800">United States</option>
                  <option value="United Kingdom" class="text-gray-800">United Kingdom</option>
                  <option value="Canada" class="text-gray-800">Canada</option>
                  <option value="Other" class="text-gray-800">Other</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input
                  type="text"
                  name="first_name"
                  placeholder="First Name"
                  required
                  class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
                />
                <input
                  type="text"
                  name="last_name"
                  placeholder="Last Name"
                  required
                  class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
                />
              </div>

              <input
                type="text"
                name="address"
                placeholder="Address"
                required
                class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
              />

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input
                  type="text"
                  name="city"
                  placeholder="City"
                  required
                  class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
                />
                <input
                  type="text"
                  name="postal_code"
                  placeholder="Postal Code"
                  required
                  class="w-full h-[46px] px-4 border border-gray-400 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
                />
              </div>

              <label class="flex items-center gap-2.5 text-xs text-gray-500 pt-1 cursor-pointer">
                <input type="checkbox" name="save_delivery_info" value="1" class="w-4 h-4 border-2 border-black accent-black" />
                <span>Save This Info For Future</span>
              </label>
            </div>
          </div>

          <!-- Payment Section -->
          <div>
            <h2 class="font-serif-title text-2xl md:text-[26px] text-[#3a3a3a] mb-3">Payment</h2>

            <div class="border border-gray-300 bg-[#f5f5f5] p-4 rounded-sm">
              <label class="flex items-center gap-3 cursor-pointer">
                <input
                  type="radio"
                  name="payment_method"
                  value="cash_on_delivery"
                  checked
                  class="w-4 h-4 accent-black"
                />
                <span class="text-sm font-semibold text-gray-900">Cash on Delivery (COD)</span>
              </label>
              <p class="text-xs text-gray-600 mt-1.5 ml-7">
                Pay in cash when you receive the item from the seller.
              </p>
            </div>
            <input type="hidden" name="card_holder_name" value="N/A (COD)" />
          </div>

          <!-- Place Order Button -->
          <button
            type="submit"
            name="pay_now"
            class="w-full h-[50px] bg-black hover:bg-gray-900 text-white text-xl font-medium rounded-md transition cursor-pointer shadow-none"
          >
            Place Order
          </button>

        </form>
      </div>

      <!-- Right Column: Order Summary -->
      <div class="lg:col-span-6 px-6 md:px-14 py-10 bg-[#f5f5f5] border-l border-gray-200">
        <div class="max-w-[440px]">

          <?php if ($cart_item): ?>
            <div class="flex items-center justify-between gap-4 mb-6">
              <div class="w-[150px] h-[95px] bg-white overflow-hidden flex items-center justify-center flex-shrink-0">
                <img
                  src="<?php echo htmlspecialchars($cart_item['image_path']); ?>"
                  alt="<?php echo htmlspecialchars($cart_item['title']); ?>"
                  class="w-full h-full object-contain"
                />
              </div>
              <div class="flex-1 flex items-center justify-between">
                <h3 class="font-serif-title font-bold text-black text-base md:text-lg">
                  <?php echo htmlspecialchars($cart_item['title']); ?>
                </h3>
                <p class="text-sm text-gray-700">
                  Rs. <?php echo htmlspecialchars($cart_item['price']); ?>
                </p>
              </div>
            </div>
          <?php else: ?>
            <div class="py-6 mb-4 text-gray-500 text-sm">
              Selected item photo, name, and price will appear here once an item is added to cart.
            </div>
          <?php endif; ?>

          <!-- Discount Code Input + Apply Button -->
          <div class="flex items-center gap-3 mb-6">
            <input
              type="text"
              name="discount_code"
              placeholder="Discount code"
              class="flex-1 h-[46px] px-4 bg-white border border-gray-200 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black"
            />
            <button
              type="button"
              class="w-[110px] h-[46px] bg-black hover:bg-gray-900 text-white text-sm font-medium rounded-md transition cursor-pointer shadow-none"
            >
              Apply
            </button>
          </div>

          <!-- Totals Breakdown -->
          <div class="space-y-2 text-[15px] text-gray-700">
            <div class="flex items-center justify-between">
              <span>Subtotal</span>
              <span class="text-black font-medium">
                <?php echo $cart_item ? 'Rs. ' . number_format($subtotal) : '-'; ?>
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span>Shipping</span>
              <span class="text-black font-medium">Free</span>
            </div>
            <div class="flex items-center justify-between pt-1">
              <span>Total</span>
              <span class="text-black font-medium">
                <?php echo $cart_item ? 'Rs. ' . number_format($total) : '-'; ?>
              </span>
            </div>
          </div>

        </div>
      </div>

    </div>
  </main>

</body>
</html>