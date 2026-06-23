<?php
require_once __DIR__ . '/includes/init.php';

// Fetch all inquiries from the new table
$stmt = $pdo->query("SELECT * FROM contact_inquiries ORDER BY created_at DESC");
$inquiries = $stmt->fetchAll();
?>

<style>
    body { font-family: 'Manrope', sans-serif; background: #f9f9f9; padding: 40px; }
    .admin-container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { font-family: 'Urbanist', sans-serif; text-transform: uppercase; margin-bottom: 25px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th { text-align: left; background: #333; color: #fff; padding: 12px; }
    td { padding: 12px; border-bottom: 1px solid #eee; }
    .btn-delete { color: red; font-weight: 700; text-decoration: none; }
</style>

<div class="admin-container">
    <h2>Customer Inquiries</h2>
    <table>
        <thead>
            <tr><th>Date</th><th>Name</th><th>Email</th><th>Message</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($inquiries as $i): ?>
            <tr>
                <td><?php echo date('d M, H:i', strtotime($i['created_at'])); ?></td>
                <td><?php echo htmlspecialchars($i['name'] . ' ' . $i['surname']); ?></td>
                <td><?php echo htmlspecialchars($i['email']); ?></td>
                <td>
                    <button type="button" class="btn btn-sm" data-toggle="modal" data-target="#msgModal<?php echo $i['id']; ?>">
                        <?php echo htmlspecialchars(substr($i['message'], 0, 30)) . '...'; ?>
                    </button>
                </td>
                <td>
                    <a href="admin_action.php?id=<?php echo $i['id']; ?>&action=delete_inquiry" 
                       class="btn-delete" onclick="return confirm('Delete this inquiry?')">DELETE</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php foreach ($inquiries as $i): ?>
    <div class="modal fade" id="msgModal<?php echo $i['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 20px;">
                <h5 class="mb-3">Message from <?php echo htmlspecialchars($i['name']); ?></h5>
                <p><?php echo nl2br(htmlspecialchars($i['message'])); ?></p>
                <button type="button" class="btn btn-dark" data-dismiss="modal">CLOSE</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>