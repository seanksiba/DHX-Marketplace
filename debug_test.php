<?php
require_once __DIR__ . '/includes/db.php';
$email = 'dhxtest1@gmail.com';
$password = 'dhxtest1';

$stmt = $pdo->prepare("SELECT password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    echo "SUCCESS: The password verify function works!";
} else {
    echo "FAIL: The password does not match or the user was not found. Current Hash: " . $user['password_hash'];
}
?>