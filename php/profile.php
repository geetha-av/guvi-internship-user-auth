<?php
declare(strict_types=1);
ini_set('display_errors','1'); error_reporting(E_ALL);
header('Content-Type: application/json');

require __DIR__ . '/db.php'; // defines $pdo (PDO with ERRMODE_EXCEPTION, FETCH_ASSOC)

// --- read Authorization header ---
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (!$auth && function_exists('apache_request_headers')) {
  $h = apache_request_headers(); 
  $auth = $h['Authorization'] ?? $h['authorization'] ?? '';
}
if (!preg_match('/Bearer\s+([A-Fa-f0-9]{64})/', $auth, $m)) {
  http_response_code(401); echo json_encode(['error'=>'Missing or invalid token']); exit;
}
$token = $m[1];

// --- Redis lookup ---
if (!extension_loaded('redis')) { http_response_code(500); echo json_encode(['error'=>'Redis ext missing']); exit; }
$redis = new Redis();
$redis->connect('127.0.0.1', 6379, 2.0);
$userId = $redis->get('sess:' . $token);  // NOTE: sess: prefix
if (!$userId) { http_response_code(401); echo json_encode(['error'=>'Token expired or invalid']); exit; }

// --- helper: normalize DOB to YYYY-MM-DD ---
function normalizeDob(?string $dob): ?string {
  if (!$dob) return null;
  $dob = trim($dob);
  if ($dob === '') return null;
  if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) return $dob;              // already ISO
  if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $dob, $m)) return "{$m[3]}-{$m[2]}-{$m[1]}"; // dd-mm-yyyy
  return null; // invalid
}

$method = $_SERVER['REQUEST_METHOD'];

// --- GET: read profile from users ---
if ($method === 'GET') {
  $st = $pdo->prepare('SELECT name, email, age, dob, contact FROM users WHERE id = ? LIMIT 1');
  $st->execute([$userId]);
  $row = $st->fetch();
  if (!$row) { http_response_code(404); echo json_encode(['error'=>'User not found']); exit; }
  echo json_encode(['user' => $row]); exit;
}

// --- POST: update profile in users ---
if ($method === 'POST') {
  $data = json_decode(file_get_contents('php://input'), true);
  if (!is_array($data)) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }

  $age     = isset($data['age']) ? (int)$data['age'] : null;
  $dobIso  = normalizeDob($data['dob'] ?? null);
  if (($data['dob'] ?? '') !== '' && $dobIso === null) {
    http_response_code(400); echo json_encode(['error'=>'DOB must be YYYY-MM-DD or DD-MM-YYYY']); exit;
  }
  $contact = isset($data['contact']) ? trim((string)$data['contact']) : null;

  $st = $pdo->prepare('UPDATE users SET age = ?, dob = ?, contact = ? WHERE id = ?');
  $st->execute([$age ?: null, $dobIso, $contact ?: null, $userId]);
  echo json_encode(['ok' => true]); exit;
}

// --- DELETE: logout (invalidate token) ---
if ($method === 'DELETE') {
  $redis->del('sess:' . $token);
  echo json_encode(['ok' => true]); exit;
}

http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);
