<?php
defined('SITE_READY') || exit;
function connectDatabase(): PDO {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    if (getenv('TRAVODIAS_LOCAL') === '1' && in_array(PHP_SAPI, ['cli','cli-server'], true)) {
        $path = dirname(__DIR__, 2).'/private/runtime/local.sqlite';
        if (!is_file($path)) throw new RuntimeException('Run the local initializer first.');
        return new PDO('sqlite:'.$path, null, null, $options);
    }
    $host = getenv('TRAVODIAS_DB_HOST') ?: 'localhost';
    $name = getenv('TRAVODIAS_DB_NAME');
    $user = getenv('TRAVODIAS_DB_USER');
    $pass = getenv('TRAVODIAS_DB_PASSWORD');
    if (!$name || !$user || !$pass) throw new RuntimeException('Missing database configuration.');
    return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, $options);
}
try {
    $pdo = connectDatabase();
} catch (Throwable $e) {
    error_log('Database unavailable: '.get_class($e).' code '.$e->getCode());
    failRequest(503, 'Database service is unavailable.');
}
