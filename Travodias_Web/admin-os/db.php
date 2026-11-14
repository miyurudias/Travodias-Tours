<?php
/**
 * Travodias Tours & Travels — Database Connector & Auto-installer
 */

require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    // Check if error is due to database not existing (SQLSTATE[HY000] [1049] Unknown database)
    if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
        try {
            // Connect to server without database specified
            $temp_pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
            
            // Connect to the newly created database
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
            
            // Run the setup script to initialize tables and seed defaults
            require_once __DIR__ . '/setup.php';
            setup_database($pdo);
            
        } catch (PDOException $ex) {
            die("Database connection failed, and automatic creation failed: " . $ex->getMessage());
        }
    } else {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Check if all required tables exist
$required_tables = ['admins', 'inquiries', 'destinations', 'packages', 'moments', 'faqs', 'testimonials', 'categories'];
$setup_needed = false;
foreach ($required_tables as $table) {
    try {
        $pdo->query("SELECT 1 FROM `$table` LIMIT 1");
    } catch (PDOException $e) {
        $setup_needed = true;
        break;
    }
}

if ($setup_needed) {
    require_once __DIR__ . '/setup.php';
    setup_database($pdo);
}
