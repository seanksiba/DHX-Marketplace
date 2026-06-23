<?php
$body_class = 'page-sell page-setup';
$page_title = 'Set up successful | Diski Heritage Exchange';
include 'includes/header.php';

if (!seller_setup_complete()) {
    header('Location: ' . asset('sell-setup-dob.php'));
    exit;
}

$first = seller_first_name();
?>

<main class="setup-page-wrapper setup-success-page">
    <div class="setup-container setup-container-success">
        <div class="setup-success-icon" aria-hidden="true">
            <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="46" stroke="#e5a00d" stroke-width="3" fill="none"/>
                <path d="M30 50.5L44 64.5L72 36.5" stroke="#e5a00d" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
        </div>
        <p class="setup-success-title">Set up successful</p>
        <a href="<?php echo asset('sell.php'); ?>" class="btn-setup-start">Start selling, <?php echo htmlspecialchars($first); ?>!</a>
        <p class="setup-success-alt"><a href="<?php echo asset('account.php'); ?>">Go to My Account</a></p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
