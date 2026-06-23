<?php
require_once 'includes/init.php';

// 1. Logic (Fetch wishlist items)
$stmt = $pdo->prepare("SELECT l.* FROM wishlist w JOIN listings l ON w.listing_id = l.id WHERE w.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$wishlist = $stmt->fetchAll();

ob_start(); // Start capturing
?>

<h1>My Wishlist</h1>
<?php if (empty($wishlist)): ?>
    <div class="empty-state">
        <p>You do not have any product added to wishlist</p>
        <a href="index.php" class="btn-continue">CONTINUE SHOPPING</a>
    </div>
<?php else: ?>
    <p>You have <?php echo count($wishlist); ?> item(s) in your wishlist.</p>
    <!-- Display wishlist items here -->
<?php endif; ?>

<?php
$account_content = ob_get_clean(); 
include 'account_template.php';
?>