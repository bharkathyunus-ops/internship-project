<?php
// php/login.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/util.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'message'=>'Invalid input']); exit;}
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
if (!$email || !$password) { echo json_encode(['success'=>false,'message'=>'Email and password required']); exit; }

try {
    $stmt = $pdo->prepare('SELECT id, password_hash, fullname FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        echo json_encode(['success'=>false,'message'=>'Invalid credentials']);
        exit;
    }

    // create server-side session token in Redis and return it
    $token = createSessionToken($redis, $user['id'], 3600); // 1 hour TTL

    echo json_encode([
        'success'=>true,
        'message'=>'Login successful',
        'token'=>$token,
        'fullname'=>$user['fullname']
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error']);
}
