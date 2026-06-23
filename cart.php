<?php
require_once __DIR__ . '/includes/init.php'; 
// If init.php doesn't have session_start(), add it here:
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) {
    die("You are not logged in. Please <a href='auth.php'>log in</a> to view your bag.");
}
require_once __DIR__ . '/includes/db.php';

// Fetch items
$stmt = $pdo->prepare("SELECT l.* FROM cart_items c 
                       JOIN listings l ON c.product_id = l.id 
                       WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

// Calculate total for order summary
$total = 0;
foreach ($cart_items as $item) { $total += $item['price']; }
?>

<?php include 'includes/header.php'; ?>

<main class="cart-container">
    <section class="cart-items">
        <h1>My Bag (<?php echo count($cart_items); ?>)</h1>
        <?php if (count($cart_items) > 0): ?>
            <?php foreach ($cart_items as $item): ?>
            <div class="cart-card">
                <img src="<?php echo htmlspecialchars($item['photo_cover']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <div class="cart-details">
                    <h3><?php echo htmlspecialchars(strtoupper($item['title'])); ?></h3>
                    <p class="meta">Condition: <?php echo htmlspecialchars($item['condition']); ?></p>
                    <div class="cart-actions">
                        <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="remove-btn">× Remove</a>
                        <a href="add_to_wishlist.php?id=<?php echo $item['id']; ?>" class="wishlist-heart">♥ Saved</a>
                    </div>
                </div>
                <div class="cart-price">R <?php echo number_format($item['price'], 2); ?></div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Your bag is empty.</p>
        <?php endif; ?>
    </section>

    <aside class="cart-summary">
        <h2>Order Summary</h2>
        <div class="summary-line"><span>Total</span> <span>R <?php echo number_format($total, 2); ?></span></div>
        <a href="checkout.php" class="btn-checkout">PROCEED TO CHECKOUT</a>
    </aside>
</main>

<?php include 'includes/footer.php'; ?>