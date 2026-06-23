<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $month = trim($_POST['dob_month'] ?? '');
    $day = trim($_POST['dob_day'] ?? '');
    $year = trim($_POST['dob_year'] ?? '');

    if ($month === '' || $day === '' || $year === '') {
        $errors['dob'] = 'Please complete your date of birth.';
    } elseif (!checkdate((int) $month, (int) $day, (int) $year)) {
        $errors['dob'] = 'Please enter a valid date of birth.';
    } elseif ((int) $year < 1900 || (int) $year > (int) date('Y') - 13) {
        $errors['year'] = 'Please enter a valid year';
    } else {
        $_SESSION['dhx_seller_dob'] = sprintf('%04d-%02d-%02d', (int) $year, (int) $month, (int) $day);
        header('Location: ' . asset('sell-setup-address.php'));
        exit;
    }
}

$body_class = 'page-sell page-setup';
$page_title = 'Start selling on DHX | Diski Heritage Exchange';
include 'includes/header.php';
require_once __DIR__ . '/includes/form-field.php';

$m = $_POST['dob_month'] ?? '';
$d = $_POST['dob_day'] ?? '';
$y = $_POST['dob_year'] ?? '';
?>

<main class="setup-page-wrapper">
    <div class="setup-container">
        <header class="setup-page-header">
            <h1>Start selling on DHX</h1>
            <h2>What&rsquo;s your billing address?</h2>
            <p class="setup-intro">We need this for you to sell on DHX.<br>Don&rsquo;t worry, we won&rsquo;t show this on your profile.</p>
        </header>

        <form method="POST" action="sell-setup-dob.php" class="setup-form dhx-validated-form" novalidate>
            <fieldset class="dob-fieldset">
                <legend class="dhx-field-label">Date of Birth <span class="field-required" aria-hidden="true">*</span></legend>
                <div class="dob-row">
                    
                    <div class="dhx-field dob-field" data-field="dob_month">
                        <div class="dhx-field-control">
                            <input type="text" id="dob_month" name="dob_month" class="dhx-control dhx-input" inputmode="numeric" maxlength="2" placeholder="MM" value="<?php echo htmlspecialchars($m); ?>" required aria-label="Month">
                        </div>
                    </div>

                    <div class="dhx-field dob-field" data-field="dob_day">
                        <div class="dhx-field-control">
                            <input type="text" id="dob_day" name="dob_day" class="dhx-control dhx-input" inputmode="numeric" maxlength="2" placeholder="DD" value="<?php echo htmlspecialchars($d); ?>" required aria-label="Day">
                        </div>
                    </div>

                    <div class="dhx-field dob-field <?php echo isset($errors['year']) ? 'is-invalid' : ''; ?>" data-field="dob_year">
                        <div class="dhx-field-control">
                            <input type="text" id="dob_year" name="dob_year" class="dhx-control dhx-input" inputmode="numeric" maxlength="4" placeholder="YYYY" value="<?php echo htmlspecialchars($y); ?>" required aria-label="Year">
                            
                            <span class="field-status field-status-check" aria-hidden="true" hidden>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="#e5a00d" stroke-width="2"/><path d="M8 12.5l2.5 2.5L16 9" stroke="#e5a00d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </div>
                        <?php if (isset($errors['year'])) : ?>
                            <p class="field-error" role="alert"><?php echo htmlspecialchars($errors['year']); ?></p>
                        <?php endif; ?>
                    </div>

                </div>
                <?php if (isset($errors['dob'])) : ?>
                    <p class="field-error dob-global-error" role="alert"><?php echo htmlspecialchars($errors['dob']); ?></p>
                <?php endif; ?>
            </fieldset>

            <button type="submit" class="btn-setup-next">NEXT</button>
        </form>
    </div>
</main>

<?php
$extra_scripts = ['assets/js/forms.js'];
include 'includes/footer.php';
?>