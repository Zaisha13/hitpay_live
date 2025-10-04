<?php
header('Content-Type: application/json; charset=utf-8');
$config = include __DIR__ . '/config.php';
require __DIR__ . '/db.php';

if (!isset($_GET['request_id'])) { echo json_encode(['error'=>'request_id required']); exit; }
$request_id = preg_replace('/[^a-zA-Z0-9_\-]/','', $_GET['request_id']);
$endpoint = rtrim($config['HITPAY_GET_ENDPOINT'], '/') . '/' . urlencode($request_id);

$headers = [
  "Content-Type: application/json",
  "X-BUSINESS-API-KEY: " . $config['HITPAY_API_KEY']
];

$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

// Try to extract a simple status (depends on HitPay response shape)
$status = 'unknown';
if (isset($result['status'])) $status = $result['status'];
elseif (isset($result['payment_status'])) $status = $result['payment_status'];
elseif (isset($result['data']['attributes']['status'])) $status = $result['data']['attributes']['status'];

// Update DB if we have a request
try {
  $stmt = $pdo->prepare("UPDATE payments SET status = :status, raw_response = :raw WHERE request_id = :rid");
  $stmt->execute([
    ':status' => $status,
    ':raw' => json_encode($result),
    ':rid' => $request_id
  ]);
} catch (Exception $e) {
  // ignore db error in update
}

echo json_encode(['http_code'=>$httpcode, 'status'=>$status, 'payload'=>$result]);
