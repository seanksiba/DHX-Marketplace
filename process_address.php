<?php
require_once __DIR__ . '/includes/init.php';

// HANDLE NEW ADDRESS (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $stmt = $pdo->prepare("INSERT INTO addresses (user_id, first_name, last_name, street_address, apartment, suburb, city, province, postal_code, mobile, address_type) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $_SESSION['user_id'], $_POST['first_name'], $_POST['last_name'], $_POST['street_address'], 
        $_POST['apartment'], $_POST['suburb'], $_POST['city'], $_POST['province'], 
        $_POST['postal_code'], $_POST['mobile'], $_POST['address_type']
    ]);
    header('Location: addresses.php');
    exit;
}

// HANDLE ACTIONS (DELETE, MAKE PRIMARY, UPDATE)
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
        $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
    } 
    elseif ($_GET['action'] == 'make_primary') {
        $pdo->prepare("UPDATE addresses SET is_primary = 0 WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        $stmt = $pdo->prepare("UPDATE addresses SET is_primary = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
    } 
    elseif ($_GET['action'] == 'update') {
        $stmt = $pdo->prepare("UPDATE addresses SET 
            first_name = ?, last_name = ?, street_address = ?, apartment = ?, suburb = ?, 
            city = ?, province = ?, postal_code = ?, mobile = ?, address_type = ? 
            WHERE id = ? AND user_id = ?");
        $stmt->execute([
            $_POST['first_name'], $_POST['last_name'], $_POST['street_address'], $_POST['apartment'], 
            $_POST['suburb'], $_POST['city'], $_POST['province'], $_POST['postal_code'], 
            $_POST['mobile'], $_POST['address_type'], $_GET['id'], $_SESSION['user_id']
        ]);
    }
    header('Location: addresses.php');
    exit;
}
?>