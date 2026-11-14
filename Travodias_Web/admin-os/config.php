<?php
/**
 * Travodias Tours & Travels — Admin Config
 */

// Redirect /admin-os (without trailing slash) to /admin-os/ (with trailing slash)
$admin_dir = basename(__DIR__);
$uri_parts = parse_url($_SERVER['REQUEST_URI'] ?? '');
$path = $uri_parts['path'] ?? '';
if (strtolower($path) === '/' . strtolower($admin_dir)) {
    $query = isset($uri_parts['query']) ? '?' . $uri_parts['query'] : '';
    header('Location: /' . $admin_dir . '/' . $query);
    exit;
}

// Database Credentials (Auto-detect environment)
$is_local = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost:8000', 'localhost', '127.0.0.1', '[::1]']) || (PHP_SAPI === 'cli');

if ($is_local) {
    define('DB_HOST', '127.0.0.1');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'travodias');
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'csbodim1_travodias_admin');
    define('DB_PASS', 'Travo@2000.MSD');
    define('DB_NAME', 'csbodim1_travodias');
}

// Session Settings
if (session_status() === PHP_SESSION_NONE) {
    // Enable secure session cookies
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}
