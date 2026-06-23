<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

$search_query = isset($_GET['query']) ? $_GET['query'] : '';

// Prepare SQL with LIKE operator to find matches in title or tags
$stmt = $pdo->prepare("SELECT * FROM listings WHERE title LIKE ? OR tags LIKE ? AND status = 'approved'");
$searchTerm = "%" . $search_query . "%";
$stmt->execute([$searchTerm, $searchTerm]);
$results = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="search-results-container">
    <h1>Search Results for "<?= htmlspecialchars($search_query) ?>"</h1>
    
    <?php if ($results): ?>
        <div class="search-results-grid">
            <?php foreach ($results as $item): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($item['photo_cover']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    <h3 style="font-size: 16px; margin: 10px 0;"><?= htmlspecialchars($item['title']) ?></h3>
                    <p style="font-weight: bold;">R <?= number_format($item['price'], 2) ?></p>
                    <a href="product.php?id=<?= $item['id'] ?>" style="color: #000; text-decoration: underline;">View Item</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No jerseys found matching your search.</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>