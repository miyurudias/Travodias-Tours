<?php
/**
 * Travodias Tours — Tour Packages API
 */

define('PUBLIC_API', 'GET');
require __DIR__.'/../includes/api.php';

try {
    $stmt = $pdo->query("SELECT * FROM `packages` ORDER BY `id` ASC");
    $packages = $stmt->fetchAll();
    
    foreach ($packages as &$p) {
        // Map database fields to JavaScript camelCase properties
        $p['id'] = $p['slug']; // Use slug as the ID for consistency
        $p['duration'] = (int)$p['duration'];
        $p['basePrice'] = (int)$p['base_price'];
        $p['tagIcon'] = $p['tag_icon'];
        
        foreach (['route','itinerary','inclusions','activities'] as $key) {
            $raw = $p[$key] ?? '[]';
            $items = json_decode($raw, true);
            // Old SQLite previews retained MySQL's escaped double quotes.
            if ($items === null && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                $items = json_decode(str_replace('\"', '"', $raw), true);
            }
            $p[$key] = is_array($items) ? $items : [];
        }

        // Clean up internal snake_case fields not needed on frontend
        unset($p['base_price']);
        unset($p['tag_icon']);
    }
    
    sendPublicContent($packages);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Service unavailable.']);
}
