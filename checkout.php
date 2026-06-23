<?php
// 1. Initial Setup
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

// 2. Data Retrieval
// Fetch User Address
$stmtAddr = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_primary = 1");
$stmtAddr->execute([$_SESSION['user_id']]);
$address = $stmtAddr->fetch();

if (!$address) { header('Location: add_address.php'); exit; }

// Fetch Cart Items
$stmtCart = $pdo->prepare("SELECT l.title, l.price, l.photo_cover FROM cart_items c JOIN listings l ON c.product_id = l.id WHERE c.user_id = ?");
$stmtCart->execute([$_SESSION['user_id']]);
$cart_items = $stmtCart->fetchAll();

// Calculate Total
$total_price = array_sum(array_column($cart_items, 'price'));

// 3. Load Header
include __DIR__ . '/includes/header.php'; 
?>

<h1 style="text-align: center; font-family: 'Urbanist', sans-serif; font-size: 40px; margin: 50px 0;">
    Checkout
</h1>
<div class="checkout-container">
    <section class="order-summary-area">
        <h2>Order Summary</h2>
        <?php foreach($cart_items as $item): ?>
            <div class="summary-item" style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                <img src="<?= htmlspecialchars($item['photo_cover']) ?>" 
                    onerror="this.src='assets/images/placeholder.jpg';" 
                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                <div>
                    <p style="font-weight: bold; margin: 0;"><?= htmlspecialchars($item['title']) ?></p>
                    <p style="color: #666; margin: 5px 0 0 0;">R <?= number_format($item['price'], 2) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        <div style="border-top: 1px dashed #ccc; margin-top: 20px; padding-top: 20px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: #555;">Subtotal</span>
                <span style="font-weight: 600;">R <?= number_format($total_price, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2em; margin-top: 10px;">
                <span>Total</span>
                <span>R <?= number_format($total_price, 2) ?></span>
            </div>
        </div>
    </section>

    <section class="delivery-area">
        <h2>1. Delivery Details</h2>
        <p style="line-height: 1.6;">
            <?= htmlspecialchars($address['first_name'] . ' ' . $address['last_name']) ?><br>
            <?= htmlspecialchars($address['street_address']) ?><br>
            <?= htmlspecialchars($address['suburb'] . ', ' . $address['city']) ?><br>
            <?= htmlspecialchars($address['postal_code']) ?><br>
            Mobile: <?= htmlspecialchars($address['mobile']) ?>
        </p>
    </section>

    <section class="payment-area">
        <h2>2. Payment</h2>
        <div style="margin-bottom: 15px;">
            <img src="assets/images/payment-icons.png" alt="Visa Mastercard" style="height: 25px;">
        </div>
        <form action="https://sandbox.payfast.co.za/eng/process" method="POST">
            <input type="hidden" name="merchant_id" value="10047293">
            <input type="hidden" name="merchant_key" value="zks0gmk7dbg7z">
            <input type="hidden" name="amount" value="<?= number_format($total_price, 2, '.', '') ?>">
            <input type="hidden" name="item_name" value="DHX Order #<?= $_SESSION['user_id'] ?>">
            <input type="hidden" name="return_url" value="https://dhx.infinityfree.io/success.php">
            <input type="hidden" name="cancel_url" value="https://dhx.infinityfree.io/cart.php">
            
            <button type="submit" class="pay-now-btn">PAY NOW</button>
        </form>
    </section>
</div>

<?php 
// 4. Load Footer
include __DIR__ . '/includes/footer.php'; 
?>