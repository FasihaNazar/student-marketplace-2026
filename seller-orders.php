<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$seller_id = (int)$_SESSION['user_id'];

// Status update handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id   = (int)$_POST['order_id'];
    $new_status = $_POST['status'] ?? 'Not Delivered Yet';
    $allowed    = ['Not Delivered Yet', 'On the Way', 'Delivered'];

    if (in_array($new_status, $allowed)) {
        // Sirf usi order ko update karein jo is seller ke item ka ho
     if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id   = (int)$_POST['order_id'];
    $new_status = trim($_POST['status'] ?? 'Not Delivered Yet');
    $allowed    = ['Not Delivered Yet', 'On the Way', 'Delivered'];

    if (in_array($new_status, $allowed)) {
        $up = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $up->bind_param("si", $new_status, $order_id);
        $up->execute();
    }
    header("Location: seller-orders.php?updated=1");
    exit();
}
        $up->bind_param("sii", $new_status, $order_id, $seller_id);
        $up->execute();
    }
    header("Location: seller-orders.php?updated=1");
    exit();
}

// Sirf is seller ke items ke orders fetch karein (complete checkout info ke sath)
$stmt = $conn->prepare("
    SELECT o.id AS order_id, o.quantity, o.total_price, o.status, o.created_at,
           o.email, o.country, o.first_name, o.last_name,
           o.address, o.city, o.postal_code,
           o.payment_method, o.card_holder_name,
           l.title, l.image_path, l.is_deleted,
           l.category, l.author_or_brand, l.item_condition, l.price AS unit_price, l.stock, l.contact_number
    FROM orders o
    INNER JOIN listings l ON o.item_id = l.id
    WHERE l.seller_id = ?
    ORDER BY o.id DESC
");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Incoming Orders | Seller Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

  <?php
    $back_url = "seller-dashboard.php";
    include 'navbar.php';
  ?>

  <div class="max-w-[1040px] w-full mx-auto px-6 py-8 flex-1">
   <h1 class="text-3xl font-bold text-black mb-2">Orders</h1>
    <p class="text-gray-600 text-sm mb-6">Update order status here — buyers will see changes immediately.</p>

    <?php if (isset($_GET['updated'])): ?>
      <div class="mb-5 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
        Order status updated successfully!
      </div>
    <?php endif; ?>

    <?php if ($orders->num_rows === 0): ?>
      <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
        <p class="text-gray-600 text-lg">No orders received for your listings yet.</p>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php while ($o = $orders->fetch_assoc()): ?>
          <div class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
            <div class="flex flex-col sm:flex-row items-start gap-4 flex-1">
              <!-- Item Image -->
              <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                <?php if (!empty($o['image_path']) && file_exists($o['image_path'])): ?>
                  <img src="<?php echo htmlspecialchars($o['image_path']); ?>" alt="" class="w-full h-full object-contain" />
                <?php else: ?>
                  <span class="text-xs text-gray-400">No Img</span>
                <?php endif; ?>
              </div>

              <!-- Order & Complete Buyer Checkout Details -->
              <div class="text-sm text-gray-700 space-y-1">
                <p class="text-xs text-gray-500">
                  Order #<?php echo (int)$o['order_id']; ?>
                  <?php if (!empty($o['created_at'])): ?>
                    &bull; <?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($o['created_at']))); ?>
                  <?php endif; ?>
                </p>

                <h2 class="font-bold text-black text-base">
                  <?php echo htmlspecialchars($o['title'] ?? 'Item'); ?>
                </h2>
                <?php if (isset($o['is_deleted']) && (int)$o['is_deleted'] === 1): ?>
                  <span class="inline-block px-2.5 py-0.5 bg-red-100 text-red-600 text-xs font-semibold rounded-full border border-red-200">
                    Listing Deleted
                  </span>
                <?php endif; ?>
                <p>
                  Qty: <strong class="text-black"><?php echo (int)$o['quantity']; ?></strong> |
                  Total: <strong class="text-black">Rs. <?php echo number_format((float)$o['total_price'], 2); ?></strong>
                </p>
                 <!-- Product Information (jo seller ne add ki thi) -->
                <div class="pt-2 mt-2 border-t border-gray-100 text-xs sm:text-sm space-y-0.5 text-gray-600">
                  <p>
                    <strong class="text-gray-900">Category:</strong> <?php echo htmlspecialchars(ucfirst($o['category'] ?? 'N/A')); ?>
                    &nbsp;|&nbsp;
                    <strong class="text-gray-900">Condition:</strong> <?php echo htmlspecialchars(ucfirst($o['item_condition'] ?? 'N/A')); ?>
                  </p>
                  <?php if (!empty($o['author_or_brand'])): ?>
                    <p><strong class="text-gray-900">Brand / Author:</strong> <?php echo htmlspecialchars($o['author_or_brand']); ?></p>
                  <?php endif; ?>
                  <p>
                    <strong class="text-gray-900">Unit Price:</strong> Rs. <?php echo number_format((float)($o['unit_price'] ?? 0), 2); ?>
                    &nbsp;|&nbsp;
                    <strong class="text-gray-900">Stock Left:</strong> <?php echo (int)($o['stock'] ?? 0); ?>
                  </p>
                  <?php if (!empty($o['contact_number'])): ?>
                    <p><strong class="text-gray-900">Seller Contact:</strong> <?php echo htmlspecialchars($o['contact_number']); ?></p>
                  <?php endif; ?>
                </div>
                <div class="pt-2 mt-2 border-t border-gray-100 text-xs sm:text-sm space-y-0.5 text-gray-600">
                  <p><strong class="text-gray-900">Buyer:</strong> <?php echo htmlspecialchars(trim(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? ''))); ?></p>
                  <p><strong class="text-gray-900">Email:</strong> <?php echo htmlspecialchars($o['email'] ?? 'N/A'); ?></p>
                  <p><strong class="text-gray-900">Address:</strong> <?php echo htmlspecialchars($o['address'] ?? ''); ?><?php echo !empty($o['city']) ? ', ' . htmlspecialchars($o['city']) : ''; ?><?php echo !empty($o['postal_code']) ? ', ' . htmlspecialchars($o['postal_code']) : ''; ?><?php echo !empty($o['country']) ? ', ' . htmlspecialchars($o['country']) : ''; ?></p>
                  <p><strong class="text-gray-900">Payment:</strong> <?php echo htmlspecialchars($o['payment_method'] ?? 'N/A'); ?><?php if (!empty($o['card_holder_name'])): ?> (Card Holder: <?php echo htmlspecialchars($o['card_holder_name']); ?>)<?php endif; ?></p>
                </div>
              </div>
            </div>

            <!-- Status Update Form -->
            <form action="seller-orders.php" method="POST" class="flex items-center gap-2 w-full lg:w-auto flex-shrink-0">
              <input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>" />
              <select name="status" class="border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#6c52ee]">
                <option value="Not Delivered Yet" <?php if ($o['status'] === 'Not Delivered Yet') echo 'selected'; ?>>Not Delivered Yet</option>
                <option value="On the Way" <?php if ($o['status'] === 'On the Way') echo 'selected'; ?>>On the Way</option>
                <option value="Delivered" <?php if ($o['status'] === 'Delivered') echo 'selected'; ?>>Delivered</option>
              </select>
              <button type="submit" name="update_status"
                      class="px-4 py-2 bg-[#6c52ee] hover:bg-[#593fd8] text-white text-sm font-semibold rounded-md transition cursor-pointer">
                Update
              </button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Bottom Center: Go to Home Link -->
  <div class="mt-10 mb-6 text-center">
    <a href="home.php" class="text-[#4c5bb8] text-xl md:text-2xl font-bold hover:underline">
      Go to Home
    </a>
  </div>

</body>
</html>