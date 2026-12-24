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

$studentName = trim($input['studentName'] ?? '');
$parentName = trim($input['parentName'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$gradeApplyingFor = trim($input['gradeApplyingFor'] ?? '');
$previousSchool = trim($input['previousSchool'] ?? '');
$address = trim($input['address'] ?? '');

if (!$studentName || !$parentName || !$phone || !$gradeApplyingFor) {
    http_response_code(400);
    echo json_encode(['error' => 'Student name, parent name, phone, and grade are required.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO admissions (student_name, parent_name, phone, email, grade_applying_for, previous_school, address) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$studentName, $parentName, $phone, $email, $gradeApplyingFor, $previousSchool, $address]);
    http_response_code(201);
    echo json_encode(['success' => true, 'storage' => 'mysql', 'id' => $pdo->lastInsertId()]);
    exit;
}

$file = __DIR__ . '/../data/admissions.json';
$list = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($list)) $list = [];

$entry = [
    'id' => uniqid('a_'),
    'studentName' => $studentName,
    'parentName' => $parentName,
    'phone' => $phone,
    'email' => $email,
    'gradeApplyingFor' => $gradeApplyingFor,
    'previousSchool' => $previousSchool,
    'address' => $address,
    'status' => 'pending',
    'createdAt' => date('c'),
];

array_unshift($list, $entry);
file_put_contents($file, json_encode($list, JSON_PRETTY_PRINT));

http_response_code(201);
echo json_encode(['success' => true, 'data' => $entry]);
