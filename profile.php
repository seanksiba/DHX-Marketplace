<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/init.php';

if (!is_user_logged_in()) {
    header('Location: auth.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

ob_start();
?>

<h1>My Profile</h1>
<div class="profile-section" style="max-width: 500px; border: 1px solid #e0e0e0; padding: 30px; border-radius: 4px;">
    <h3 style="margin-bottom: 20px;">My Details</h3>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
    <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['first_name'] ?? 'Not set'); ?></p>
    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['last_name'] ?? 'Not set'); ?></p>
    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['mobile'] ?? 'Not set'); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender'] ?? 'Not set'); ?></p>
    
    <button type="button" class="btn btn-dark" data-toggle="modal" data-target="#editModal">Edit</button>
</div>

<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="process_profile.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">My details</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="first_name" class="form-control mb-3" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" placeholder="First Name *" required>
                    <input type="text" name="last_name" class="form-control mb-3" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" placeholder="Last Name *" required>
                    <input type="text" name="mobile" class="form-control mb-3" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" placeholder="Mobile *">
                    <select name="gender" class="form-control mb-3">
                        <option value="Male" <?php if(($user['gender']??'') == 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if(($user['gender']??'') == 'Female') echo 'selected'; ?>>Female</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-dark">SAVE</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">CANCEL</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$account_content = ob_get_clean();
include 'account_template.php';
?>