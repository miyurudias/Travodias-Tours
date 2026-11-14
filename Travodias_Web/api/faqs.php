<?php
/**
 * Travodias Tours — FAQs API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../admin-os/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM `faqs` ORDER BY `id` ASC");
    $faqs = $stmt->fetchAll();
    
    echo json_encode($faqs);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
