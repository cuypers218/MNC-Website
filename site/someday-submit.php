<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

require_once __DIR__ . '/includes/config.php';

$data  = json_decode(file_get_contents('php://input'), true);
$email = filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$items = $data['items'] ?? [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}

$items = array_filter(array_map('strip_tags', $items));

// ── Add to Reach ──────────────────────────────────────────
require_once __DIR__ . '/includes/reach.php';
require_once __DIR__ . '/includes/email-template.php';
mnc_reach_add($email, 'someday-list', '', 'Someday List Builder');

// ── Build list HTML ───────────────────────────────────────
$listRows = '';
foreach (array_values($items) as $i => $item) {
    $listRows .= '<tr><td style="padding:10px 0;border-bottom:1px solid #D9ECEF;font-family:Arial,sans-serif;font-size:15px;color:#1c1c1c;line-height:1.5;">'
        . '<span style="font-family:Georgia,serif;color:#1F6F78;font-weight:bold;margin-right:12px;">' . ($i + 1) . '.</span>'
        . htmlspecialchars($item)
        . '</td></tr>';
}

$count = count($items);
$plural = $count === 1 ? 'someday' : 'somedays';

// ── Send email ────────────────────────────────────────────
$html = mnc_email_wrapper('
          <p style="font-family:Georgia,serif;font-size:24px;font-weight:bold;margin:0 0 8px;">Your Someday List</p>
          <p style="margin:0 0 28px;">' . $count . ' ' . $plural . ', written down and real now.</p>
          <table width="100%" cellpadding="0" cellspacing="0">
            ' . $listRows . '
          </table>
          <p style="margin:32px 0 8px;">Now that they\'re written down, the Someday Companion is one way to look at them, one item at a time. No pressure to do everything. It\'s a way to figure out where to start.</p>
          ' . mnc_email_button('https://hub.mynestchapter.com/#/shop/someday-companion', 'See the Someday Companion') . mnc_email_sign(),
    'You\'re receiving this because you built a Someday List at <a href="https://mynestchapter.com" style="color:#1c1c1c;">mynestchapter.com</a>');

mail(
    $email,
    'Your Someday List: ' . $count . ' ' . $plural . ' written down',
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
