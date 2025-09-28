<?php
declare(strict_types=1);
header('Content-Type: application/json');

require __DIR__ . '/db.php'; // must set $pdo (PDO connection)

if (!extension_loaded('redis')) {
  http_response_code(500);
  echo json_encode(['error' => 'Redis PHP extension not enabled']);
  exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid JSON body']);
  exit;
}

$email = trim($data['email'] ?? '');
$pass  = (string)($data['password'] ?? '');

if ($email === '' || $pass === '') {
  http_response_code(400);
  echo json_encode(['error' => 'Provide valid email & password.']);
  exit;
}

// fetch user by email
$st = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1');
$st->execute([$email]);
$user = $st->fetch();

if (!$user) {
  http_response_code(401);
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

// support both hashed and plain (in case old rows are plain)
$ok = password_verify($pass, $user['password']) || ($pass === $user['password']);
if (!$ok) {
  http_response_code(401);
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

// create session token in Redis
$token = bin2hex(random_bytes(32));
$redis = new Redis();
$redis->connect('127.0.0.1', 6379, 2.0);
$redis->setex('sess:' . $token, 86400, (string)$user['id']);

echo json_encode([
  'token' => $token,
  'user'  => ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email']]
], JSON_UNESCAPED_SLASHES);
