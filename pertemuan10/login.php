<?php
header("Content-Type: application/json; charset=UTF-8");
require __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
    exit;
}

$pdo  = (new Database())->connect();
$body = json_decode(file_get_contents('php://input'), true) ?? [];

$st = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$st->execute([$body['username'] ?? '']);
$u = $st->fetch(PDO::FETCH_ASSOC);

if (!$u || !password_verify($body['password'] ?? '', $u['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Login gagal']);
    exit;
}

$token = bin2hex(random_bytes(32));
$pdo->prepare("INSERT INTO api_tokens (token, user_id, expired_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))")
    ->execute([$token, $u['id']]);

http_response_code(200);
echo json_encode(['token' => $token]);
exit;