<?php
// This generates a fresh hash for 'password123'
$new_hash = password_hash('password123', PASSWORD_BCRYPT);
echo "Copy this exact string: " . $new_hash;
?>