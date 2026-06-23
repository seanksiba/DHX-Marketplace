<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // 1. Unlock the listing
    $pdo->prepare("UPDATE listings SET is_locked = 0 WHERE id = ?")->execute([$product_id]);

    // 2. Remove from cart_items table
    $pdo->prepare("DELETE FROM cart_items WHERE product_id = ? AND user_id = ?")
        ->execute([$product_id, $_SESSION['user_id']]);

    header('Location: cart.php');
    exit;
}
?>