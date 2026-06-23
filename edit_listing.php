<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

// Security: Ensure logged in
if (!is_user_logged_in()) {
    header('Location: auth.php');
    exit;
}

// 1. Get ID from URL
$id = $_GET['id'] ?? null;

// 2. Fetch the listing
$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$item = $stmt->fetch();

if (!$item) {
    die("Listing not found or access denied.");
}

// 3. Handle Form POST (Update Database)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE listings SET title = ?, description = ?, price = ?, `condition` = ? WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['title'], $_POST['description'], $_POST['price'], $_POST['condition'], $id, $_SESSION['user_id']]);
    
    header('Location: account.php?updated=1');
    exit;
}

<?php include 'includes/header.php'; ?>

<main class="account-page" style="padding: 100px 20px;">
    <h2>Edit Listing: <?= htmlspecialchars($item['title']) ?></h2>
    <form method="POST" class="edit-form">
        <label>Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($item['title']); ?>">
        
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($item['description']); ?></textarea>
        
        <label>Price</label>
        <input type="number" name="price" value="<?= htmlspecialchars($item['price']); ?>">
        
        <label>Condition</label>
        <select name="condition">
            <option value="New" <?= $item['condition'] == 'New' ? 'selected' : '' ?>>New</option>
            <option value="Used" <?= $item['condition'] == 'Used' ? 'selected' : '' ?>>Used</option>
        </select>
        
        <button type="submit" class="btn-save">Save Changes</button>
    </form>
</main>

<?php include 'includes/footer.php'; ?>

?>