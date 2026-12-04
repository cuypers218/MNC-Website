<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success' => false]); exit; }

require_once __DIR__ . '/includes/config.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
$summary = trim($data['summary'] ?? '');
$weekLabel = trim($data['week_label'] ?? 'This week');

if (!$email) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid email']);
    exit;
}

// ── SEND EMAIL ────────────────────────────────────────────────
$subject = 'Your week plan from My Nest Chapter';
$headers  = "From: My Nest Chapter <hello@mynestchapter.com>\r\n";
$headers .= "Reply-To: hello@mynestchapter.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

$body  = "Hi,\n\n";
$body .= "Here's your meal plan for the week of " . $weekLabel . ".\n\n";
$body .= "────────────────────────\n\n";
$body .= $summary . "\n\n";
$body .= "────────────────────────\n\n";
$body .= "Come back anytime to update your plan or build your grocery list.\n\n";
$body .= "Cece at My Nest Chapter\n";
$body .= "mynestchapter.com\n";

mail($email, $subject, $body, $headers);

// ── ADD TO REACH ──────────────────────────────────────────────
require_once __DIR__ . '/includes/reach.php';
mnc_reach_add($email, 'cooking', '', 'Cooking for One week plan');

echo json_encode(['success' => true]);
