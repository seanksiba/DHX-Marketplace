<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';

if (!is_user_logged_in()) { header('Location: auth.php'); exit; }

if (isset($_GET['id'])) {
    $listing_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Securely delete only if the listing belongs to the logged-in seller
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ? AND seller_id = ?");
    $stmt->execute([$listing_id, $user_id]);

    header('Location: listings.php?success=removed');
    exit;
} else {
    header('Location: listings.php');
    exit;
}
?>