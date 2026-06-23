<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/init.php';

if (!is_user_logged_in()) { header('Location: auth.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$addresses = $stmt->fetchAll();

ob_start();
?>

<div class="address-content-wrapper" style="width: 100%; margin: 0 auto;">
    <h1 style="margin-bottom: 60px;">Address Book</h1>

    <div style="margin: 20px 0; width: 100%;">
        <button type="button" class="btn btn-dark btn-block" data-toggle="modal" data-target="#addressModal">
            ADD NEW ADDRESS
        </button>
    </div>

    <div class="address-grid" style="display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 30px; text-align: left;">
        <?php foreach ($addresses as $addr): ?>
            <div class="address-card" style="border: 1px solid #e0e0e0; padding: 20px;">
                <div style="display:flex; justify-content:space-between; margin-bottom: 10px;">
                    <strong><?php echo htmlspecialchars($addr['address_type'] ?? 'Address'); ?></strong>
                    <?php if($addr['is_primary']): ?><span class="badge badge-light">Primary</span><?php endif; ?>
                </div>
                <p style="margin-bottom: 10px;">
                    <?php echo htmlspecialchars(($addr['first_name'] ?? '') . ' ' . ($addr['last_name'] ?? '')); ?><br>
                    <?php echo htmlspecialchars($addr['street_address'] ?? ''); ?><br>
                    <?php echo htmlspecialchars($addr['apartment'] ?? ''); ?><br>
                    <?php 
                        $suburb = $addr['suburb'] ?? '';
                        $city = $addr['city'] ?? '';
                        // Only show suburb + comma if suburb is not empty
                        echo htmlspecialchars($suburb . ($suburb ? ', ' : '') . $city); 
                    ?><br>
                    <?php echo htmlspecialchars(($addr['province'] ?? '') . ' ' . ($addr['postal_code'] ?? '')); ?><br>
                    South Africa<br>
                    <?php echo htmlspecialchars($addr['mobile'] ?? ''); ?>
                </p>
                <div>
                    <?php if(!$addr['is_primary']): ?>
                        <a href="process_address.php?action=make_primary&id=<?php echo $addr['id']; ?>">Make Primary</a> |
                    <?php endif; ?>
                    <a href="#" data-toggle="modal" data-target="#editModal<?php echo $addr['id']; ?>">Edit</a> | 
                    <a href="process_address.php?action=delete&id=<?php echo $addr['id']; ?>" onclick="return confirm('Are you sure you want to delete this address?');">Remove</a>
                </div>
            </div>

            <div class="modal fade" id="editModal<?php echo $addr['id']; ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content" style="padding: 20px;">
                        <form action="process_address.php?action=update&id=<?php echo $addr['id']; ?>" method="POST">
                            <h5 class="mb-3">Edit Address</h5>
                            <input type="text" name="first_name" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['first_name'] ?? ''); ?>" required>
                            <input type="text" name="last_name" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['last_name'] ?? ''); ?>" required>
                            <input type="text" name="street_address" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['street_address'] ?? ''); ?>" required>
                            <input type="text" name="apartment" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['apartment'] ?? ''); ?>">
                            <input type="text" name="suburb" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['suburb'] ?? ''); ?>" required>
                            <input type="text" name="city" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['city'] ?? ''); ?>" required>
                            <input type="text" name="province" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['province'] ?? ''); ?>" required>
                            <input type="text" name="postal_code" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['postal_code'] ?? ''); ?>" required>
                            <input type="text" name="mobile" class="form-control mb-2" value="<?php echo htmlspecialchars($addr['mobile'] ?? ''); ?>" required>

                            <select name="address_type" class="form-control mb-2">
                                <option value="Home" <?php if(($addr['address_type'] ?? '') == 'Home') echo 'selected'; ?>>Home</option>
                                <option value="Work" <?php if(($addr['address_type'] ?? '') == 'Work') echo 'selected'; ?>>Work</option>
                                <option value="Office" <?php if(($addr['address_type'] ?? '') == 'Office') echo 'selected'; ?>>Office</option>
                                <option value="Other" <?php if(($addr['address_type'] ?? '') == 'Other') echo 'selected'; ?>>Other</option>
                            </select>
                            <button type="submit" class="btn btn-dark btn-block mt-3">UPDATE</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>


    <div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width: 600px;">
            <div class="modal-content" style="padding: 20px;">
                <form action="process_address.php" method="POST">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Add New Address</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6"><input type="text" name="first_name" class="form-control mb-3" placeholder="First Name *" required></div>
                            <div class="col-md-6"><input type="text" name="last_name" class="form-control mb-3" placeholder="Last Name *" required></div>
                        </div>
                        <input type="text" name="street_address" class="form-control mb-3" placeholder="Street Address *" required>
                        <input type="text" name="apartment" class="form-control mb-3" placeholder="Apartment, suite, etc.">
                        <input type="text" name="suburb" class="form-control mb-3" placeholder="Suburb *" required>
                        <div class="row">
                            <div class="col-md-6"><input type="text" name="city" class="form-control mb-3" placeholder="City *" required></div>
                            <div class="col-md-6"><input type="text" name="postal_code" class="form-control mb-3" placeholder="Postal Code *" required></div>
                        </div>
                        <select name="province" class="form-control mb-3">
                            <option value="Gauteng">Gauteng</option>
                            <option value="North West">North West</option>
                            <option value="Free State">Free State</option>
                            <option value="Western Cape">Western Cape</option>
                            <option value="KwaZulu-Natal">KwaZulu-Natal</option>
                            <option value="Limpopo">Limpopo</option>
                            <option value="Mpumalanga">Mpumalanga</option>
                            <option value="Eastern Cape">Eastern Cape</option>
                            <option value="Northern Cape">Northern Cape</option>
                        </select>
                    </div>
                    <input type="text" name="mobile" class="form-control mb-3" placeholder="Mobile *">

                    <select name="address_type" class="form-control mb-3">
                        <option value="Home">Home</option>
                        <option value="Work">Work</option>
                        <option value="Office">Office</option>
                        <option value="Other">Other</option>
                    </select>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-dark btn-block">SAVE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $account_content = ob_get_clean(); include 'account_template.php'; ?>