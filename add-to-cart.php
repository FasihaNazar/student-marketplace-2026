<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id  = (int)$_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

    // Database se item ki detail + stock check karein (sirf active items)
    $stmt = $conn->prepare("SELECT id, title, price, image_path, category, stock FROM listings WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();

    // Agar item delete ho chuka hai ya Out of Stock hai
    if (!$item || (int)$item['stock'] <= 0) {
        header("Location: buyer_dashboard1.php?error=out_of_stock");
        exit();
    }

    $available_stock = (int)$item['stock'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Agar item pehle se cart mein hai to stock limit ke andar quantity add karein
    if (isset($_SESSION['cart'][$item_id])) {
        $new_qty = $_SESSION['cart'][$item_id]['quantity'] + $quantity;
        $_SESSION['cart'][$item_id]['quantity'] = min($new_qty, $available_stock);
    } else {
        $_SESSION['cart'][$item_id] = [
            'id'       => $item['id'],
            'title'    => $item['title'],
            'price'    => (float)$item['price'],
            'image'    => $item['image_path'],
            'category' => $item['category'],
            'quantity' => min($quantity, $available_stock)
        ];
    }
}

// Add karne ke baad buyer_dashboard1.php par redirect karein
header("Location: buyer_dashboard1.php?added=1");
exit();
?>