<?php
/**
 * Travodias Tours — Tour Packages API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../admin-os/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM `packages` ORDER BY `id` ASC");
    $packages = $stmt->fetchAll();
    
    foreach ($packages as &$p) {
        // Map database fields to JavaScript camelCase properties
        $p['id'] = $p['slug']; // Use slug as the ID for consistency
        $p['duration'] = (int)$p['duration'];
        $p['basePrice'] = (int)$p['base_price'];
        $p['tagIcon'] = $p['tag_icon'];
        
        // Decode JSON columns
        $p['route'] = json_decode($p['route'], true) ?? [];
        $p['itinerary'] = json_decode($p['itinerary'], true) ?? [];
        $p['inclusions'] = json_decode($p['inclusions'], true) ?? [];
        $p['activities'] = json_decode($p['activities'], true) ?? [];
        
        // Clean up internal snake_case fields not needed on frontend
        unset($p['base_price']);
        unset($p['tag_icon']);
    }
    
    echo json_encode($packages);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
