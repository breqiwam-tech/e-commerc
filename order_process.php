<?php
session_start();
include "config/database.php";

$user_id = 1;

if (!isset($_POST['product_id'])) {
    header("Location: index.php");
    exit;
}

$product_id = (int) $_POST['product_id'];
$quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

$product = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT * FROM products WHERE id = $product_id"
));

if (!$product) {
    header("Location: index.php?error=product");
    exit;
}

$total = $product['price'] * $quantity;

mysqli_query($conn, "
    INSERT IGNORE INTO users (id, email, password, full_name) 
    VALUES (1, 'guest@diystore.com', 'guest123', 'Guest User')
");

mysqli_query($conn, "
    INSERT INTO orders (user_id, total_amount, shipping_address, status)
    VALUES ($user_id, $total, 'Address pending', 'pending')
");

$order_id = mysqli_insert_id($conn);

mysqli_query($conn, "
    INSERT INTO order_items (order_id, product_id, quantity, price)
    VALUES ($order_id, $product_id, $quantity, {$product['price']})
");


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id) {
        $item['quantity'] += $quantity;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['cart'][] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image_url'],
        'quantity' => $quantity
    ];
}

$_SESSION['order_success'] = "Order #$order_id berhasil dibuat!";
header("Location: cart.php");
exit;
?>