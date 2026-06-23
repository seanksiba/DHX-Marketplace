<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/init.php';
ob_start(); 
?>

<div class="contact-wrapper" style="width: 100%; max-width: 100%; margin: 0 auto; text-align: center;"></div>
    <h1 style="margin-bottom: 20px;">Contact Us</h1>
    <p style="margin-bottom: 40px; color: #555;">For general inquiries and questions about your order status, email us! We’re always happy to hear from you.</p>

    <form action="process_contact.php" method="POST">
        <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
        <input type="text" name="surname" class="form-control mb-3" placeholder="Surname" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
        <textarea name="message" class="form-control mb-4" rows="6" placeholder="How may we assist you?" required></textarea>
        
        <button type="submit" class="btn btn-dark btn-block">SEND MESSAGE</button>
    </form>
</div>

<?php 
$account_content = ob_get_clean(); 
include 'account_template.php'; 
?>