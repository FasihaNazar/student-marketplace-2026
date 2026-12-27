<?php
session_start();
require 'db.php'; // Agar aapki connection file ka naam db_connect.php hai toh yahan db_connect.php likh dein

$items_per_page = 6; // Ek page par 6 items (3x2 grid)
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $items_per_page;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

$items = [];
$total_items = 0;

if (!empty($search_query)) {
    $like = "%" . $search_query . "%";
    $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM listings WHERE category = 'gadgets' AND is_deleted = 0 AND (title LIKE ? OR author_or_brand LIKE ?)");
    $count_stmt->bind_param("ss", $like, $like);
    $count_stmt->execute();
    $total_items = (int)$count_stmt->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT id, title, author_or_brand, item_condition, price, contact_number, image_path, stock FROM listings WHERE category = 'gadgets' AND is_deleted = 0 AND (title LIKE ? OR author_or_brand LIKE ?) ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $like, $like, $items_per_page, $offset);
} else {
    $total_res = $conn->query("SELECT COUNT(*) as total FROM listings WHERE category = 'gadgets' AND is_deleted = 0");
    $total_items = (int)$total_res->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT id, title, author_or_brand, item_condition, price, contact_number, image_path, stock FROM listings WHERE category = 'gadgets' AND is_deleted = 0 ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $items_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

$total_pages = ceil($total_items / $items_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gadgets & Study Related Items | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Poppins:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #dedaf6;
    }
    .font-serif-heading {
      font-family: 'Merriweather', Georgia, serif;
    }
  </style>
</head>
<body class="min-h-screen w-full relative px-6 py-5 md:px-12 md:py-6 flex flex-col justify-between">

  <!-- Top-Left Back Arrow Button -->
  <a href="home.php" title="Back to Home"
     class="fixed top-2 left-2 z-50 w-9 h-9 bg-white border-[2.5px] border-black text-black rounded-full flex items-center justify-center hover:bg-gray-100 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </a>

  <!-- Top-Right Next Arrow Button (Books/Next Buyer Page ke liye) -->
  <a href="buyer_dashboard2.php" title="Next Page"
     class="fixed top-2 right-2 z-50 w-9 h-9 bg-black text-white rounded-full flex items-center justify-center hover:bg-gray-800 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </a>

  <div class="max-w-[1220px] w-full mx-auto">

    <!-- Top Header Area -->
    <div class="relative flex flex-col md:flex-row items-center justify-between pt-2 mb-6">

      <!-- Top-Left Small Logo (assets/title.png) -->
      <div class="ml-10 md:ml-10 self-start">
        <img src="assets/title.png" alt="Student Marketplace" class="h-10 md:h-12 w-auto object-contain" />
      </div>

      <!-- Center Main Heading -->
      <div class="text-center mt-4 md:mt-0 md:absolute md:left-1/2 md:-translate-x-1/2 md:top-1">
        <h1 class="font-serif-heading text-2xl md:text-[34px] font-bold tracking-wide">
          <span class="text-black">Student</span>
          <span class="text-[#4f2cc9]"> Marketplace</span>
        </h1>
        <h2 class="font-serif-heading text-lg md:text-[24px] font-bold text-black mt-1">
          Gadgets and study related items
        </h2>
      </div>

      <!-- Right Side: Search Form -->
      <form action="buyer_dashboard1.php" method="GET" class="mt-6 md:mt-8 md:mr-10 flex items-center gap-2">
        <input
          type="text"
          name="search"
          value="<?php echo htmlspecialchars($search_query); ?>"
          placeholder="Search"
          class="w-[150px] md:w-[170px] bg-transparent border-b border-gray-500 text-black placeholder-gray-700 italic text-base md:text-lg focus:outline-none focus:border-[#4f2cc9] pb-0.5"
        />
        <button type="submit" title="Search"
                class="w-10 h-10 bg-white rounded-md border border-blue-200 flex items-center justify-center hover:bg-blue-50 transition cursor-pointer">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#2f7cf6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </button>
      </form>

    </div>

    <!-- Items Display Grid (Exact 3-Column Figma Format) -->
    <div class="mt-10 md:mt-14">
      <?php if (!empty($items)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-10 gap-y-12 items-start">

          <?php foreach ($items as $item): ?>
            <?php $is_out_of_stock = (isset($item['stock']) && (int)$item['stock'] <= 0); ?>
            <a href="item-details.php?id=<?php echo (int)$item['id']; ?>" class="flex flex-col items-start group cursor-pointer">
              <!-- Item Image Box -->
              <div class="relative w-full h-[220px] bg-white rounded-sm overflow-hidden flex items-center justify-center mb-3 group-hover:shadow-md transition">
                <?php if ($is_out_of_stock): ?>
                  <span class="absolute top-2.5 right-2.5 z-10 px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full shadow-sm">
                    Out of Stock
                  </span>
                <?php endif; ?>
                <?php if (!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                  <img
                    src="<?php echo htmlspecialchars($item['image_path']); ?>"
                    alt="<?php echo htmlspecialchars($item['title']); ?>"
                    class="w-full h-full object-contain p-2 group-hover:scale-105 transition <?php echo $is_out_of_stock ? 'opacity-60' : ''; ?>"
                  />
                <?php else: ?>
                  <span class="text-gray-400 text-sm">No Image</span>
                <?php endif; ?>
              </div>
              <!-- Item Title -->
              <h3 class="text-black text-xl md:text-[22px] font-normal leading-snug group-hover:text-[#4f2cc9] transition">
                <?php echo htmlspecialchars($item['title']); ?>
              </h3>
              <!-- Item Price -->
              <p class="text-black text-lg md:text-[20px] font-normal mt-0.5">
                Price: Rs. <?php echo htmlspecialchars($item['price']); ?>
              </p>
              <?php if ($is_out_of_stock): ?>
                <span class="mt-1 inline-block px-2.5 py-0.5 bg-red-100 text-red-700 text-xs font-semibold rounded border border-red-200">
                  Out of Stock
                </span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>

        </div>
      <?php else: ?>
        <!-- Empty State (Jab abhi koi gadget item upload nahi hua) -->
        <div class="flex flex-col items-center justify-center text-center py-24 px-4">
          <p class="text-[#1f1f29] text-xl md:text-2xl font-semibold">
            No gadgets or study items available yet.
          </p>
          <p class="text-gray-600 text-base mt-2">
            Items uploaded by sellers will appear here automatically.
          </p>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- Pagination (Sirf tab show hogi jab items 1 page se zyada honge: $total_pages > 1) -->
  <?php if ($total_pages > 1): ?>
    <div class="w-full flex items-center justify-center gap-3 mt-12 mb-2">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <?php
          $page_url = "buyer_dashboard1.php?page=" . $i;
          if (!empty($search_query)) {
            $page_url .= "&search=" . urlencode($search_query);
          }
        ?>
        <a href="<?php echo $page_url; ?>"
           class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-medium transition <?php echo ($i === $current_page) ? 'bg-white text-black font-bold' : 'text-black hover:bg-white/60'; ?>">
          <?php echo $i; ?>
        </a>
      <?php endfor; ?>

      <!-- Next Page Arrow (») -->
      <?php if ($current_page < $total_pages): ?>
        <?php
          $next_url = "buyer_dashboard1.php?page=" . ($current_page + 1);
          if (!empty($search_query)) {
            $next_url .= "&search=" . urlencode($search_query);
          }
        ?>
        <a href="<?php echo $next_url; ?>"
           class="w-9 h-9 rounded-full flex items-center justify-center text-base font-bold text-black hover:bg-white/60 transition">
          &raquo;
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
<?php
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c_item) {
        $cart_count += (int)$c_item['quantity'];
    }
}
?>
<!-- Floating Cart Icon -->
<a href="my-cart.php"
   title="View Cart"
   class="fixed bottom-6 right-6 z-50 bg-[#6c52ee] hover:bg-[#593fd8] text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
  </svg>
  <?php if ($cart_count > 0): ?>
    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">
      <?php echo $cart_count; ?>
    </span>
  <?php endif; ?>
</a>
<!-- Floating My Orders Icon (Buyer) -->
<a href="my-orders.php"
   title="My Orders"
   class="fixed bottom-24 right-6 z-50 bg-black hover:bg-gray-800 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
  </svg>
</a>
</body>
</html>
