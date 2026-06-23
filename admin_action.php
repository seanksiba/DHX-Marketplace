<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

$id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if ($action === 'approve') {
    $stmt = $pdo->prepare("UPDATE listings SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_dashboard.php');
} elseif ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_dashboard.php');
} elseif ($action === 'delete_inquiry') {
    $stmt = $pdo->prepare("DELETE FROM contact_inquiries WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_inquiries.php'); // Specifically back to inquiries
}
exit;
?>