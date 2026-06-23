<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['user_email']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, role) VALUES (?, ?, 'user')");
    
    if ($stmt->execute([$email, $hashed_password])) {
        // Automatically log them in
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['dhx_user_authenticated'] = true;
        $_SESSION['dhx_user_email'] = $email;
        
        header('Location: account.php');
        exit;
    } else {
        header('Location: auth.php?error=register_failed');
        exit;
    }
}
?>