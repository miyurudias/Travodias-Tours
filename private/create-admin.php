<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../Travodias_Web/includes/bootstrap.php';
require __DIR__.'/../Travodias_Web/includes/database.php';
if ($pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn()) exit("Account already exists. Use the admin console.\n");
$username = getenv('TRAVODIAS_ADMIN_USER');
$email = getenv('TRAVODIAS_ADMIN_EMAIL');
$password = getenv('TRAVODIAS_ADMIN_PASSWORD');
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/D', (string)$username) || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen((string)$password)<15 || strlen($password)>72) exit("Set a username, valid email and 15-72 byte password.\n");
$pdo->prepare('INSERT INTO admins (username,email,password_hash) VALUES (?,?,?)')
    ->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "First administrator created.\n";
