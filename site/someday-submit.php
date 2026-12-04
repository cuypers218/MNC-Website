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
mnc_reach_add($email, 'someday-list', '', 'Someday List Builder');

// ── Build list HTML ───────────────────────────────────────
$listRows = '';
foreach (array_values($items) as $i => $item) {
    $listRows .= '<tr><td style="padding:10px 0;border-bottom:1px solid #D9ECEF;font-family:Arial,sans-serif;font-size:15px;color:#1E2F33;line-height:1.5;">'
        . '<span style="font-family:Georgia,serif;color:#1F6F78;font-weight:bold;margin-right:12px;">' . ($i + 1) . '.</span>'
        . htmlspecialchars($item)
        . '</td></tr>';
}

$count = count($items);
$plural = $count === 1 ? 'someday' : 'somedays';

// ── Send email ────────────────────────────────────────────
$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#FAFAFA;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#FAFAFA;padding:40px 0;">
    <tr><td align="center">
      <table width="580" cellpadding="0" cellspacing="0" style="background:#FFFFFF;max-width:580px;width:100%;border:1px solid #D9ECEF;">
        <tr><td style="background:#1E2F33;padding:24px 40px;">
          <p style="margin:0;font-family:Arial,sans-serif;font-weight:800;font-size:11px;letter-spacing:3px;text-transform:uppercase;color:#EAF7FA;">MY NEST CHAPTER</p>
        </td></tr>
        <tr><td style="padding:40px;">
          <p style="font-family:Georgia,serif;font-size:22px;font-weight:bold;color:#1E2F33;margin:0 0 8px;">Your Someday List</p>
          <p style="font-family:Arial,sans-serif;font-size:14px;color:#46585C;margin:0 0 32px;">' . $count . ' ' . $plural . ', written down and real now.</p>
          <table width="100%" cellpadding="0" cellspacing="0">
            ' . $listRows . '
          </table>
          <p style="font-family:Arial,sans-serif;font-size:15px;color:#1E2F33;line-height:1.7;margin:32px 0 8px;">Now that they\'re written down, the Someday Companion is one way to look at them, one item at a time. No pressure to do everything. It\'s a way to figure out where to start.</p>
          <p style="margin:0 0 32px;">
            <a href="https://hub.mynestchapter.com/#/shop/someday-companion"
               style="font-family:Arial,sans-serif;font-weight:800;font-size:14px;text-transform:uppercase;letter-spacing:1px;color:#1F6F78;text-decoration:none;border-bottom:2px solid #1F6F78;padding-bottom:2px;">
              See the Someday Companion &rarr;
            </a>
          </p>
          <p style="font-family:Arial,sans-serif;font-size:14px;color:#46585C;margin:0;">Cece</p>
        </td></tr>
        <tr><td style="padding:20px 40px;border-top:1px solid #D9ECEF;">
          <p style="margin:0;font-family:Arial,sans-serif;font-size:12px;color:#46585C;line-height:1.6;">
            You\'re receiving this because you built a Someday List at <a href="https://mynestchapter.com" style="color:#46585C;">mynestchapter.com</a>
          </p>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body></html>';

mail(
    $email,
    'Your Someday List: ' . $count . ' ' . $plural . ' written down',
    $html,
    implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: Cece at My Nest Chapter <hello@mynestchapter.com>',
        'Reply-To: hello@mynestchapter.com',
    ])
);

http_response_code(200);
echo json_encode(['success' => true]);
