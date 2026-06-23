<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * 🛠️ DEEP PATH AUTODETECT RESOLVER ENGINE
 */
$basePath = dirname(__DIR__);
if (!file_exists($basePath . '/init.php')) {
    $basePath = $_SERVER['DOCUMENT_ROOT'] . '/dhx-marketplace';
}
if (!defined('DHX_STATIC_ROOT')) {
    define('DHX_STATIC_ROOT', $basePath);
}

if (file_exists(DHX_STATIC_ROOT . '/init.php')) {
    include_once DHX_STATIC_ROOT . '/init.php';
}
if (file_exists(__DIR__ . '/session.php')) {
    include_once __DIR__ . '/session.php';
}

if (!function_exists('asset')) {
    function asset($path) {
        return '/dhx-marketplace/assets/' . ltrim($path, '/');
    }
}

$page_title = $page_title ?? 'DHX | Diski Heritage Exchange';
$body_class = $body_class ?? '';
$hide_navbar = $hide_navbar ?? false;

$profile_destination = (function_exists('is_user_logged_in') && is_user_logged_in()) ? 'account.php' : 'auth.php';
$current_type = $_GET['type'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Urbanist:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/pages-pixel.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/product.css?v=<?php echo time(); ?>">
</head>
<body class="<?php echo htmlspecialchars($body_class); ?>">

    <?php if (!$hide_navbar) : ?>
    <header class="main-navbar">
        <div class="nav-container">

            <div class="nav-left">
                <div class="nav-logo">
                    <a href="index.php" style="text-decoration: none;">
                        <span class="logo-d">D</span><span class="logo-h">H</span><span class="logo-x">X</span>
                    </a>
                </div>

                <nav class="desktop-nav">
                    <a href="sport.php?type=diski" class="nav-item <?php echo $current_type === 'diski' ? 'active' : ''; ?>">Diski</a>
                    <a href="sport.php?type=rugby" class="nav-item <?php echo $current_type === 'rugby' ? 'active' : ''; ?>">Rugby</a>
                    <a href="sport.php?type=cricket" class="nav-item <?php echo $current_type === 'cricket' ? 'active' : ''; ?>">Cricket</a>
                    <a href="about.php" class="nav-item <?php echo $body_class === 'page-about' ? 'active' : ''; ?>">About DHX</a>
                </nav>

                <div class="desktop-search">
                    <form action="search.php" method="GET">
                        <button type="submit" class="search-submit-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"></circle><line x1="16.5" y1="16.5" x2="21" y2="21"></line>
                            </svg>
                        </button>
                        <input type="text" name="query" placeholder="Search" required>
                    </form>
                </div>
            </div>

            <div class="nav-right">
                <!-- 🎛️ COHESIVE MOBILE-ACTIVE UTILITIES ROW ARCHITECTURE -->
                <div class="nav-utilities mobile-active-row">
                    
                    <!-- ❤️ Wishlist Action Link -->
                    <a href="wishlist.php" class="util-link" aria-label="Favorites">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </a>

                    <!-- 🔔 Desktop Scoped Notification Bell System Anchor -->
                    <a href="notifications.php" class="util-link hide-mobile" aria-label="Notifications">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                    </a>

                    <!-- 👤 Desktop Scoped Account Link Anchor -->
                    <a href="<?php echo $profile_destination; ?>" class="util-link hide-mobile" aria-label="Profile">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M5 21c0-4 3.5-6 7-6s7 2 7 6"/></svg>
                    </a>

                    <!-- 🛒 Shopping Bag Cart Link Link -->
                    <a href="cart.php" class="util-link" aria-label="Cart">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6h15l-1.5 9H8L6 6z"></path><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg>
                    </a>

                    <!-- 🔍 PREMIUM CONSOLIDATED MOBILE OVERLAY DRAWER INTERACTIVE ACTION PILL LINK -->
                    <button class="mobile-menu-trigger" id="openMenuBtn" aria-label="Open Navigation Search Overlay" style="background: none; border: none; padding: 0; cursor: pointer; display: flex; align-items: center; color: #000000;">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="15" y2="6"></line>
                            <line x1="3" y1="12" x2="11" y2="12"></line>
                            <line x1="3" y1="18" x2="15" y2="18"></line>
                            <circle cx="16" cy="12" r="3"></circle>
                            <line x1="18.5" y1="14.5" x2="21" y2="17"></line>
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </header>

    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="drawer-header">
            <div class="drawer-logo-brand">DHX</div>
            <button class="drawer-close-btn" id="closeMenuBtn" aria-label="Close Menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="drawer-search-wrapper">
            <input type="text" placeholder="Search" class="drawer-search-input">
            <svg class="drawer-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="16.5" y1="16.5" x2="21" y2="21"></line></svg>
        </div>

        <nav class="drawer-links-container">
            <a href="sport.php?type=diski" class="drawer-link-item">Diski (Football)</a>
            <a href="sport.php?type=rugby" class="drawer-link-item">Rugby</a>
            <a href="sport.php?type=cricket" class="drawer-link-item">Cricket</a>
            <a href="about.php" class="drawer-link-item">About DHX</a>
        </nav>

        <div class="drawer-bottom-utilities">
            <a href="<?php echo $profile_destination; ?>" class="utility-tab-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M5 21c0-4 3.5-6 7-6s7 2 7 6"/></svg>
                <span>My Account</span>
            </a>
            <a href="orders.php" class="utility-tab-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/></svg>
                <span>My Orders</span>
            </a>
            <a href="notifications.php" class="utility-tab-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg>
                <span>Notifications</span>
            </a>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const openBtn = document.getElementById("openMenuBtn");
        const closeBtn = document.getElementById("closeMenuBtn");
        const drawer = document.getElementById("mobileDrawer");

        if(openBtn && drawer) {
            openBtn.addEventListener("click", () => {
                drawer.classList.add("is-visible");
                drawer.setAttribute("aria-hidden", "false");
            });
        }
        if(closeBtn && drawer) {
            closeBtn.addEventListener("click", () => {
                drawer.classList.remove("is-visible");
                drawer.setAttribute("aria-hidden", "true");
            });
        }
    });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<?php endif; ?>