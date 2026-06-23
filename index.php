<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * 🏠 HARMONIZED MASTER HOMEPAGE — DISKI HERITAGE EXCHANGE (DHX)
 * Node ID: 58-61 | Expected Graduation Sprint 2026
 */
$body_class = 'page-home';
$page_title = 'Diski Heritage Exchange | Retro SA Sportswear';

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

include __DIR__ . '/includes/header.php';
?>

<main class="dhx-homepage-master">

    <!-- 🎬 SECTION 1: MAIN HERO DISPLAY BANNER -->
    <section class="hero-header-banner" style="background-image: url('/assets/images/hero-bafana.jpg');">
        <div class="hero-scrim"></div>
        <div class="hero-overlay-text-box">
            <h1>DISKI HERITAGE EXCHANGE</h1>
            <p class="hero-tagline">One stop jersey 'shop' for everything retro and South African,<br>NO DNA JUST RSA.</p>
            <a href="sell.php" class="btn-primary-action">Sell on DHX</a>
        </div>
    </section>

    <!-- 🏆 SECTION 2: MOST POPULAR CARDS GRID -->
    <section class="section-wrapper">
        <h2 class="section-title">Most Popular</h2>
        <div class="popular-cards-grid">
            
            <!-- Card 1: Soweto Giants -->
            <a href="sport.php?type=diski&league=soweto-giants" class="popular-category-card">
                <img src="/assets/images/chiefs_pirates.png" alt="Soweto Giants" class="popular-category-img">
                <div class="popular-shop-btn">SHOP SOWETO GIANTS</div>
            </a>

            <!-- Card 2: Cricket SA -->
            <a href="sport.php?type=cricket" class="popular-category-card">
                <img src="/assets/images/micpt.png" alt="Cricket SA" class="popular-category-img">
                <div class="popular-shop-btn">SHOP CRICKET</div>
            </a>

            <!-- Card 3: Rugby SA -->
            <a href="sport.php?type=rugby" class="popular-category-card">
                <img src="/assets/images/lions.png" alt="Rugby SA" class="popular-category-img">
                <div class="popular-shop-btn" style="bottom: 40px;">SHOP RUGBY</div>
            </a>

        </div>
    </section>

    <!-- 🟡 SECTION 3: DISKI DISPLAY BANNER -->
    <section class="curtain-display-banner" style="background-image: url('/assets/images/bafana_banner.png');">
        <div class="curtain-scrim"></div>
        <div class="curtain-copy diski-offset"> 
            <h2>DISKI</h2>
            <p>
                <span class="desktop-only-text">The pride, glory and epitome of South African football, represented by 'abafana' raised and nurtured by Kasi Flava, with a style of football characterised as Diski.</span>
                <span class="mobile-only-text">Shop the Diski collection now!</span>
            </p>
        </div>
    </section>

    <!-- ⚽ SECTION 4: LIVE DISKI LISTINGS ROW -->
    <section class="section-wrapper">
        <div class="section-header-row">
            <h2 class="section-title">Diski Listings</h2>
            <a href="sport.php?type=diski" class="section-view-all">VIEW ALL</a>
        </div>
        <div class="homepage-product-grid">
            <?php
            // UPDATED QUERY WITH JOIN
            $stmt = $pdo->prepare("
                SELECT l.*, u.first_name 
                FROM listings l 
                LEFT JOIN users u ON l.seller_id = u.id 
                WHERE l.sport = 'diski' AND l.status = 'approved' 
                ORDER BY l.id DESC LIMIT 3
            ");
            $stmt->execute();
            $diski_items = $stmt->fetchAll();

            if (!empty($diski_items)):
                foreach ($diski_items as $item): ?>
                    <a href="product.php?id=<?php echo $item['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div class="product-card">
                            <div class="product-card-image">
                                <img src="<?php echo htmlspecialchars($item['photo_cover']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            </div>
                            <div class="product-card-title"><?php echo htmlspecialchars(strtoupper($item['title'])); ?></div>
                            <div class="product-card-seller">
                                SELLER: <?php echo htmlspecialchars(strtoupper($item['first_name'])); ?>
                            </div>
                            <div class="product-card-price">R <?php echo number_format($item['price'], 2, '.', ' '); ?></div>
                        </div>
                    </a>
                <?php endforeach;
            else: 
                // Core Zero-State fallback loops
                for ($i = 1; $i <= 3; $i++): ?>
                    <div class="product-card">
                        <div class="product-card-image" style="display:flex; align-items:center; justify-content:center; border:1px dashed rgba(0,0,0,0.1);">
                            <span style="font-family:var(--font-body); font-weight:700; color:rgba(0,0,0,0.2); letter-spacing:1px;">KIT TBL</span>
                        </div>
                        <div class="product-card-title" style="color:rgba(0,0,0,0.4);">NO ACTIVE KITS LISTED</div>
                        <div class="product-card-seller">DISKI HUB</div>
                        <div class="product-card-price">R 0.00</div>
                    </div>
                <?php endfor;
            endif; ?>
        </div>
    </section>

    <!-- 🏉 SECTION 5: RUGBY DISPLAY BANNER -->
    <section class="curtain-display-banner" style="background-image: url('/assets/images/rugby_banner.jpg');">
        <div class="curtain-scrim"></div>
        <div class="curtain-copy rugby-offset"> 
            <h2>RUGBY</h2>
            <p>
                <span class="desktop-only-text">Showcasing the country’s most desired and most aggressively supported sporting code, rugby. Shop the rugby collections, from the Springboks to the Super Rugby franchises.</span>
                <span class="mobile-only-text">Shop the Rugby collection now!</span>
            </p>
        </div>
    </section>

    <!-- 🏉 SECTION 6: LIVE RUGBY LISTINGS ROW -->
    <section class="section-wrapper" style="padding-bottom: 80px;">
        <div class="section-header-row">
            <h2 class="section-title">Rugby Listings</h2>
            <a href="sport.php?type=rugby" class="section-view-all">VIEW ALL</a>
        </div>
        <div class="homepage-product-grid">
            <?php
            // UPDATED QUERY WITH JOIN
            $stmt = $pdo->prepare("
                SELECT l.*, u.first_name 
                FROM listings l 
                LEFT JOIN users u ON l.seller_id = u.id 
                WHERE l.sport = 'rugby' AND l.status = 'approved' 
                ORDER BY l.id DESC LIMIT 3
            ");
            $stmt->execute();
            $rugby_items = $stmt->fetchAll();

            if (!empty($rugby_items)):
                foreach ($rugby_items as $item): ?>
                    <!-- Wrap the card in an anchor tag instead of using onclick -->
                    <a href="product.php?id=<?php echo $item['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div class="product-card">
                            <div class="product-card-image">
                                <img src="<?php echo htmlspecialchars($item['photo_cover']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            </div>
                            <div class="product-card-title"><?php echo htmlspecialchars(strtoupper($item['title'])); ?></div>
                            <div class="product-card-seller">
                                SELLER: <?php echo htmlspecialchars(strtoupper($item['first_name'])); ?>
                            </div>
                            <div class="product-card-price">R <?php echo number_format($item['price'], 2, '.', ' '); ?></div>
                        </div>
                    </a>
                <?php endforeach;
            else: 
                for ($i = 1; $i <= 3; $i++): ?>
                    <div class="product-card">
                        <div class="product-card-image" style="display:flex; align-items:center; justify-content:center; border:1px dashed rgba(0,0,0,0.1);">
                            <span style="font-family:var(--font-body); font-weight:700; color:rgba(0,0,0,0.2); letter-spacing:1px;">KIT TBL</span>
                        </div>
                        <div class="product-card-title" style="color:rgba(0,0,0,0.4);">NO ACTIVE KITS LISTED</div>
                        <div class="product-card-seller">RUGBY HUB</div>
                        <div class="product-card-price">R 0.00</div>
                    </div>
                <?php endfor;
            endif; ?>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>