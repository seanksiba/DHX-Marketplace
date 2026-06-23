<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, mobile = ?, gender = ? WHERE id = ?");
        $stmt->execute([
            $_POST['first_name'], 
            $_POST['last_name'], 
            $_POST['mobile'], 
            $_POST['gender'], 
            $_SESSION['user_id']
        ]);
        
        $_SESSION['dhx_seller_first_name'] = $_POST['first_name'];
        header('Location: profile.php');
        exit;
    } catch (Exception $e) {
        echo "Error updating profile: " . $e->getMessage();
    }
}
?>