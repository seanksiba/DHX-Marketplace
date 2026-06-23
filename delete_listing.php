<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
// Ensure the user owns this listing before deleting
$stmt = $pdo->prepare("DELETE FROM listings WHERE id = ? AND user_id = ?");
$stmt->execute([$_GET['id'], $_SESSION['user_id']]);
header('Location: account.php');
?>