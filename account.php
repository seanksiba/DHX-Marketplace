<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/init.php';

if (!is_user_logged_in()) {
    header('Location: auth.php');
    exit;
}

$firstName = seller_first_name();

ob_start(); 
?>

<header class="account-welcome">
    <h1>Welcome, <?php echo htmlspecialchars($firstName ?? ''); ?></h1>
</header>

<section class="account-tiles-section">
    <div class="account-tiles-grid">
        <a href="orders.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 3v18"/><path d="M3 12h18"/></svg>
            <span>Order History</span>
        </a>
        <a href="wishlist.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <span>My Wishlist</span>
        </a>
        <a href="profile.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>My Profile</span>
        </a>
        <a href="addresses.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0"/><circle cx="12" cy="10" r="3"/></svg>
            <span>My Address Book</span>
        </a>
        <a href="contact_us.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>Contact Us</span>
        </a>
        <a href="sell.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Sell on DHX</span>
        </a>
        <a href="listings.php" class="account-tile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"></path>
                <path d="M9 12h6m-6 4h6"></path>
            </svg>
            <span>My Listings</span>
        </a>
    </div>
</section>

<?php
$account_content = ob_get_clean(); 
include 'account_template.php'; 
?>