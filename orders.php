<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

// Fetch orders (using buyer_id to match your orders table schema)
$stmt = $pdo->prepare("
    SELECT o.*, l.title, l.photo_cover 
    FROM orders o
    JOIN listings l ON o.listing_id = l.id
    WHERE o.buyer_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

ob_start(); // Start capturing output for account_template
?>

<h1>Order History</h1>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <p>No orders found.</p>
        <p>There are no orders associated with your account at this time. Your order history is saved for 2 years after an order is placed. If you have any questions about your order, please contact us below.</p>
        <br>
        <a href="contact_us.php" class="btn-continue">Contact Us</a>
    </div>
<?php else: ?>
    <p>You have <?php echo count($orders); ?> order(s) in your history.</p>
    <!-- Display order details here -->
<?php endif; ?>

<?php
$account_content = ob_get_clean(); 
include 'account_template.php';
?>