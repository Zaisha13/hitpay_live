<?php
// db.php
$config = include __DIR__ . '/config.php';
try {
  $pdo = new PDO(
    "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
    $config['DB_USER'],
    $config['DB_PASS'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
  exit;
}
