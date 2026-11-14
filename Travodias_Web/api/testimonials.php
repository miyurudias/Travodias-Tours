<?php
/**
 * Travodias Tours — Testimonials API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../admin-os/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM `testimonials` ORDER BY `id` ASC");
    $testimonials = $stmt->fetchAll();
    
    echo json_encode($testimonials);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
