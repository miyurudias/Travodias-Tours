<?php
defined('PUBLIC_API') || exit;
require_once __DIR__.'/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
requireMethod(PUBLIC_API);
if (PUBLIC_API === 'GET') require __DIR__.'/database.php';

// Apply the public destination name to older databases including legacy links and image paths.
function sendPublicContent(array $rows): void {
    array_walk_recursive($rows, static function (&$value, $key) {
        if (!is_string($value) || in_array($key, ['id', 'user_name'], true)) return;
        if (in_array($key, ['slug','image_path','image'], true)) {
            $value = preg_replace('/(?<![a-z])galle(?![a-z])/i', 'downsouth', $value);
            if ($value === 'assets/downsouth_fort.png') $value = 'assets/downsouth_lighthouse.png';
            return;
        }
        $value = str_replace('Galle Face Green', 'the Colombo seafront', $value);
        $value = preg_replace('/\b(?:Galle(?! Road\b)|Downsouth)\b/i', 'Downsouth', $value);
    });
    echo json_encode($rows);
}