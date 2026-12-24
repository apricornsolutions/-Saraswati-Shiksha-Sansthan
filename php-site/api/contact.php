<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$subject = trim($input['subject'] ?? 'General Enquiry');
$message = trim($input['message'] ?? '');

if (!$name || !$email || !$phone || !$message) {
    http_response_code(400);
    echo json_encode(['error' => 'Name, email, phone, and message are required.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $email, $phone, $subject, $message]);
    http_response_code(201);
    echo json_encode(['success' => true, 'storage' => 'mysql', 'id' => $pdo->lastInsertId()]);
    exit;
}

$file = __DIR__ . '/../data/contacts.json';
$list = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($list)) $list = [];

$entry = [
    'id' => uniqid('c_'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message,
    'createdAt' => date('c'),
];

array_unshift($list, $entry);
file_put_contents($file, json_encode($list, JSON_PRETTY_PRINT));

http_response_code(201);
echo json_encode(['success' => true, 'data' => $entry]);
