<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if (!$pdo) {
    die("Database connection failed.");
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User session not found. Please log in.");
}

// Move items from cart to 'sold' status
$stmt = $pdo->prepare("SELECT product_id FROM cart_items WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

foreach($items as $item) {
    // Lock the listing
    $update = $pdo->prepare("UPDATE listings SET is_locked = 1, status = 'sold' WHERE id = ?");
    $update->execute([$item['product_id']]);
}

// Clear the cart
$clear = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
$clear->execute([$_SESSION['user_id']]);

echo "<h1>Payment Successful!</h1><p>Your order is being processed.</p><a href='index.php'>Return Home</a>";
?>