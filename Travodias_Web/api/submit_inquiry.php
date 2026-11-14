<?php
/**
 * Travodias Tours — Submit Inquiry API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

require_once __DIR__ . '/../admin-os/db.php';

// Get POST body
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

$firstName = trim($input['first_name'] ?? '');
$lastName = trim($input['last_name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$travelers = trim($input['travelers'] ?? '');
$travelDate = trim($input['travel_date'] ?? '');
$interestPackage = trim($input['interest_package'] ?? '');
$requests = trim($input['requests'] ?? '');
$refCode = trim($input['reference_code'] ?? '');

if (empty($firstName) || empty($email) || empty($phone) || empty($travelDate)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields (first_name, email, phone, travel_date)']);
    exit;
}

// Generate reference code if not provided
if (empty($refCode)) {
    $randNum = rand(1000, 9999);
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    $randChar = $chars[rand(0, strlen($chars) - 1)];
    $refCode = "TRV-{$randNum}{$randChar}";
}

try {
    // Check if reference code already exists (ensure uniqueness)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `inquiries` WHERE `reference_code` = ?");
    $stmt->execute([$refCode]);
    if ($stmt->fetchColumn() > 0) {
        // Regenerate reference code if duplicated
        $randNum = rand(1000, 9999);
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $randChar = $chars[rand(0, strlen($chars) - 1)];
        $refCode = "TRV-{$randNum}{$randChar}";
    }

    $stmt = $pdo->prepare("INSERT INTO `inquiries` 
        (`first_name`, `last_name`, `email`, `phone`, `travelers`, `travel_date`, `interest_package`, `requests`, `reference_code`, `status`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')");
        
    $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $phone,
        $travelers,
        $travelDate,
        $interestPackage,
        $requests,
        $refCode
    ]);

    echo json_encode([
        'success' => true,
        'reference_code' => $refCode,
        'message' => 'Inquiry registered successfully'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
