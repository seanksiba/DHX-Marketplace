<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

// Fetch all existing listings with their image columns
$listings = $pdo->query("SELECT id, photo_cover, photo_thumb, photo_front, photo_back, photo_close, photo_label, photo_detail, photo_flaws FROM listings")->fetchAll();

$stmt = $pdo->prepare("INSERT INTO product_images (product_id, url) VALUES (?, ?)");

$count = 0;
foreach ($listings as $item) {
    // List of columns to check
    $cols = ['photo_cover', 'photo_thumb', 'photo_front', 'photo_back', 'photo_close', 'photo_label', 'photo_detail', 'photo_flaws'];
    
    foreach ($cols as $col) {
        // Only insert if the image path is not empty and not the placeholder
        if (!empty($item[$col]) && $item[$col] !== 'assets/images/placeholder_kit.jpg') {
            $stmt->execute([$item['id'], $item[$col]]);
            $count++;
        }
    }
}
echo "Migration complete! " . $count . " image records moved to the product_images table.";
?>