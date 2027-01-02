<?php
/**
 * Travodias Tours — FAQs API
 */

define('PUBLIC_API', 'GET');
require __DIR__.'/../includes/api.php';

try {
    $stmt = $pdo->query("SELECT * FROM `faqs` ORDER BY `id` ASC");
    $faqs = $stmt->fetchAll();
    
    sendPublicContent($faqs);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Service unavailable.']);
}
