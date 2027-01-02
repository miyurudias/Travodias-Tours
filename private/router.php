<?php
// Loopback preview only. Production uses the public directory and Apache rules.
if (PHP_SAPI !== 'cli-server') exit;
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('~^/(index|contact|destinations|faq|gallery|packages|planner)\.html$~D', $path, $m)) {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /'.$m[1].'.php'.($query !== '' ? '?'.$query : ''), true, 301);
    exit;
}
if ($path === '/admin-os') {
    header('Location: /admin-os/', true, 301);
    exit;
}
if ($path === '/' || $path === '/admin-os/'
    || $path === '/admin-os/admin-style.css' || $path === '/admin-os/admin-common.js'
    || preg_match('~^/(?:[a-z]+\.php|(?:admin-os|api)/[a-z_-]+\.php|(?:assets|css|js)/(?:(?:uploads|logo|favicon)/)?[\w-]+\.(?:png|jpe?g|svg|webp|css|js))$~iD', $path)) {
    return false;
}
http_response_code(404);
