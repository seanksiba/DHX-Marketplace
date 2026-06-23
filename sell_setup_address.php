<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';

// Route protection logic
if (empty($_SESSION['dhx_seller_dob'])) {
    header('Location: ' . asset('sell-setup-dob.php'));
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');

    if ($first === '') $errors['first_name'] = 'First name is required.';
    if ($last === '')  $errors['last_name'] = 'Last name is required.';
    if ($city === '')  $errors['city'] = 'City is required.';
    if ($province === '') $errors['province'] = 'Province is required.';

    if (!$errors) {
        $_SESSION['dhx_seller_first_name'] = $first;
        $_SESSION['dhx_seller_last_name'] = $last;
        $_SESSION['dhx_seller_city'] = $city;
        $_SESSION['dhx_seller_province'] = $province;
        
        mark_seller_setup_complete();
        
        header('Location: ' . asset('account.php?setup_success=1'));
        exit;
    }
}

$body_class = 'page-sell page-setup';
$page_title = 'Billing Address | Diski Heritage Exchange';
include 'includes/header.php';
require_once __DIR__ . '/includes/form-field.php';
?>

<main class="setup-page-wrapper">
    <div class="setup-container setup-container-address">
        <header class="setup-page-header">
            <h1>Start selling on DHX</h1>
            <h2>What&rsquo;s your billing address?</h2>
            <p class="setup-intro">We need this for you to sell on DHX.<br>Don&rsquo;t worry, we won&rsquo;t show this on your profile.</p>
        </header>

        <form method="POST" action="sell-setup-address.php" class="setup-form dhx-validated-form" novalidate>
            <div class="setup-name-row">
                <?php dhx_form_field([
                    'id' => 'first_name',
                    'label' => 'First Name',
                    'name' => 'first_name',
                    'value' => $_POST['first_name'] ?? '',
                    'placeholder' => 'John',
                    'required' => true,
                ]); ?>
                
                <?php dhx_form_field([
                    'id' => 'last_name',
                    'label' => 'Last Name',
                    'name' => 'last_name',
                    'value' => $_POST['last_name'] ?? '',
                    'placeholder' => 'Doe',
                    'required' => true,
                ]); ?>
            </div>

            <?php dhx_form_field([
                'id' => 'city',
                'label' => 'City',
                'name' => 'city',
                'value' => $_POST['city'] ?? '',
                'placeholder' => 'Johannesburg',
                'required' => true,
            ]); ?>

            <?php dhx_form_field([
                'id' => 'province',
                'label' => 'Province',
                'name' => 'province',
                'value' => $_POST['province'] ?? '',
                'placeholder' => 'Gauteng',
                'required' => true,
            ]); ?>

            <button type="submit" class="btn-setup-next">NEXT</button>
        </form>
    </div>
</main>

<?php
$extra_scripts = ['assets/js/forms.js'];
include 'includes/footer.php';
?>