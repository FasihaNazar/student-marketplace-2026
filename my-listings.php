<?php
session_start();
require 'db.php';

// Agar user login nahi hai toh login page par bhej dein
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];
$message   = '';
// Delete Listing Logic (Soft Delete)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Sirf usi seller ki apni listing soft-delete ho sake (image file delete NAHI karni)
    $stmt = $conn->prepare("UPDATE listings SET is_deleted = 1 WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("ii", $delete_id, $seller_id);
    $stmt->execute();

    $message = "Listing deleted successfully.";
}

// Us specific seller ki sirf ACTIVE (non-deleted) listings database se fetch karein
$listings = [];
$stmt = $conn->prepare("SELECT id, title, price, image_path, category, item_condition FROM listings WHERE seller_id = ? AND is_deleted = 0 ORDER BY created_at DESC");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $listings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My All Listings | Student Marketplace</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen w-full bg-white px-6 py-6 md:px-12 md:py-8">
<?php include 'navbar.php'; ?>
  <div class="max-w-[1180px] mx-auto flex flex-col justify-between min-h-[calc(100vh-4rem)]">

    <div>
      <!-- Page Heading -->
      <div class="mb-8 pl-1 md:pl-6 mt-4">
        <h1 class="text-[#3f51d5] text-3xl md:text-[36px] font-bold tracking-wide">
          My all listings
        </h1>
      </div>

      <!-- Success Message -->
      <?php if (!empty($message)): ?>
        <div class="mb-6 mx-1 md:mx-6 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm text-center font-medium">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <!-- Dynamic Listings Grid -->
      <?php if (!empty($listings)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 md:gap-12 items-start pl-1 md:pl-6">
          
          <?php foreach ($listings as $item): ?>
            <div class="flex flex-col items-center text-center border border-gray-200 rounded-2xl p-5 shadow-sm">
              <div class="w-full max-w-[270px] h-[230px] flex items-center justify-center mb-4 overflow-hidden bg-gray-50 rounded-xl">
                <?php if (!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                  <img 
                    src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                    alt="<?php echo htmlspecialchars($item['title']); ?>" 
                    class="max-w-full max-h-full object-contain" 
                  />
                <?php else: ?>
                  <span class="text-gray-400 text-sm">No Image</span>
                <?php endif; ?>
              </div>

              <span class="text-xs font-semibold uppercase tracking-wide px-3 py-1 rounded-full bg-[#ece8fa] text-[#5e5ce6] mb-2">
                <?php echo htmlspecialchars($item['category']); ?> • <?php echo htmlspecialchars($item['item_condition']); ?>
              </span>

              <h2 class="text-black text-xl md:text-[22px] font-semibold">
                <?php echo htmlspecialchars($item['title']); ?>
              </h2>

              <p class="text-gray-800 text-lg md:text-[20px] font-medium mt-2">
                Price: Rs. <?php echo htmlspecialchars($item['price']); ?>
              </p>

              <!-- Delete Button -->
              <a href="my-listings.php?delete_id=<?php echo $item['id']; ?>"
                 onclick="return confirm('Are you sure you want to delete this listing?');"
                 class="mt-4 px-5 py-2 text-sm font-semibold text-red-600 border border-red-300 rounded-full hover:bg-red-50 transition">
                Delete
              </a>
            </div>
          <?php endforeach; ?>

        </div>
      <?php else: ?>
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center text-center py-20 px-4">
          <p class="text-gray-600 text-xl md:text-2xl font-medium">
            No items listed yet.
          </p>
          <p class="text-gray-400 text-base mt-2">
            When you submit books or gadgets, your uploaded items will appear here.
          </p>
          <a href="seller-dashboard.php"
             class="mt-6 px-7 py-3 bg-[#7465c8] hover:bg-[#6252b8] text-white font-semibold rounded-full transition shadow-none">
            Add Your First Item
          </a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Bottom Link: Go to Home -->
    <div class="mt-14 mb-4 text-center">
      <a href="home.php" class="text-[#3f20ba] text-2xl md:text-[32px] font-bold hover:underline">
        Go to Home
      </a>
    </div>

  </div>
<!-- Floating Incoming Orders Icon (Seller) -->
<a href="seller-orders.php"
   title="Incoming Orders"
   class="fixed bottom-6 right-6 z-50 bg-[#381ee0] hover:bg-[#2a15b0] text-white px-5 h-12 rounded-full shadow-lg flex items-center gap-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
  </svg>
  Orders
</a>
</body>
</html>