<?php
// 1. Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Load database connection
require_once __DIR__ . '/db.php';

// 3. Asset function
if (!function_exists('asset')) {
    function asset(string $path): string {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
        return $base . '/' . ltrim($path, '/');
    }
}
?>