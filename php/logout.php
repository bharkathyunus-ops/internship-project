<?php
// php/logout.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/util.php';

$data = json_decode(file_get_contents('php://input'), true);
$token = $data['token'] ?? null;
if (!$token) { echo json_encode(['success'=>false,'message'=>'No token provided']); exit; }

destroyToken($redis, $token);
echo json_encode(['success'=>true,'message'=>'Logged out']);
