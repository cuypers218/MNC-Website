<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

require_once __DIR__ . '/includes/config.php';

$data      = json_decode(file_get_contents('php://input'), true);
$email     = filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$firstName = trim($data['first_name'] ?? '');
$mood      = trim($data['mood'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}


$moodFiles = [
    'distraction' => 'https://mynestchapter.com/downloads/mnc-coloring-distraction.pdf',
    'unwind'      => 'https://mynestchapter.com/downloads/mnc-coloring-unwind.pdf',
    'coloring'    => 'https://mynestchapter.com/downloads/mnc-coloring-coloring.pdf',
];
$downloadUrl = $moodFiles[$mood] ?? 'https://mynestchapter.com/downloads/mnc-coloring-coloring.pdf';

// ── Add to Reach ──────────────────────────────────────────
$moodLabels = [
    'distraction' => 'I need a distraction',
    'unwind'      => 'I want to unwind',
    'coloring'    => 'I feel like coloring',
];
$moodLabel = $moodLabels[$mood] ?? $mood;

require_once __DIR__ . '/includes/reach.php';
require_once __DIR__ . '/includes/email-template.php';
mnc_reach_add($email, 'coloring', (string)$firstName, 'Coloring widget, mood: ' . $moodLabel);

// ── Send email ────────────────────────────────────────────
$greeting = $firstName ? "Hi $firstName," : "Hi,";

$html = mnc_email_wrapper('
          <p>' . $greeting . '</p>
          <p style="margin-top:16px;">Your coloring page is here.</p>
          <p style="margin-top:16px;">A few quiet minutes for you.</p>
          ' . mnc_email_button($downloadUrl, 'Download your coloring page') . mnc_email_sign() . '
          <p style="font-size:14px;margin-top:8px;font-style:italic;">P.S. If the quiet house gets loud again, come back and pick a different mood anytime.</p>',
    'You\'re receiving this because you picked up a free coloring page at <a href="https://mynestchapter.com" style="color:#1c1c1c;">mynestchapter.com</a>');

mail(
    $email,
    'Your coloring page is here',
    $html,
    implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: Cece at My Nest Chapter <cece@mynestchapter.com>',
        'Reply-To: cece@mynestchapter.com',
    ])
);

http_response_code(200);
echo json_encode(['success' => true]);
