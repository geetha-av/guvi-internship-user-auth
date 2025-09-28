<?php
declare(strict_types=1);

require __DIR__ . '/db.php';   // uses the PDO connector in php/db.php
header('Content-Type: application/json');
echo json_encode(['ok' => true]);
