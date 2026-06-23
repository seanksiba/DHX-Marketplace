<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Save to Database
    $stmt = $pdo->prepare("INSERT INTO contact_inquiries (name, surname, email, message) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['surname'], $_POST['email'], $_POST['message']]);

    // 2. Prepare Email
    $to = "your-actual-email@gmail.com"; // Change to your real email when going live
    $subject = "New Inquiry from " . $_POST['name'];
    $body = "Message: " . $_POST['message'] . "\n\nFrom: " . $_POST['email'];
    
    // Simple mail function (Requires a configured mail server)
    mail($to, $subject, $body);

    header('Location: contact_us.php?status=success');
    exit;
}
?>