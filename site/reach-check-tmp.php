<?php
// TEMPORARY diagnostic (2026-12-04). Delete after use. Prints no secrets.
if (($_GET['t'] ?? '') !== '95fb0928e6b58db4f81fdbd6') { http_response_code(404); exit; }
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/plain');
echo 'key_defined=' . (defined('REACH_API_KEY') ? 'yes' : 'no') . ' key_len=' . (defined('REACH_API_KEY') ? strlen(REACH_API_KEY) : 0) . ' key_hash8=' . (defined('REACH_API_KEY') ? substr(hash('sha256', REACH_API_KEY), 0, 8) : '') . "\n";
$ch = curl_init('https://developers.hostinger.com/api/reach/v1/profiles/c35b23af-4088-4bb8-b52d-51f4f7694c73/settings');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . REACH_API_KEY, 'Accept: application/json']]);
$r = curl_exec($ch);
echo 'http=' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . ' curl_err=' . curl_error($ch) . "\n";
echo 'body=' . substr((string)$r, 0, 160) . "\n";
