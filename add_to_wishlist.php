<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['product_id']]);
    
    // Redirect back to the product page instead of outputting JSON
    header("Location: product.php?id=" . $_POST['product_id']);
    exit;
}
?>