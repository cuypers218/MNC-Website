<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$data      = json_decode(file_get_contents('php://input'), true);
$email     = filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$result    = trim($data['result'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}

if (!in_array($result, ['nester', 'busyer', 'wonderer'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid result type']);
    exit;
}

// ── Add to Reach, tagged with the quiz result ──────────────
require_once __DIR__ . '/includes/reach.php';
mnc_reach_add($email, 'quiz-' . $result, '', 'Nester quiz result: ' . $result);

// ── Save result to local DB if user account exists ───────
try {
    $db = getDB();
    $stmt = $db->prepare('UPDATE users SET quiz_result = ? WHERE email = ?');
    $stmt->execute([$result, $email]);
} catch (Exception $e) {
    error_log('quiz_result save failed: ' . $e->getMessage());
}

// ── Email content per result ──────────────────────────────
$emails = [
    'nester' => [
        'subject' => "Your quiz result: The Nester",
        'body'    => '
<p>The extra plates. The juice boxes. The room that hasn\'t changed since move-in day.</p>
<p>I see you.</p>
<p>I made something for exactly where you are. One page, yours to keep.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://mynestchapter.com/downloads/freebie_the_nester.pdf"
     style="background:#1F6F78;color:#ffffff;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:14px 30px;border-radius:999px;display:inline-block;">
    Get your free guide
  </a>
</p>
<p>When you\'re ready for more, the workbook is where I started figuring things out. Every page written for a mom who did this alone.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://hub.mynestchapter.com/#/shop/workbook"
     style="background:#ffffff;color:#1c1c1c;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:12px 28px;border:2px solid #1F6F78;border-radius:999px;display:inline-block;">
    See the workbook
  </a>
</p>
<p style="font-family:Caveat,cursive;font-size:28px;margin:8px 0 0;">Cece</p>
',
    ],
    'busyer' => [
        'subject' => "Your quiz result: The Busy-er",
        'body'    => '
<p>Calendar full. Coffee cold. Completely fine.</p>
<p>I made something for the five minutes between things. One page, yours to keep.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://mynestchapter.com/downloads/freebie_the_busyer.pdf"
     style="background:#1F6F78;color:#ffffff;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:14px 30px;border-radius:999px;display:inline-block;">
    Get your free guide
  </a>
</p>
<p>When you\'re ready to look at what\'s underneath all the busy, the workbook is where I started. Written for a mom who did this alone.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://hub.mynestchapter.com/#/shop/workbook"
     style="background:#ffffff;color:#1c1c1c;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:12px 28px;border:2px solid #1F6F78;border-radius:999px;display:inline-block;">
    See the workbook
  </a>
</p>
<p style="font-family:Caveat,cursive;font-size:28px;margin:8px 0 0;">Cece</p>
<p style="color:#1c1c1c;font-size:14px;font-style:italic;">P.S. The quiet will wait. It\'s very patient.</p>
',
    ],
    'wonderer' => [
        'subject' => "Your quiz result: The Wonderer",
        'body'    => '
<p>Questions you haven\'t let yourself ask in a while. A someday list that\'s been sitting in your head. A thrift shop across town you\'ve never been in.</p>
<p>I made something for right where you are. One page, yours to keep.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://mynestchapter.com/downloads/freebie_the_wonderer.pdf"
     style="background:#1F6F78;color:#ffffff;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:14px 30px;border-radius:999px;display:inline-block;">
    Get your free guide
  </a>
</p>
<p>If you want to go further, the workbook is where I figured out what came next. Every page written for a mom who did this alone.</p>
<p style="text-align:center;margin:28px 0;">
  <a href="https://hub.mynestchapter.com/#/shop/workbook"
     style="background:#ffffff;color:#1c1c1c;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:12px 28px;border:2px solid #1F6F78;border-radius:999px;display:inline-block;">
    See the workbook
  </a>
</p>
<p style="font-family:Caveat,cursive;font-size:28px;margin:8px 0 0;">Cece</p>
<p style="color:#1c1c1c;font-size:14px;font-style:italic;">P.S. Go to the thrift shop.</p>
',
    ],
];

$emailData = $emails[$result];

// ── Send direct email ─────────────────────────────────────
$html = '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#FCFCFA;font-family:Montserrat,Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#FCFCFA;padding:40px 0;">
    <tr><td align="center">
      <table width="580" cellpadding="0" cellspacing="0" style="background:#ffffff;max-width:580px;width:100%;border:1px solid #BFE8F3;border-radius:16px;overflow:hidden;">
        <tr>
          <td style="background:#FFF1ED;padding:22px 40px;text-align:center;border-bottom:3px solid #F49B8F;">
            <img src="https://mynestchapter.com/assets/images/email/my-nest-chapter-logo-2027.jpg" width="240" alt="My Nest Chapter" style="display:inline-block;width:240px;max-width:100%;height:auto;">
          </td>
        </tr>
        <tr>
          <td style="padding:36px 40px;color:#1c1c1c;font-size:16px;line-height:1.7;">
            ' . $emailData['body'] . '
          </td>
        </tr>
        <tr>
          <td style="padding:18px 40px;background:#EAF7FA;border-top:1px solid #BFE8F3;">
            <p style="margin:0;font-family:Montserrat,Arial,sans-serif;font-size:12px;color:#1c1c1c;line-height:1.6;">
              You\'re receiving this because you took the What Kind of Empty Nester Are You? quiz at <a href="https://mynestchapter.com" style="color:#1c1c1c;">mynestchapter.com</a>
            </p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>';

$to      = $email;
$subject = $emailData['subject'];
$from    = 'Cece at My Nest Chapter <cece@mynestchapter.com>';
$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: ' . $from,
    'Reply-To: cece@mynestchapter.com',
    'X-Mailer: PHP/' . phpversion(),
]);

$sent = mail($to, $subject, $html, $headers);

http_response_code(200);
echo json_encode(['success' => true, 'email_sent' => $sent]);
