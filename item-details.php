<?php
session_start();
require 'db.php';

// URL se item ki ID lenge (e.g., item-details.php?id=5)
$item_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$item = null;

if ($item_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM listings WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
}

// Back button ke liye dynamic link
$back_link = "buyer_dashboard1.php";
if ($item && isset($item['category']) && $item['category'] === 'books') {
    $back_link = "buyer_dashboard2.php";
}

// Exact stock value (0 ho toh 0 hi rahega, 10 nahi hoga!)
$stock   = ($item && isset($item['stock'])) ? max(0, (int)$item['stock']) : 0;
$max_qty = $stock;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Item Details | Student Marketplace</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .font-serif-text {
      font-family: 'Merriweather', Georgia, serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white relative flex flex-col">

  <!-- Reusable Navbar -->
  <?php
    $back_url = $back_link;
    include 'navbar.php';
  ?>

  <div class="max-w-[1220px] w-full mx-auto px-6 py-5 md:px-12 md:py-6 flex flex-col flex-grow justify-between">

    <div>
      <?php if ($item): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start mt-4">

          <!-- Left Column -->
          <div class="lg:col-span-6">

            <h1 class="font-serif-text text-xl md:text-[24px] font-bold text-[#4a4a4a] uppercase tracking-wide mb-4">
              DESCRIPTION:
            </h1>

            <div class="w-full max-w-[520px] bg-[#b8b7f5] border border-[#9e9de0] rounded-[3px] px-3 py-1.5 mb-5">
              <p class="font-serif-text text-sm md:text-[15px]">
                <span class="font-bold text-black">Note:</span>
                <span class="text-[#ff2e2e]">
                  <?php
                    $cond = isset($item['item_condition']) ? strtolower(trim($item['item_condition'])) : '';
                    if ($cond === 'new') {
                      echo "It's a new item, not used one";
                    } elseif (!empty($cond)) {
                      echo "It's a used item";
                    } else {
                      echo "Seller condition note will appear here";
                    }
                  ?>
                </span>
              </p>
            </div>

            <div class="space-y-4 font-serif-text text-sm md:text-[14px] text-[#444] leading-relaxed">
              <p>
                <span class="font-bold text-black uppercase">
                  <?php echo ($item['category'] === 'books') ? 'BOOK / TITLE:' : 'MODEL:'; ?>
                </span>
                <?php echo htmlspecialchars($item['title']); ?>
              </p>

              <?php
                $author_brand = !empty($item['author_or_brand']) ? $item['author_or_brand'] : (!empty($item['brand_or_author']) ? $item['brand_or_author'] : '');
                if (!empty($author_brand)):
              ?>
                <p>
                  <span class="font-bold text-black uppercase">
                    <?php echo ($item['category'] === 'books') ? 'AUTHOR:' : 'BRAND:'; ?>
                  </span>
                  <?php echo htmlspecialchars($author_brand); ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($item['price'])): ?>
                <p>
                  <span class="font-bold text-black uppercase">PRICE:</span>
                  Rs. <?php echo htmlspecialchars($item['price']); ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($item['description'])): ?>
                <p>
                  <span class="font-bold text-black uppercase">DETAILS:</span>
                  <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($item['contact_number'])): ?>
                <p>
                  <span class="font-bold text-black uppercase">SELLER CONTACT:</span>
                  <?php echo htmlspecialchars($item['contact_number']); ?>
                </p>
              <?php endif; ?>
            </div>

            <!-- Stock Indicator -->
            <div class="mt-6 max-w-[340px]">
              <?php if ($stock <= 0): ?>
                <p class="text-sm font-bold text-red-600 mb-1">
                  Out of Stock
                </p>
                <div class="w-full h-[3px] bg-red-200 rounded-full overflow-hidden"></div>
              <?php else: ?>
                <p class="text-xs text-gray-600 mb-1">
                  Only <span class="font-bold text-black"><?php echo $stock; ?></span> item(s) left in stock!
                </p>
                <div class="w-full h-[3px] bg-gray-200 rounded-full overflow-hidden">
                  <div class="h-full bg-red-500 rounded-full" style="width: <?php echo min(100, $stock * 10); ?>%;"></div>
                </div>
              <?php endif; ?>
            </div>

            <!-- Quantity & Add to Cart Form -->
            <?php if ($stock <= 0): ?>
              <div class="mt-5 max-w-[340px]">
                <button
                  type="button"
                  disabled
                  class="w-full h-[42px] bg-gray-300 text-gray-600 font-serif-text text-lg font-bold rounded-[4px] border border-gray-400 cursor-not-allowed"
                >
                  Out of Stock
                </button>
              </div>
            <?php else: ?>
              <form action="add-to-cart.php" method="POST" class="mt-5">
                <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>" />
                <label for="quantity" class="block text-xs font-bold text-black mb-1.5">
                  Quantity
                </label>

                <div class="flex flex-wrap items-center gap-3">
                  <!-- Quantity Counter (- 1 +) -->
                  <div class="flex items-center border border-gray-300 bg-white h-[36px] relative z-50">
                    <button
                      type="button"
                      id="qty-minus"
                      class="w-9 h-full text-gray-700 hover:bg-gray-200 font-bold cursor-pointer select-none"
                    >-</button>
                    <input
                      type="text"
                      id="quantity"
                      name="quantity"
                      value="1"
                      readonly
                      class="w-10 h-full text-center text-sm text-black bg-white focus:outline-none"
                    />
                    <button
                      type="button"
                      id="qty-plus"
                      class="w-9 h-full text-gray-700 hover:bg-gray-200 font-bold cursor-pointer select-none"
                    >+</button>
                  </div>

                  <!-- Add to Cart Button -->
                  <button
                    type="submit"
                    name="add_to_cart"
                    class="flex-1 min-w-[200px] max-w-[340px] h-[38px] bg-[#6c52ee] hover:bg-[#593fd8] text-white font-serif-text text-xl rounded-[4px] border border-[#4a32b8] transition cursor-pointer shadow-none"
                  >
                    Add to cart
                  </button>
                </div>
              </form>
            <?php endif; ?>

          </div>

          <!-- Right Column: Item Image -->
          <div class="lg:col-span-6 flex justify-center lg:justify-end">
            <div class="w-full max-w-[560px] h-[380px] md:h-[420px] bg-gray-50 flex items-center justify-center overflow-hidden">
              <?php if (!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                <img
                  src="<?php echo htmlspecialchars($item['image_path']); ?>"
                  alt="<?php echo htmlspecialchars($item['title']); ?>"
                  class="w-full h-full object-contain"
                />
              <?php else: ?>
                <span class="text-gray-400 text-sm">No Image</span>
              <?php endif; ?>
            </div>
          </div>

        </div>

      <?php else: ?>
        <div class="flex flex-col items-center justify-center text-center py-24 px-4">
          <p class="text-gray-700 text-xl md:text-2xl font-semibold">
            Item details will appear here.
          </p>
          <p class="text-gray-500 text-base mt-2">
            Once a buyer clicks an item from Gadgets or Books, its photo, description, stock, and Add to Cart option will load here.
          </p>
        </div>
      <?php endif; ?>
    </div>

    <div class="mt-10 mb-3 text-center">
      <a href="home.php" class="text-[#4c5bb8] text-2xl md:text-[28px] font-bold hover:underline">
        Go to Home
      </a>
    </div>

  </div>

  <!-- Quantity Plus/Minus Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const minusBtn = document.getElementById('qty-minus');
      const plusBtn = document.getElementById('qty-plus');
      const qtyInput = document.getElementById('quantity');
      const maxQty = <?php echo (int)$max_qty; ?>;

      if (minusBtn && plusBtn && qtyInput) {
        minusBtn.addEventListener('click', function () {
          let val = parseInt(qtyInput.value, 10) || 1;
          if (val > 1) {
            qtyInput.value = val - 1;
          }
        });

        plusBtn.addEventListener('click', function () {
          let val = parseInt(qtyInput.value, 10) || 1;
          if (val < maxQty) {
            qtyInput.value = val + 1;
          }
        });
      }
    });
  </script>

</body>
</html>