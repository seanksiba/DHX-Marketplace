<?php include 'includes/header.php'; ?>

<style>
    /* Desktop Layout */
    .account-layout { display: flex; gap: 40px; padding: 40px; }
    .account-sidebar { width: 250px; flex-shrink: 0; }
    .account-main { flex-grow: 1; min-width: 0; }

    /* MOBILE: Force Full Stack */
    @media (max-width: 768px) {
        .account-layout { display: block !important; padding: 10px !important; }
        .account-main { width: 100% !important; padding: 0 !important; }
        
        /* Force cards to be full width */
        .card { border: none !important; padding: 10px !important; margin: 0 !important; width: 100% !important; }
        
        /* Text flow fix */
        h1, h2, h3, p, a, label, select { word-wrap: break-word !important; }
    }

    /* Desktop Visibility: Hide mobile elements */
    @media (min-width: 769px) {
        .mobile-nav-container { display: none !important; }
        .mobile-breadcrumb { display: none !important; }
    }

    /* Mobile Visibility: Hide desktop sidebar */
    @media (max-width: 768px) {
        .d-none.d-md-block { display: none !important; }
    }

    /* CTA Button Consistency */
    .cta-button {
        display: inline-block;
        background-color: #d4a017; /* Matches your gold button */
        color: #fff;
        padding: 12px 30px;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .cta-button:hover { background-color: #b38612; color: #fff; }

    .cancel-button {
        display: inline-block;
        background-color: #000;
        color: #fff;
        padding: 12px 30px;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        cursor: pointer;
    }
</style>

<main class="account-page" style="padding: 0 10px;">
    
    <div class="mobile-breadcrumb d-md-none" style="padding: 10px; background: #eee; font-size: 14px; color: #555; margin-bottom: 20px;">
        My Account / <?php echo ucwords(str_replace('_', ' ', basename($_SERVER['PHP_SELF'], '.php'))); ?>
    </div>

    <div class="mobile-nav-container d-block d-md-none" style="width: 100%; margin-bottom: 20px; padding: 0 10px;">
        <label style="font-weight: 700; display: block; margin-bottom: 5px;">My Account</label>
        <select class="form-control" onchange="location = this.value;" style="border-radius: 0; border: 1px solid #ccc;">
            <option value="account.php" <?php if(basename($_SERVER['PHP_SELF']) == 'account.php') echo 'selected'; ?>>Dashboard</option>
            <option value="orders.php" <?php if(basename($_SERVER['PHP_SELF']) == 'orders.php') echo 'selected'; ?>>Order History</option>
            <option value="wishlist.php" <?php if(basename($_SERVER['PHP_SELF']) == 'wishlist.php') echo 'selected'; ?>>My Wishlist</option>
            <option value="profile.php" <?php if(basename($_SERVER['PHP_SELF']) == 'profile.php') echo 'selected'; ?>>My Profile</option>
            <option value="addresses.php" <?php if(basename($_SERVER['PHP_SELF']) == 'addresses.php') echo 'selected'; ?>>My Address Book</option>
            <option value="contact_us.php" <?php if(basename($_SERVER['PHP_SELF']) == 'contact_us.php') echo 'selected'; ?>>Contact Us</option>
            <option value="sell.php" <?php if(basename($_SERVER['PHP_SELF']) == 'sell.php') echo 'selected'; ?>>Sell on DHX</option>
            <option value="listings.php" <?php if(basename($_SERVER['PHP_SELF']) == 'listings.php') echo 'selected'; ?>>My Listings</option>
        </select>
    </div>

    <div class="account-layout" style="display: flex; gap: 40px;">
        
        <aside class="account-sidebar d-none d-md-block" style="width: 250px; flex-shrink: 0;">
            <nav class="account-nav">
                <a href="account.php" style="display: block; padding: 10px 0; color: #000; font-weight: 600;">Dashboard</a>
                <a href="orders.php" style="display: block; padding: 10px 0; color: #000;">Order History</a>
                <a href="wishlist.php" style="display: block; padding: 10px 0; color: #000;">My Wishlist</a>
                <a href="profile.php" style="display: block; padding: 10px 0; color: #000;">My Profile</a>
                <a href="addresses.php" style="display: block; padding: 10px 0; color: #000;">My Address Book</a>
                <a href="contact_us.php" style="display: block; padding: 10px 0; color: #000;">Contact Us</a>
                <a href="sell.php" style="display: block; padding: 10px 0; color: #000;">Sell on DHX</a>
                <a href="listings.php" style="display: block; padding: 10px 0; color: #000;">My Listings</a>
                <a href="process_logout.php" class="btn btn-outline-dark" style="margin-top: 20px; width: 100%;">SIGN OUT</a>
            </nav>
        </aside>

        <section class="account-main" style="flex-grow: 1; min-width: 0;">
            <?php echo $account_content; ?>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>