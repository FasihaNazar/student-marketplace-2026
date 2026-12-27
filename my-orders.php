<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$buyer_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT o.id AS order_id, o.quantity, o.total_price, o.payment_method, o.status, o.address, o.city,
           l.title, l.image_path, l.category, l.is_deleted
    FROM orders o
    LEFT JOIN listings l ON o.item_id = l.id
    WHERE o.buyer_id = ?
    ORDER BY o.id DESC
");
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<!-- for buyer can see his orders -->
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Orders | Student Marketplace</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

  <?php
    $back_url = "buyer_dashboard1.php";
    include 'navbar.php';
  ?>

  <div class="max-w-[960px] w-full mx-auto px-6 py-8 flex-1">
    <h1 class="text-3xl font-bold text-black mb-6">My Orders</h1>

    <?php if ($orders->num_rows === 0): ?>
      <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
        <p class="text-gray-600 text-lg mb-4">You haven't placed any orders yet.</p>
        <a href="buyer_dashboard1.php" class="inline-block px-6 py-2.5 bg-[#6c52ee] text-white rounded-md font-semibold hover:bg-[#593fd8]">
          Start Shopping
        </a>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php while ($o = $orders->fetch_assoc()): ?>
          <?php
            $status = $o['status'] ?: 'Not Delivered Yet';
            $badge_class = 'bg-yellow-100 text-yellow-800 border-yellow-300';
            if ($status === 'On the Way') {
                $badge_class = 'bg-blue-100 text-blue-800 border-blue-300';
            } elseif ($status === 'Delivered') {
                $badge_class = 'bg-green-100 text-green-800 border-green-300';
            }
          ?>
          <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
              <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                <?php if (!empty($o['image_path']) && file_exists($o['image_path'])): ?>
                  <img src="<?php echo htmlspecialchars($o['image_path']); ?>" alt="" class="w-full h-full object-contain" />
                <?php else: ?>
                  <span class="text-xs text-gray-400">No Img</span>
                <?php endif; ?>
              </div>
              <div>
                <p class="text-xs text-gray-500">Order #<?php echo (int)$o['order_id']; ?></p>
                <h2 class="font-bold text-black text-base"><?php echo htmlspecialchars($o['title'] ?? 'Item'); ?></h2>

               <?php if (isset($o['is_deleted']) && (int)$o['is_deleted'] === 1 && $status !== 'Delivered'): ?>
                  <div class="inline-block my-1 px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 text-xs font-medium rounded-md">
                    Listing deleted — you will still receive your order.
                  </div>
                <?php endif; ?>

                <p class="text-sm text-gray-600 mt-1">
                  Qty: <span class="font-semibold text-black"><?php echo (int)$o['quantity']; ?></span> |
                  Total: <span class="font-semibold text-black">Rs. <?php echo number_format((float)$o['total_price'], 2); ?></span>
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                  Delivery to: <?php echo htmlspecialchars($o['address'] . ', ' . $o['city']); ?>
                </p>
              </div>
            </div>

            <!-- Live Order Status Badge -->
            <span class="px-4 py-1.5 rounded-full text-xs font-bold border <?php echo $badge_class; ?>">
              <?php echo htmlspecialchars($status); ?>
            </span>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>