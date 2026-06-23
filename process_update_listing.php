<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $listing_id = $_POST['listing_id'];
    
    // Perform the SQL UPDATE
    $sql = "UPDATE listings SET 
            title = :title, 
            description = :description, 
            price = :price, 
            `condition` = :condition,
            size = :size,
            tags = :tags,
            location = :location
            WHERE id = :id AND seller_id = :seller_id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => trim($_POST['title']),
        ':description' => $_POST['description'],
        ':price' => floatval(str_replace(['R', ' ', ','], ['', '', '.'], $_POST['price'])),
        ':condition' => $_POST['condition'],
        ':size' => $_POST['size'], 
        ':tags' => $_POST['tags'], 
        ':location' => $_POST['location'],
        ':id' => $listing_id,
        ':seller_id' => $_SESSION['user_id']
    ]);

    header('Location: listings.php?success=updated');
    exit;
}
?>