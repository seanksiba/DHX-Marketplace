<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_GET['id'])) { header('Location: listings.php'); exit; }

$listing_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ? AND seller_id = ?");
$stmt->execute([$listing_id, $_SESSION['user_id']]);
$item = $stmt->fetch();

if (!$item) { die("Listing not found or access denied."); }

$page_title = 'Update Listing - ' . $item['title'];
include 'includes/header.php';
?>

<main class="sell-page-wrapper">
    <div class="sell-container">
        <h1>Update Item</h1>
        <form action="process_update_listing.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="listing_id" value="<?php echo $item['id']; ?>">

            <div class="sell-form-group">
                <h2>Photos</h2>
                <p class="sub-label">Change photos as needed.</p>
                <div class="photo-upload-grid">
                    <?php 
                    $slots = [
                        'photo_cover'=>'Cover', 'photo_thumb'=>'Thumbnail', 'photo_front'=>'Front', 
                        'photo_back'=>'Back', 'photo_close'=>'Detail', 'photo_label'=>'Label', 
                        'photo_detail'=>'Detail', 'photo_flaws'=>'Flaws'
                    ];
                    foreach($slots as $col => $label): ?>
                        <div class="photo-slot" onclick="document.getElementById('<?php echo $col; ?>').click();"
                            style="background-image: url('<?php echo htmlspecialchars($item[$col]); ?>'); background-size: cover; background-position: center; border: 1px dashed #000;">
                            <span class="slot-caption-text"><?php echo $item[$col] ? 'Change' : $label; ?></span>
                            <input type="file" id="<?php echo $col; ?>" name="<?php echo $col; ?>" accept="image/*" style="display:none;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sell-form-group">
                <h2>Product Name</h2>
                <label for="product-title">Product Name</label>
                <input type="text" id="product-title" name="title" class="sell-input-field" 
                    value="<?php echo htmlspecialchars($item['title']); ?>" required>
            </div>

            <div class="sell-form-group">
                <h2>Description</h2>
                <label for="jersey-description">Description</label>
                <textarea id="jersey-description" name="description" class="sell-textarea-field" required><?php echo htmlspecialchars($item['description']); ?></textarea>
            </div>

            <div class="sell-form-group">
                <h2>Info</h2>
                <div style="display: flex; flex-direction: column; gap: 20px; margin-top: 10px;">
                    
                    <div>
                        <label>Sport</label>
                        <select name="sport" class="sell-select-field">
                            <option value="diski" <?php if($item['sport']=='diski') echo 'selected'; ?>>Diski</option>
                            <option value="rugby" <?php if($item['sport']=='rugby') echo 'selected'; ?>>Rugby</option>
                            <option value="cricket" <?php if($item['sport']=='cricket') echo 'selected'; ?>>Cricket</option>
                        </select>
                    </div>

                    <div>
                        <label>Specify team</label>
                        <input type="text" name="team" class="sell-input-field" value="<?php echo htmlspecialchars($item['team']); ?>" required>
                    </div>

                    <div>
                        <label>Condition</label>
                        <select name="condition" class="sell-select-field">
                            <option value="mint" <?php if($item['condition']=='mint') echo 'selected'; ?>>Mint</option>
                            <option value="like-new" <?php if($item['condition']=='like-new') echo 'selected'; ?>>Like New</option>
                            <option value="worn" <?php if($item['condition']=='worn') echo 'selected'; ?>>Worn</option>
                            <option value="fair" <?php if($item['condition']=='fair') echo 'selected'; ?>>Fair</option>
                        </select>
                    </div>

                    <div>
                        <label>Size</label>
                        <input type="text" name="size" class="sell-input-field" value="<?php echo htmlspecialchars($item['size']); ?>" required>
                    </div>

                    <div>
                        <label>Tags (optional)</label>
                        <input type="text" name="tags" class="sell-input-field" value="<?php echo htmlspecialchars($item['tags']); ?>">
                    </div>
                </div>
            </div>

            <div class="sell-form-group">
                <h2>Product price</h2>
                <input type="text" name="price" class="sell-input-field" value="<?php echo htmlspecialchars($item['price']); ?>" required>
            </div>

            <div class="sell-form-group">
                <h2>Location</h2>
                <input type="text" name="location" class="sell-input-field" value="<?php echo htmlspecialchars($item['location']); ?>" required>
            </div>

            <div class="sell-action-row" style="margin-top: 30px; display: flex; justify-content: center; gap: 15px; align-items: center;">
                <button type="submit" class="cta-button">Update</button>
                <a href="listings.php" class="cancel-button">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>