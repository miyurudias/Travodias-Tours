<?php
declare(strict_types=1);
define('PUBLIC_API', 'POST');
require __DIR__.'/../includes/api.php';
if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) !== 'application/json') {
    failRequest(415, 'Expected JSON.');
}
if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') === 'cross-site') failRequest(403, 'Invalid origin.');
limitRequests('inquiry', 12, 600);
$body = file_get_contents('php://input', false, null, 0, 32769);
if (strlen($body) > 32768) failRequest(413, 'Request too large.');
$data = json_decode($body, true, 8);
if (!is_array($data)) failRequest(400, 'Invalid request.');
$fields = ['first_name'=>100, 'last_name'=>100, 'email'=>100, 'phone'=>30, 'travelers'=>50,
    'travel_date'=>10, 'interest_package'=>100, 'requests'=>5000, 'nationality'=>100];
$values = [];
foreach ($fields as $name => $size) {
    $raw = $data[$name] ?? '';
    if (!is_string($raw) || strlen($raw) > $size || str_contains($raw, "\0")) {
        failRequest(422, 'Check the form fields.');
    }
    $values[$name] = trim($raw);
}
$date = DateTimeImmutable::createFromFormat('!Y-m-d', $values['travel_date']);
if (!$values['first_name'] || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)
    || !preg_match('/^\+?[0-9 ()-]{6,29}$/D', $values['phone'])
    || strlen(preg_replace('/\D/', '', $values['phone'])) < 6
    || !$date || $date->format('Y-m-d') !== $values['travel_date'] || $date->format('Y') < 1000) {
    failRequest(422, 'Check your name, email, phone number and travel date.');
}
if ($values['nationality'] !== '') {
    $values['requests'] = 'Nationality: '.$values['nationality']."\n".$values['requests'];
}
unset($values['nationality']);
$values['reference_code'] = 'TRV-'.strtoupper(bin2hex(random_bytes(8)));
require __DIR__.'/../includes/database.php';
$stmt = $pdo->prepare('INSERT INTO inquiries
    (first_name,last_name,email,phone,travelers,travel_date,interest_package,requests,reference_code)
    VALUES (:first_name,:last_name,:email,:phone,:travelers,:travel_date,:interest_package,:requests,:reference_code)');
$stmt->execute($values);
http_response_code(201);
echo json_encode(['success'=>true,'reference_code'=>$values['reference_code']]);
