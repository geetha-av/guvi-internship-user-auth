<?php
declare(strict_types=1);

header('Content-Type: application/json');
ini_set('display_errors', '0'); // prevent HTML error output

require __DIR__ . '/db.php'; // brings in $pdo (PDO -> MySQL)

// --- small helper to return JSON consistently ---
if (!function_exists('json_res')) {
  function json_res(int $code, array $payload) {
    http_response_code($code);
    echo json_encode($payload);
    exit;
  }
}

// --- read & validate body ---
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
  json_res(400, ['error' => 'Invalid input']);
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = (string)($data['password'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
  json_res(422, ['error' => 'Provide name, valid email, and password (min 6 chars).']);
}

// --- check duplicate email ---
try {
  $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
  $st->execute([$email]);
  if ($st->fetch()) {
    json_res(409, ['error' => 'Email already registered']);
  }
} catch (Throwable $e) {
  json_res(500, ['error' => 'DB error (select)']);
}

// --- create user ---
try {
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $st = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
  $st->execute([$name, $email, $hash]);
  $userId = (int)$pdo->lastInsertId();
} catch (Throwable $e) {
  json_res(500, ['error' => 'DB error (insert)']);
}

// --- create Redis session token ---
if (!extension_loaded('redis')) {
  json_res(500, ['error' => 'Redis PHP extension not enabled']);
}
$redis = new Redis();
try {
  if (!$redis->connect('127.0.0.1', 6379, 2.0)) {
    json_res(500, ['error' => 'Redis connection failed']);
  }
} catch (Throwable $e) {
  json_res(500, ['error' => 'Redis error: '.$e->getMessage()]);
}

$token      = bin2hex(random_bytes(32));
$sessionTTL = 86400;      // 24 hours
$keyPrefix  = 'sess:';    // key = sess:<token> -> <userId>
$redis->setex($keyPrefix.$token, $sessionTTL, (string)$userId);

// --- respond ---
json_res(201, [
  'token' => $token,
  'user'  => ['id' => $userId, 'name' => $name, 'email' => $email],
]);
