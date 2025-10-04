<?php
// config.php - put your live values here
return [
  // HitPay live API key (X-BUSINESS-API-KEY). Get from HitPay dashboard (Live keys).
  'HITPAY_API_KEY' => 'YOUR_LIVE_X_BUSINESS_API_KEY',

  // HitPay live endpoint for payment requests
  'HITPAY_ENDPOINT' => 'https://api.hit-pay.com/v1/payment-requests',
  'HITPAY_GET_ENDPOINT' => 'https://api.hit-pay.com/v1/payment-requests', // append /{id} when checking

  // Public URL (ngrok HTTPS) for redirects & webhooks, e.g. https://abc123.ngrok.io
  'PUBLIC_BASE_URL' => 'https://YOUR_NGROK_ID.ngrok.io', // <<-- replace

  // Database credentials
  'DB_HOST' => '127.0.0.1',
  'DB_NAME' => 'hitpay_default',
  'DB_USER' => 'root',
  'DB_PASS' => ''  // usually empty in XAMPP; change if you have a password
];
