<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$product_id = $_POST['product_id'];
$user_id = $_SESSION['user_id'];

// Check if it's already in the cart
$check = $pdo->prepare("SELECT cart_item_id FROM cart_items WHERE user_id = ? AND product_id = ?");
$check->execute([$user_id, $product_id]);

if ($check->rowCount() > 0) {
    // It's already there, redirect to cart instead of erroring out
    header('Location: cart.php');
    exit;
}

// Insert
$stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id) VALUES (?, ?)");
if ($stmt->execute([$user_id, $product_id])) {
    header('Location: cart.php');
    exit;
} else {
    die("Database error: Could not add to cart.");
}
?>