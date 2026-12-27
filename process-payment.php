<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_now'])) {
    $buyer_id         = (int)$_SESSION['user_id'];
    $item_id          = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $quantity         = isset($_POST['quantity']) && (int)$_POST['quantity'] > 0 ? (int)$_POST['quantity'] : 1;

    $email            = trim($_POST['email'] ?? '');
    $country          = trim($_POST['country'] ?? '');
    $first_name       = trim($_POST['first_name'] ?? '');
    $last_name        = trim($_POST['last_name'] ?? '');
    $address          = trim($_POST['address'] ?? '');
    $city             = trim($_POST['city'] ?? '');
    $postal_code      = trim($_POST['postal_code'] ?? '');
    $payment_method   = trim($_POST['payment_method'] ?? 'cash_on_delivery');
    $card_holder_name = trim($_POST['card_holder_name'] ?? 'N/A (COD)');

    // Item ki price aur stock database se lein
    $stmt_item = $conn->prepare("SELECT title, price, stock FROM listings WHERE id = ? AND is_deleted = 0");
    $stmt_item->bind_param("i", $item_id);
    $stmt_item->execute();
    $item = $stmt_item->get_result()->fetch_assoc();

    if (!$item) {
        die("Error: Item not found (received item_id = " . $item_id . ").");
    }

    // Check karein ke item stock mein hai ya nahi
    if ((int)$item['stock'] <= 0) {
        die("Sorry, this item is out of stock.");
    }

    $total_price = $item['price'] * $quantity;

    // Order database mein save karein (buyer_id ke sath!)
    $stmt = $conn->prepare("INSERT INTO orders 
        (buyer_id, item_id, quantity, total_price, email, country, first_name, last_name, address, city, postal_code, payment_method, card_holder_name) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "iiidsssssssss",
        $buyer_id, $item_id, $quantity, $total_price,
        $email, $country, $first_name, $last_name,
        $address, $city, $postal_code, $payment_method, $card_holder_name
    );

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Stock minus karein (0 se neeche na jaye)
        $upd_stock = $conn->prepare("UPDATE listings SET stock = GREATEST(0, stock - ?) WHERE id = ?");
        $upd_stock->bind_param("ii", $quantity, $item_id);
        $upd_stock->execute();

        // Cart se ordered item hata dein
        unset($_SESSION['cart'][$item_id]);

        header("Location: order-confirmation.php?order_id=" . $order_id);
        exit;
    } else {
        die("Error saving order: " . $stmt->error);
    }
} else {
    header("Location: buyer_dashboard1.php");
    exit;
}
?>