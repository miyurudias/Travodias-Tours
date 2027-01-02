<?php
/**
 * Travodias Tours — Traveler Moments API
 */

define('PUBLIC_API', 'GET');
require __DIR__.'/../includes/api.php';

try {
    $stmt = $pdo->query("SELECT * FROM `moments` ORDER BY `id` ASC");
    $moments = $stmt->fetchAll();
    
    sendPublicContent($moments);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Service unavailable.']);
}
