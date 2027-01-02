<?php
/**
 * Travodias Tours — Destinations API
 */

define('PUBLIC_API', 'GET');
require __DIR__.'/../includes/api.php';

try {
    $stmt = $pdo->query("SELECT * FROM `destinations` ORDER BY `id` ASC");
    $destinations = $stmt->fetchAll();
    
    sendPublicContent($destinations);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Service unavailable.']);
}
