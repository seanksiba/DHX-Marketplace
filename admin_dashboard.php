<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';
$stmt = $pdo->query("SELECT * FROM listings ORDER BY id DESC");
$listings = $stmt->fetchAll();
?>

<style>
    body { font-family: 'Manrope', sans-serif; background: #f9f9f9; padding: 40px; }
    .admin-container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { font-family: 'Urbanist', sans-serif; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th { text-align: left; background: #000; color: #fff; padding: 12px; }
    td { padding: 12px; border-bottom: 1px solid #eee; }
    .btn-approve { color: green; font-weight: 700; text-decoration: none; }
    .btn-delete { color: red; font-weight: 700; text-decoration: none; margin-left: 10px; }
</style>

<div class="admin-container">
    <h2>DHX Management Console</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>Price</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($listings as $l): ?>
            <tr>
                <td>#<?php echo $l['id']; ?></td>
                <td><?php echo htmlspecialchars($l['title']); ?></td>
                <td>R <?php echo number_format($l['price'], 2); ?></td>
                <td><span style="text-transform: uppercase; font-size: 12px; font-weight: 800;"><?php echo $l['status']; ?></span></td>
                <td>
                    <?php if ($l['status'] !== 'approved'): ?>
                        <a href="admin_action.php?id=<?php echo $l['id']; ?>&action=approve" class="btn-approve">APPROVE</a>
                    <?php endif; ?>
                    <a href="admin_action.php?id=<?php echo $l['id']; ?>&action=delete" class="btn-delete" onclick="return confirm('Delete this listing?')">DELETE</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

