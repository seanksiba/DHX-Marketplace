<?php
$body_class = 'page-collection';
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read dynamic URL tracking flag parameters. Default over to 'diski' if unassigned
$sport_type = isset($_GET['type']) ? strtolower(trim($_GET['type'])) : 'diski';

// Compute context-dependent design metrics dynamically
switch ($sport_type) {
    case 'rugby':
        $page_title = 'Rugby Jerseys — DHX';
        $sport_heading = 'Rugby';
        $hero_banner = 'assets/images/springboks_95.webp'; // 🟩 Your exact filename
        $intro_copy = 'Showcasing the world\'s most defined rugby heritage apparel fabrics across local unions, classic Springbok milestones, and historic tournament jerseys available on the exchange.';
        $product_count = 8;
        $categories_list = [
            'Springboks' => 5,
            'Provincial Unions' => 3
        ];
        break;
        
    case 'cricket':
        $page_title = 'Cricket Kits — DHX';
        $sport_heading = 'Cricket';
        $hero_banner = 'assets/images/proteas.jpg'; // 🟩 Your exact filename
        $intro_copy = 'Showcasing South African track excellence from the national women\'s and men\'s Proteas world cup campaigns, historic domestic test kits, and limited retro pieces.';
        $product_count = 8;
        $categories_list = [
            'Proteas Men' => 3,
            'Proteas Women' => 1
        ];
        break;
        
    case 'diski':
    default:
        $sport_type = 'diski';
        $page_title = 'Diski Football Jerseys — DHX';
        $sport_heading = 'Diski';
        $hero_banner = 'assets/images/sundowns_25.jpg'; // 🟩 Your exact filename
        $intro_copy = 'Showcasing South African football excellence, from the casual Sundowns, the Soweto Giants, Apex Cape Town, to the legendary Bafana Bafana. Shop the PSL and Bafana Bafana collection, available in various sizes and conditions.';
        $product_count = 8;
        $categories_list = [
            'Bafana Bafana' => 4,
            'Premier Soccer League' => 8,
            'Soweto Giants' => 0
        ];
        break;
}

include 'includes/header.php';
?>

<main class="dhx-collection-page-master">

    <!-- Dynamic Header Hero Banner Display Component (Cleaned Opacity Matrix to eliminate grey muddy tint) -->
    <section class="collection-hero-banner dhx-hero-banner" style="background-image: linear-gradient(180deg, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.4) 100%), url('<?php echo $hero_banner; ?>'); background-size: cover; background-position: center;">
        <div class="banner-overlay-content" style="text-align: center; width: 100%; max-width: 800px; margin: 0 auto;">
            <h1 style="color: #ffffff !important; font-family: 'Urbanist', sans-serif; font-size: 48px; font-weight: 700; margin-bottom: 16px; letter-spacing: 1px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($sport_heading); ?></h1>
            <p class="banner-intro-text" style="color: #ffffff !important; font-family: 'Manrope', sans-serif; font-size: 16px; font-weight: 500; line-height: 1.6; text-shadow: 0 1px 4px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($intro_copy); ?></p>
        </div>
    </section>

    <div class="collection-summary-header">
        <h2 class="feed-title-display"><?php echo htmlspecialchars($sport_heading); ?></h2>
        <span class="feed-product-counter"><?php echo $product_count; ?> Products</span>
    </div>

    <div class="collection-filters-bar">
        <div class="filters-left-group">
            
            <div class="filter-pill-wrapper" data-filter="categories">
                <button class="filter-pill-btn">
                    <span>Categories</span>
                    <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s ease;"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="filter-dropdown-card">
                    <button class="dropdown-close-btn" aria-label="Close Filter">&times;</button>
                    <div class="dropdown-options-stack">
                        <?php foreach ($categories_list as $category_name => $count_metric): ?>
                        <div class="filter-row-item filter-row-item--unselected" data-value="<?php echo strtolower(str_replace(' ', '-', $category_name)); ?>">
                            <span class="filter-row-label"><?php echo htmlspecialchars($category_name); ?></span>
                            <div class="filter-right-meta">
                                <span class="filter-row-count">(<?php echo $count_metric; ?>)</span>
                                <div class="select-circle"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="filter-pill-wrapper" data-filter="size">
                <button class="filter-pill-btn">
                    <span>Size</span>
                    <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s ease;"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="filter-dropdown-card">
                    <button class="dropdown-close-btn" aria-label="Close Filter">&times;</button>
                    <div class="dropdown-options-stack">
                        <?php 
                        $sizes_matrix = ['Kids XS' => 1, 'Kids S' => 0, 'Kids M' => 2, 'Kids L' => 1, 'Adult XS' => 0, 'Adult S' => 3, 'Adult M' => 4, 'Adult L' => 1, 'Unisex' => 0];
                        foreach ($sizes_matrix as $size_label => $size_count): 
                        ?>
                        <div class="filter-row-item filter-row-item--unselected" data-value="<?php echo strtolower(str_replace(' ', '-', $size_label)); ?>">
                            <span class="filter-row-label"><?php echo htmlspecialchars($size_label); ?></span>
                            <div class="filter-right-meta">
                                <span class="filter-row-count">(<?php echo $size_count; ?>)</span>
                                <div class="select-circle"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="filter-pill-wrapper" data-filter="condition">
                <button class="filter-pill-btn">
                    <span>Condition</span>
                    <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s ease;"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="filter-dropdown-card">
                    <button class="dropdown-close-btn" aria-label="Close Filter">&times;</button>
                    <div class="dropdown-options-stack">
                        <?php 
                        $conditions_matrix = ['Mint' => 4, 'Like New' => 3, 'Worn' => 3, 'Fair' => 2];
                        foreach ($conditions_matrix as $cond_label => $cond_count): 
                        ?>
                        <div class="filter-row-item filter-row-item--unselected" data-value="<?php echo strtolower(str_replace(' ', '-', $cond_label)); ?>">
                            <span class="filter-row-label"><?php echo htmlspecialchars($cond_label); ?></span>
                            <div class="filter-right-meta">
                                <span class="filter-row-count">(<?php echo $cond_count; ?>)</span>
                                <div class="select-circle"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>

        <div class="filters-right-group">
            <div class="sort-dropdown-wrapper">
                <button class="sort-trigger-btn" id="sortDropdownBtn">
                    <span class="sort-prefix">Sort by</span> <strong id="currentSortLabel">Latest Products</strong>
                    <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s ease;"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="sort-flyout-card" id="sortFlyout">
                    <button class="sort-option-item is-active" data-value="latest">Latest Products</button>
                    <button class="sort-option-item" data-value="popularity">Popularity</button>
                    <button class="sort-option-item" data-value="price-low">Price Low to High</button>
                    <button class="sort-option-item" data-value="price-high">Price High to Low</button>
                    <button class="sort-option-item" data-value="most-popular">Most Popular</button>
                </div>
            </div>
        </div>
    </div>

    <button class="mobile-filter-drawer-trigger" id="mobileFilterOpenBtn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
        <span>Filter / Sort</span>
    </button>

    <div class="mobile-filter-drawer-overlay" id="mobileFilterOverlay">
        <div class="mobile-filter-drawer-sheet">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e0e0e0; padding-bottom: 12px;">
                <h3 style="font-family: 'Urbanist', sans-serif; font-size: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Sort & Filter</h3>
                <button id="mobileFilterCloseBtn" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #000000;">&times;</button>
            </div>
            
            <div class="mobile-drawer-sections-container">
                
                <div style="margin-bottom: 12px;">
                    <h4 style="font-family: 'Urbanist', sans-serif; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: rgba(0,0,0,0.4); margin-bottom: 16px;">Sort By</h4>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <label style="display: flex; align-items: center; gap: 12px; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; color: #000000;">
                            <input type="radio" name="mobile_sort" value="popularity" style="accent-color: #000000; width: 18px; height: 18px;">
                            <span>Popularity</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 12px; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; color: #000000;">
                            <input type="radio" name="mobile_sort" value="latest" checked style="accent-color: #000000; width: 18px; height: 18px;">
                            <span>Latest Products</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 12px; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; color: #000000;">
                            <input type="radio" name="mobile_sort" value="price-low" style="accent-color: #000000; width: 18px; height: 18px;">
                            <span>Price Low to High</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 12px; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; color: #000000;">
                            <input type="radio" name="mobile_sort" value="price-high" style="accent-color: #000000; width: 18px; height: 18px;">
                            <span>Price High to Low</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 12px; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; color: #000000;">
                            <input type="radio" name="mobile_sort" value="most-popular" style="accent-color: #000000; width: 18px; height: 18px;">
                            <span>Most Popular</span>
                        </label>
                    </div>
                </div>
                
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 8px 0;">
                
                <div>
                    <h4 style="font-family: 'Urbanist', sans-serif; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: rgba(0,0,0,0.4); margin-bottom: 16px;">Filter By</h4>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span style="font-family: 'Urbanist', sans-serif; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Categories</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px; padding-left: 4px;">
                        <?php foreach ($categories_list as $category_name => $count_metric): ?>
                            <label style="display: flex; justify-content: space-between; font-family: 'Manrope', sans-serif; font-size: 14px; font-weight: 500; cursor: pointer; align-items: center;">
                                <span><input type="checkbox" style="accent-color: #000000; margin-right: 8px; width: 16px; height: 16px;"> <?php echo htmlspecialchars($category_name); ?></span>
                                <span style="color: rgba(0,0,0,0.4); font-size: 12px;">(<?php echo $count_metric; ?>)</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
            </div>
            
            <button id="mobileFilterApplyBtn" style="width: 100%; height: 50px; background: #000000; color: #ffffff; border: none; border-radius: 0px; font-family: 'Urbanist', sans-serif; font-weight: 700; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer; margin-top: auto;">
                View <?php echo $product_count; ?> Products
            </button>
        </div>
    </div>

    <div style="max-width: 1440px; margin: 20px auto 80px; padding: 0 52px; box-sizing: border-box; width: 100%;">
        <div class="dhx-master-grid-feed">
            
            <?php
            // GLOBAL DATABASE SCOPE SAFEGUARD
            global $pdo;
            if (!$pdo) {
                require_once __DIR__ . '/includes/db.php';
            }

            // DYNAMIC DATABASE KITS FEED
            $product_stmt = $pdo->prepare("
                SELECT l.*, u.first_name 
                FROM listings l 
                JOIN users u ON l.seller_id = u.id 
                WHERE l.sport = :sport AND l.status = 'approved' 
                ORDER BY l.id DESC
            ");
            $product_stmt->execute(['sport' => $sport_type]);
            $live_products = $product_stmt->fetchAll();

            $rendered_count = 0;

            if (!empty($live_products)):
                foreach ($live_products as $product):
                    $rendered_count++;
            ?>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="product-item-card-link">
                        <div class="product-item-card-spec">
                            <button class="card-wishlist-action-trigger" onclick="event.preventDefault(); this.classList.toggle('is-favorited');" aria-label="Add to Wishlist">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </button>
                            <div>
                                <img src="<?php echo htmlspecialchars($product['photo_cover']); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none';">
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 6px; padding: 16px 4px 0;">
                                <div style="font-size: 16px; color: #000000; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars(strtoupper($product['title'])); ?></div>
                                <div style="font-size: 14px; display: flex; align-items: center; gap: 6px;">
                                    <span>SELLER: <?php echo htmlspecialchars(strtoupper($product['first_name'] ?? 'DHX')); ?></span>
                                    <span style="color: #e5a00d; font-weight: 900;">✓</span>
                                </div>
                                <div style="font-size: 19px; color: #000000;">R <?php echo number_format($product['price'], 2, '.', ' '); ?></div>
                            </div>
                        </div>
                    </a>
            <?php 
                endforeach;
            endif;
            ?>

            <?php
            // CALCULATE AND RENDER IMAGELESS PLACEHOLDER CARDS SYMMETRICALLY
            $placeholder_count = max(0, 8 - $rendered_count);
            for ($i = 0; $i < $placeholder_count; $i++): 
            ?>
                <div class="product-item-card-spec">
                    
                    <button class="card-wishlist-action-trigger" onclick="event.stopPropagation(); this.classList.toggle('is-favorited');" aria-label="Add to Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>

                    <div style="display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(0,0,0,0.15);">
                        <span style="font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 16px; color: rgba(0,0,0,0.2); letter-spacing: 2px;">DHX ARCHIVE</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px; padding: 16px 4px 0;">
                        <div style="font-size: 16px; color: #000000;">PREMIUM VINTAGE KIT</div>
                        <div style="font-size: 14px; display: flex; align-items: center; gap: 6px;">
                            <span>SELLER: DHX VAULT</span>
                            <span style="color: #e5a00d; font-weight: 900;">✔</span>
                        </div>
                        <div style="font-size: 19px; color: #000000;">R --.--</div>
                    </div>
                </div>
            <?php 
            endfor; 
            ?>

        </div>
    </div>

</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
    
    // Desktop layout pill controls
    const filterWrappers = document.querySelectorAll(".filter-pill-wrapper");
    filterWrappers.forEach(wrapper => {
        const btn = wrapper.querySelector(".filter-pill-btn");
        if(btn) {
            btn.addEventListener("click", (e) => {
                e.stopPropagation();
                const isActive = wrapper.classList.contains("is-active");
                filterWrappers.forEach(el => el.classList.remove("is-active"));
                if (!isActive) {
                    wrapper.classList.add("is-active");
                }
            });
        }
    });

    document.querySelectorAll(".dropdown-close-btn").forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            const parentWrapper = btn.closest(".filter-pill-wrapper");
            if(parentWrapper) parentWrapper.classList.remove("is-active");
        });
    });

    document.querySelectorAll(".filter-row-item").forEach(item => {
        item.addEventListener("click", (e) => {
            e.stopPropagation();
            item.classList.toggle("filter-row-item--selected");
            item.classList.toggle("filter-row-item--unselected");
        });
    });

    // Sort trigger panel metrics
    const sortBtn = document.getElementById("sortDropdownBtn");
    const sortFlyout = document.getElementById("sortFlyout");
    const sortWrapper = sortBtn ? sortBtn.closest(".sort-dropdown-wrapper") : null;

    if (sortBtn && sortFlyout) {
        sortBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            sortWrapper.classList.toggle("is-visible");
        });
    }

    document.querySelectorAll(".sort-option-item").forEach(item => {
        item.addEventListener("click", () => {
            document.querySelectorAll(".sort-option-item").forEach(el => el.classList.remove("is-active"));
            item.classList.add("is-active");
            const currentLabel = document.getElementById("currentSortLabel");
            if(currentLabel) currentLabel.innerText = item.innerText;
            if(sortWrapper) sortWrapper.classList.remove("is-visible");
        });
    });

    // Consolidated Mobile Filter Sheet controls
    const openDrawerBtn = document.getElementById("mobileFilterOpenBtn");
    const closeDrawerBtn = document.getElementById("mobileFilterCloseBtn");
    const applyDrawerBtn = document.getElementById("mobileFilterApplyBtn");
    const drawerOverlay = document.getElementById("mobileFilterOverlay");

    if (openDrawerBtn && drawerOverlay) {
        openDrawerBtn.addEventListener("click", () => drawerOverlay.classList.add("is-open"));
    }
    if (closeDrawerBtn && drawerOverlay) {
        closeDrawerBtn.addEventListener("click", () => drawerOverlay.classList.remove("is-open"));
    }
    if (applyDrawerBtn && drawerOverlay) {
        applyDrawerBtn.addEventListener("click", () => drawerOverlay.classList.remove("is-open"));
    }

    // Scroll-to-Top trigger rule bindings
    const scrollTopBtn = document.getElementById("scrollTopBtn");
    window.addEventListener("scroll", () => {
        if (window.scrollY > 400) {
            scrollTopBtn.classList.add("is-visible");
        } else {
            scrollTopBtn.classList.remove("is-visible");
        }
    });

    document.addEventListener("click", () => {
        filterWrappers.forEach(el => el.classList.remove("is-active"));
        if (sortWrapper) sortWrapper.classList.remove("is-visible");
    });
});
</script>

<a href="#" id="scrollTopBtn" class="scroll-top-action-anchor" title="Back to Top">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
</a>

<?php 
include_once __DIR__ . '/includes/footer.php'; 
?>