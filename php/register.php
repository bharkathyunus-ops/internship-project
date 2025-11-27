<?php
// php/register.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'message'=>'Invalid input']); exit; }

$fullname = trim($data['fullname'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$age = isset($data['age']) && $data['age'] !== '' ? intval($data['age']) : null;
$dob = !empty($data['dob']) ? $data['dob'] : null;
$contact = trim($data['contact'] ?? '');

if (!$fullname || !$email || !$password) {
    echo json_encode(['success'=>false,'message'=>'Name, email and password required']);
    exit;
}

try {
    // check if email exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success'=>false,'message'=>'Email already registered']);
        exit;
    }

    $pwHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (fullname, email, password_hash, age, dob, contact) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$fullname, $email, $pwHash, $age, $dob, $contact]);

    echo json_encode(['success'=>true,'message'=>'Registered successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error']);
}
