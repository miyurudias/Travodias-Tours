<?php
/**
 * Travodias Tours — Testimonials API
 */

define('PUBLIC_API', 'GET');
require __DIR__.'/../includes/api.php';

try {
    $stmt = $pdo->query("SELECT * FROM `testimonials` ORDER BY `id` ASC");
    $testimonials = $stmt->fetchAll();
    
    sendPublicContent($testimonials);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Service unavailable.']);
}
