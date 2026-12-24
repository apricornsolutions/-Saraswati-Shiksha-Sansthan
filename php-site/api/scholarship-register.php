<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'message' => 'Method not allowed']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
  $input = $_POST;
}

$studentName = trim($input['student_name'] ?? '');
$fatherName  = trim($input['father_name'] ?? '');
$phone       = trim($input['phone'] ?? '');
$email       = trim($input['email'] ?? '');
$schoolName  = trim($input['school_name'] ?? '');
$stream      = trim($input['stream'] ?? '');
$competition = trim($input['competition'] ?? '');
$paymentId   = trim($input['razorpay_payment_id'] ?? '');
$amount      = intval($input['amount'] ?? 200);

if ($studentName === '' || $fatherName === '' || $phone === '' || $competition === '') {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
  exit;
}

$dataFile = __DIR__ . '/../data/scholarship_registrations.json';
$records = [];
if (file_exists($dataFile)) {
  $records = json_decode(file_get_contents($dataFile), true) ?: [];
}

$regId = 'SSS-SCH-' . strtoupper(substr(uniqid(), -6));
$records[] = [
  'registration_id'     => $regId,
  'student_name'        => $studentName,
  'father_name'         => $fatherName,
  'phone'               => $phone,
  'email'               => $email,
  'school_name'         => $schoolName,
  'stream'              => $stream,
  'competition'         => $competition,
  'amount_paid'         => $amount,
  'razorpay_payment_id' => $paymentId !== '' ? $paymentId : 'DEMO_' . time(),
  'status'              => 'Confirmed',
  'created_at'          => date('Y-m-d H:i:s'),
];

require_once __DIR__ . '/../includes/db.php';
$pdo = get_db();
if ($pdo) {
  $stmt = $pdo->prepare("INSERT INTO scholarship_registrations (registration_id, student_name, father_name, phone, email, school_name, stream, competition, amount_paid, razorpay_payment_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
  $stmt->execute([$regId, $studentName, $fatherName, $phone, $email, $schoolName, $stream, $competition, $amount, $paymentId]);
}

file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

echo json_encode([
  'success'         => true,
  'registration_id' => $regId,
  'message'         => 'Scholarship registration confirmed!',
]);
