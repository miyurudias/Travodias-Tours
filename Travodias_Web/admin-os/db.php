<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/../includes/database.php';
if (isset($_SESSION['admin_id'])) {
    $checkAdmin = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $checkAdmin->execute([$_SESSION['admin_id']]);
    $hash = $checkAdmin->fetchColumn();
    if (!$hash || !hash_equals(hash('sha256', $hash), $_SESSION['account_version'] ?? '')) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php', true, 303);
        exit;
    }
}
