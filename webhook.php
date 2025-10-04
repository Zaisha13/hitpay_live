<?php
// webhook.php - HitPay will POST event payloads here
$config = include __DIR__ . '/config.php';
require __DIR__ . '/db.php';

$payload = file_get_contents('php://input');
if (!$payload) { http_response_code(400); echo "no payload"; exit; }

$data = json_decode($payload, true);
// Save raw webhook payload to table
try {
  $stmt = $pdo->prepare("INSERT INTO webhook_logs (payload) VALUES (:payload)");
  $stmt->execute([':payload' => $payload]);
} catch (Exception $e) {
  // ignore logging error
}

// Try to extract request id and status and update payments table
$request_id = null;
$status = null;

if (isset($data['id'])) $request_id = $data['id'];
if (isset($data['data']['id'])) $request_id = $data['data']['id'];
// maybe inside attributes
if (!$request_id && isset($data['data']['attributes']['reference_number'])) {
  // fallback: you might need to map reference / other fields
  $request_id = $data['data']['attributes']['reference_number'];
}

if (isset($data['data']['attributes']['status'])) $status = $data['data']['attributes']['status'];
if (isset($data['status'])) $status = $data['status'];

if ($request_id) {
  try {
    $stmt = $pdo->prepare("UPDATE payments SET status = :status, raw_response = JSON_MERGE_PATCH(IFNULL(raw_response, JSON_OBJECT()), :raw) WHERE request_id = :id");
    $stmt->execute([
      ':status' => $status ?: 'updated',
      ':raw' => $payload,
      ':id' => $request_id
    ]);
  } catch (Exception $e) { /* ignore */ }
}

// respond 200 quickly
http_response_code(200);
echo json_encode(['received' => true]);
