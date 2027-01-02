<?php
require_once __DIR__.'/../includes/bootstrap.php';
$page = basename($_SERVER['SCRIPT_FILENAME']);
if (in_array($page, ['config.php','header.php','footer.php','db.php'], true)) failRequest(404, 'Not found.');
header('Cache-Control: no-store');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('travodias_admin');
session_set_cookie_params([
    'httponly' => true, 'samesite' => 'Lax',
    'secure' => PHP_SAPI !== 'cli-server' || !empty($_SERVER['HTTPS']),
    'path' => rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/').'/'
]);
session_start();
if (isset($_SESSION['admin_id']) && time() - ($_SESSION['last_seen'] ?? 0) > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}
if ($page !== 'login.php' && !isset($_SESSION['admin_id'])) {
    header('Location: login.php', true, 303);
    exit;
}
$_SESSION['last_seen'] = time();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrfField(): string {
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        failRequest(403, 'Session expired. Reload the form.');
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET' || isset($_GET['action'])) {
    failRequest(405, 'Method not allowed.');
}
