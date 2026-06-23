<?php
/**
 * 🚀 PRODUCTION-READY LISTING SUBMISSION PROCESSOR — DISKI HERITAGE EXCHANGE
 */

// Load your project's established structural environment dependencies
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/session.php';

// Load your master database connection pool ($pdo variable)
require_once __DIR__ . '/includes/db.php';

// Guard check: Ensure the page is accessed via an official form POST submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . asset('sell.php'));
    exit;
}

// Force authentication: No login = No listing
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . asset('auth.php'));
    exit;
}

// 1. Gather and Sanitize Form Text Values
$seller_id   = $_SESSION['user_id'];
$description = trim($_POST['description'] ?? '');
$sport       = $_POST['sport'] ?? '';
$league      = $_POST['league'] ?? '';
$team        = trim($_POST['team'] ?? '');
$condition   = $_POST['condition'] ?? '';
$size        = $_POST['size'] ?? ''; // 🟩 Caught cleanly from our restored field!
$tags        = !empty($_POST['tags']) ? trim($_POST['tags']) : null; // 🟩 Optional tags field
$location    = trim($_POST['location'] ?? '');

// Format price: strip any stray 'R' characters, spaces, or commas, convert to clean decimal float
$price_raw   = str_replace(['R', ' ', ','], ['', '', '.'], $_POST['price'] ?? '0');
$price       = floatval($price_raw);

$title = trim($_POST['title'] ?? '');

// 2. Setup File System Upload Paths (XAMPP relative directory)
$upload_dir = __DIR__ . '/assets/images/uploads/';

// Create the physical folder on your machine dynamically if it doesn't exist yet
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Initialize our photo array matrix tracking paths
$uploaded_paths = [
    'photo_cover' => '',
    'photo_thumb' => null,
    'photo_front' => null,
    'photo_back'  => null,
    'photo_close' => null,
    'photo_label' => null,
    'photo_detail'=> null,
    'photo_flaws' => null
];

$file_inputs_map = [
    'photo_cover' => 'photo_cover',
    'photo_thumb' => 'photo_thumb',
    'photo_front' => 'photo_front',
    'photo_back'  => 'photo_back',
    'photo_close' => 'photo_close',
    'photo_label' => 'photo_label',
    'photo_detail'=> 'photo_detail',
    'photo_flaws' => 'photo_flaws'
];

// 3. The Multimodal File Upload Processing Engine
foreach ($file_inputs_map as $input_name => $db_column) {
    if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {
        
        $file_tmp  = $_FILES[$input_name]['tmp_name'];
        $file_name = $_FILES[$input_name]['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Allowed images guard rail
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($file_ext, $allowed_extensions)) {
            // Generate a secure unique filename using timestamps to prevent file clashing
            $new_filename = 'jersey_' . uniqid() . '_' . time() . '.' . $file_ext;
            
            // Physical server path to move the file
            $destination  = $upload_dir . $new_filename;
            
            // Relative browser path to store in database (e.g., assets/images/uploads/filename.png)
            $db_relative_path = 'assets/images/uploads/' . $new_filename;
            
            if (move_uploaded_file($file_tmp, $destination)) {
                $uploaded_paths[$db_column] = $db_relative_path;
            }
        }
    }
}

// Fail-safe default placeholder if cover photo upload was omitted during rapid testing
if (empty($uploaded_paths['photo_cover'])) {
    $uploaded_paths['photo_cover'] = 'assets/images/placeholder_kit.jpg';
}

// 4. Secure Database Prepared Statement
$sql = "INSERT INTO listings (
            seller_id, title, description, sport, league, team, `condition`, size, tags, price, location, status,
            photo_cover, photo_thumb, photo_front, photo_back, photo_close, photo_label, photo_detail, photo_flaws
        ) VALUES (
            :seller_id, :title, :description, :sport, :league, :team, :condition, :size, :tags, :price, :location, 'approved',
            :photo_cover, :photo_thumb, :photo_front, :photo_back, :photo_close, :photo_label, :photo_detail, :photo_flaws
        )";

try {
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':seller_id'   => $seller_id, 
        ':title'       => $title,
        ':description' => $description,
        ':sport'       => $sport,
        ':league'      => $league,
        ':team'        => $team,
        ':condition'   => $condition,
        ':size'        => $size,
        ':tags'        => $tags,
        ':price'       => $price,
        ':location'    => $location,
        ':photo_cover' => $uploaded_paths['photo_cover'],
        ':photo_thumb' => $uploaded_paths['photo_thumb'],
        ':photo_front' => $uploaded_paths['photo_front'],
        ':photo_back'  => $uploaded_paths['photo_back'],
        ':photo_close' => $uploaded_paths['photo_close'],
        ':photo_label' => $uploaded_paths['photo_label'],
        ':photo_detail'=> $uploaded_paths['photo_detail'],
        ':photo_flaws' => $uploaded_paths['photo_flaws']
    ]);

    // --- 🚀 AUTOMATIC GALLERY SYNC ---
    $new_listing_id = $pdo->lastInsertId();
    $gallery_stmt = $pdo->prepare("INSERT INTO product_images (product_id, url) VALUES (?, ?)");
    
    // Loop through our array and add every non-empty path to the gallery table
    foreach ($uploaded_paths as $column => $path) {
        if (!empty($path) && $path !== 'assets/images/placeholder_kit.jpg') {
            $gallery_stmt->execute([$new_listing_id, $path]);
        }
    }

    $_SESSION['dhx_last_listing'] = ['title' => $title, 'sport' => $sport, 'price' => $price];

    header('Location: ' . asset('sport.php') . '?type=' . urlencode($sport) . '&listed=1');
    exit;

} catch (PDOException $e) {
    die("❌ SQL Database Core Transaction Error: " . $e->getMessage());
}