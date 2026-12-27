<?php
session_start();
require 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Quantity update (+ / -) aur Remove handling (DB stock check ke sath)
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        if ($_GET['action'] === 'inc') {
            $stmt = $conn->prepare("SELECT stock FROM listings WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $max_stock = ($row && (int)$row['stock'] > 0) ? (int)$row['stock'] : 1;

            if ($_SESSION['cart'][$id]['quantity'] < $max_stock) {
                $_SESSION['cart'][$id]['quantity'] += 1;
            }
        } elseif ($_GET['action'] === 'dec') {
            $_SESSION['cart'][$id]['quantity'] -= 1;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        } elseif ($_GET['action'] === 'remove') {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: my-cart.php");
    exit();
}

$cart_items = $_SESSION['cart'];
$grand_total = 0;
foreach ($cart_items as $id => $ci) {
    $grand_total += $ci['price'] * $ci['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Cart | Student Marketplace</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

  <?php
    $back_url = "buyer_dashboard1.php";
    include 'navbar.php';
  ?>

  <div class="max-w-[960px] w-full mx-auto px-6 py-8 flex-1">
    <h1 class="text-3xl font-bold text-black mb-6">Your Cart</h1>

    <?php if (empty($cart_items)): ?>
      <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
        <p class="text-gray-600 text-lg mb-4">Your cart is currently empty.</p>
        <a href="buyer_dashboard1.php" class="inline-block px-6 py-2.5 bg-[#6c52ee] text-white rounded-md font-semibold hover:bg-[#593fd8] transition">
          Continue Shopping
        </a>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($cart_items as $id => $ci): ?>
          <?php
            $s_stmt = $conn->prepare("SELECT stock FROM listings WHERE id = ?");
            $s_stmt->bind_param("i", $id);
            $s_stmt->execute();
            $s_row = $s_stmt->get_result()->fetch_assoc();
            $max_stock = ($s_row && (int)$s_row['stock'] > 0) ? (int)$s_row['stock'] : 1;
            $at_max = ((int)$ci['quantity'] >= $max_stock);
          ?>
          <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4 w-full sm:w-auto">
              <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                <?php if (!empty($ci['image']) && file_exists($ci['image'])): ?>
                  <img src="<?php echo htmlspecialchars($ci['image']); ?>" alt="" class="w-full h-full object-contain" />
                <?php else: ?>
                  <span class="text-xs text-gray-400">No Img</span>
                <?php endif; ?>
              </div>
              <div>
                <h2 class="font-bold text-black text-base"><?php echo htmlspecialchars($ci['title']); ?></h2>
                <p class="text-sm text-gray-600">Rs. <?php echo number_format($ci['price'], 2); ?></p>
                <p class="text-xs text-gray-500 mt-0.5">Available stock: <?php echo $max_stock; ?></p>
              </div>
            </div>

            <!-- Quantity Controls & Remove -->
            <div class="flex items-center gap-4">
              <div class="flex items-center border border-gray-300 rounded-md overflow-hidden">
                <a href="my-cart.php?action=dec&id=<?php echo $id; ?>" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 font-bold text-black">-</a>
                <span class="px-4 py-1 text-sm font-semibold"><?php echo (int)$ci['quantity']; ?></span>
                <?php if ($at_max): ?>
                  <span title="Maximum stock reached" class="px-3 py-1 bg-gray-100 text-gray-400 font-bold cursor-not-allowed select-none">+</span>
                <?php else: ?>
                  <a href="my-cart.php?action=inc&id=<?php echo $id; ?>" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 font-bold text-black">+</a>
                <?php endif; ?>
              </div>

              <span class="font-bold text-black w-24 text-right">
                Rs. <?php echo number_format($ci['price'] * $ci['quantity'], 0); ?>
              </span>

              <a href="my-cart.php?action=remove&id=<?php echo $id; ?>"
                 title="Remove item"
                 class="text-red-500 hover:text-red-700 font-bold text-lg px-2">
                ✕
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Total & Proceed to Checkout -->
      <?php
        $first_id  = key($cart_items);
        $first_qty = (int)$cart_items[$first_id]['quantity'];
      ?>
      <div class="mt-8 bg-white border border-gray-200 rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <p class="text-gray-600 text-sm">Grand Total</p>
          <p class="text-2xl font-bold text-black">Rs. <?php echo number_format($grand_total, 2); ?></p>
        </div>

        <a href="cart.php?item_id=<?php echo (int)$first_id; ?>&quantity=<?php echo $first_qty; ?>"
           class="w-full sm:w-auto text-center px-8 py-3 bg-[#6c52ee] hover:bg-[#593fd8] text-white font-semibold rounded-md transition">
          Proceed to Checkout →
        </a>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>