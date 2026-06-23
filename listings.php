<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';

if (!is_user_logged_in()) { header('Location: auth.php'); exit; }

// Fetch user's listings
$stmt = $pdo->prepare("SELECT * FROM listings WHERE seller_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user_id']]);
$my_listings = $stmt->fetchAll();

ob_start();
?>

<div class="account-main-content">
    <h1 style="margin-bottom: 30px;">My Listings</h1>

    <a href="sell.php" class="account-action-btn">Add New Listing</a>
    
    <div class="row" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        <?php if (count($my_listings) > 0): ?>
            <?php foreach ($my_listings as $item): ?>
                <div class="product-card" style="border: 1px solid #eee; padding: 10px; position: relative;">
                    <img src="<?php echo htmlspecialchars($item['photo_cover'] ?? 'assets/images/placeholder.jpg'); ?>" 
                        style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;" 
                        alt="Listing Image">
                    <h3 style="font-size: 16px; margin: 10px 0;"><?php echo strtoupper(htmlspecialchars($item['title'])); ?></h3>
                    <p style="font-weight: 700; margin-bottom: 5px;">R <?php echo number_format($item['price'], 2); ?></p>
                    
                    <div class="actions" style="display: flex; gap: 10px; margin-top: 15px;">
                        <a href="update_listing.php?id=<?php echo $item['id']; ?>" class="btn btn-dark" style="flex: 1; border-radius:0;">Update</a>
                        <a href="process_remove_listing.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-danger" style="flex: 1; border-radius:0;" onclick="return confirm('Are you sure you want to remove this listing?')">Remove</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You have no active listings at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php
$account_content = ob_get_clean();
include 'account_template.php';
?>