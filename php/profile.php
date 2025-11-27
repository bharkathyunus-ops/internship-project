<?php
// php/profile.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/util.php';

$input = json_decode(file_get_contents('php://input'), true);
$token = $input['token'] ?? null;

// also accept Authorization: Bearer <token>
$headers = function_exists('getallheaders') ? getallheaders() : [];
if (!$token && !empty($headers['Authorization'])) {
    if (preg_match('/Bearer\\s(\\S+)/', $headers['Authorization'], $m)) $token = $m[1];
}

if (!$token) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'No token provided']); exit; }

$userId = getUserIdFromToken($redis, $token);
if (!$userId) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Invalid or expired token']); exit; }

try {
    $stmt = $pdo->prepare('SELECT id, fullname, email, age, dob, contact, created_at FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) { http_response_code(404); echo json_encode(['success'=>false,'message'=>'User not found']); exit; }

    // refresh TTL
    if (method_exists($redis, 'expire')) {
        $redis->expire('session:'.$token, 3600);
    }

    echo json_encode(['success'=>true,'user'=>$user]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error']);
}
