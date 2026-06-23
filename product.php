<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'includes/init.php'; 
include 'includes/db.php';   
include 'includes/header.php';

global $pdo;

$product_id = $_GET['id'] ?? 0;
// Fetch main product
$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = :id");
$stmt->execute(['id' => $product_id]);
$p = $stmt->fetch();

if (!$p) { die("Product not found."); }

// Fetch additional gallery images
$img_stmt = $pdo->prepare("SELECT url FROM product_images WHERE product_id = ?");
$img_stmt->execute([$product_id]);
$additional_images = $img_stmt->fetchAll();

// Fetch recommendations (using 'sport' column)
$rec_stmt = $pdo->prepare("SELECT * FROM listings WHERE sport = ? AND id != ? LIMIT 5");
$rec_stmt->execute([$p['sport'], $product_id]);

// --- MAPPING LOGIC TO YOUR DATABASE ---
$img_src = !empty($p['photo_cover']) ? htmlspecialchars($p['photo_cover']) : '';
$title = !empty($p['title']) ? strtoupper($p['title']) : 'VINTAGE SPORTS APPAREL';
$price = !empty($p['price']) ? number_format($p['price'], 2, '.', ' ') : '0.00';
$desc = !empty($p['description']) ? nl2br(htmlspecialchars($p['description'])) : '<em>No description available.</em>';

$team = !empty($p['team']) ? htmlspecialchars($p['team']) : 'N/A';
$cond = !empty($p['condition']) ? htmlspecialchars($p['condition']) : 'Not specified';
$loc  = !empty($p['location']) ? htmlspecialchars($p['location']) : 'Not specified';
?>

<main class="product-detail-master">
    <div class="product-grid-container">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

        <div class="swiper product-gallery">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="<?php echo $p['photo_cover']; ?>"></div>
                <?php foreach($additional_images as $img): ?>
                    <div class="swiper-slide"><img src="<?php echo $img['url']; ?>"></div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
        const swiper = new Swiper('.product-gallery', {
            loop: true,
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            pagination: { el: '.swiper-pagination' },
        });
        </script>

        <div class="purchase-col">
            <h3 class="product-title"><?php echo $title; ?></h3>
            <div class="price-tag">R <?php echo $price; ?></div>
            
            <div class="action-row">

                <form action="add_to_wishlist.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn-wishlist">ADD TO WISHLIST</button>
                </form>

                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn-add-cart">ADD TO CART</button>
                </form>
            </div>

            <div class="description-block">
                <h3 class="details-heading">Product Details</h3>
                <div class="details-grid">
                    <div class="row"><strong>Team:</strong> <span><?php echo $team; ?></span></div>
                    <div class="row"><strong>Description:</strong> <span><?php echo $desc; ?></span></div>
                    <div class="row"><strong>Condition:</strong> <span><?php echo $cond; ?></span></div>
                    <div class="row"><strong>Location:</strong> <span><?php echo $loc; ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <section class="seller-carousel-wrapper">
        <h2>More from DHX</h2>
        <div class="carousel-track">
            <?php while($m = $rec_stmt->fetch()): ?>
                <div class="mini-card" onclick="location.href='product.php?id=<?php echo $m['id']; ?>'">
                    <img src="<?php echo !empty($m['photo_cover']) ? htmlspecialchars($m['photo_cover']) : 'assets/images/placeholder.jpg'; ?>">
                    <p><?php echo htmlspecialchars($m['title'] ?? 'ITEM'); ?></p>
                    <strong>R <?php echo number_format($m['price'] ?? 0, 2); ?></strong>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>