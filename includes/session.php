<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Global Authentication Token Security Checker
 * Evaluates if a current session context belongs to an authenticated platform user.
 */
function is_user_logged_in(): bool
{
    return !empty($_SESSION['dhx_user_authenticated']) || !empty($_SESSION['dhx_seller_first_name']);
}

/**
 * Onboarding Completion Security Switcher
 */
function seller_setup_complete(): bool
{
    return !empty($_SESSION['dhx_seller_setup_complete']);
}

function mark_seller_setup_complete(): void
{
    $_SESSION['dhx_seller_setup_complete'] = true;
}

function seller_first_name(): string {
    if (!empty($_SESSION['dhx_seller_first_name'])) {
        return trim($_SESSION['dhx_seller_first_name']);
    }
    if (!empty($_SESSION['dhx_user_email'])) {
        $parts = explode('@', $_SESSION['dhx_user_email']);
        return ucfirst(htmlspecialchars($parts[0]));
    }
    return ''; 
}