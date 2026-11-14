<?php
/**
 * Travodias Tours — Admin Logout
 */

require_once __DIR__ . '/config.php';

// Unset all session variables
$_SESSION = [];

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login
$dir = dirname($_SERVER['SCRIPT_NAME']);
$dir = str_replace('\\', '/', $dir);
if ($dir === '/') {
    $dir = '';
}
header('Location: ' . $dir . '/login.php');
exit;
