<?php
declare(strict_types=1);
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
define('SITE_READY', true);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://unpkg.com");
function failRequest(int $code, string $message): never {
    http_response_code($code);
    if (defined('PUBLIC_API')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => $message]);
    } else {
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    }
    exit;
}
set_exception_handler(static function (Throwable $exception): void {
    error_log(get_class($exception).' in '.basename($exception->getFile()).':'.$exception->getLine());
    failRequest(500, 'Unable to complete the request.');
});
function requireMethod(string $method): void {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: '.$method);
        failRequest(405, 'Method not allowed.');
    }
}
// Single-server fixed-window limit. Use the actual peer, never a client-supplied forwarding header.
function limitRequests(string $scope, int $limit, int $seconds): void {
    $dir = getenv('TRAVODIAS_STATE_DIR') ?: dirname(__DIR__, 2).'/private/runtime';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        failRequest(503, 'Service unavailable.');
    }
    $path = $dir.'/'.$scope.'-'.hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'local');
    $file = fopen($path, 'c+');
    if (!$file || !flock($file, LOCK_EX)) failRequest(503, 'Service unavailable.');
    $bucket = intdiv(time(), $seconds);
    [$last, $count] = json_decode(stream_get_contents($file), true) ?: [0, 0];
    $count = $last === $bucket ? $count + 1 : 1;
    rewind($file);
    ftruncate($file, 0);
    fwrite($file, json_encode([$bucket, $count]));
    fclose($file);
    if ($count > $limit) {
        header('Retry-After: '.($seconds - time() % $seconds));
        failRequest(429, 'Too many requests. Please try again later.');
    }
}
