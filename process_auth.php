<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$email = trim($_POST['user_email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT id, email, password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    
    // Set the specific session keys your session.php expects
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['dhx_user_authenticated'] = true;
    $_SESSION['dhx_user_email'] = $user['email']; 
    
    // Redirect to account
    header('Location: account.php');
    exit;
} else {
    header('Location: auth.php?error=1');
    exit;
}
?>