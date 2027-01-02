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

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}

$saleTitle      = htmlspecialchars(strip_tags($data['sale_title']      ?? 'My Garage Sale'));
$saleDate       = htmlspecialchars(strip_tags($data['sale_date']       ?? ''));
$moneyPurpose   = htmlspecialchars(strip_tags($data['money_purpose']   ?? ''));
$totalEarned    = htmlspecialchars(strip_tags($data['total_earned']    ?? '0.00'));
$moneyGoal      = htmlspecialchars(strip_tags($data['money_goal']      ?? ''));
$goalProgress   = (int)($data['goal_progress'] ?? 0);
$totalItems     = (int)($data['total_items']   ?? 0);
$garageSaleItems= (int)($data['garage_sale_items'] ?? 0);
$onlineItems    = (int)($data['online_items']  ?? 0);
$donateItems    = (int)($data['donate_items']  ?? 0);
$totalTx        = (int)($data['total_transactions'] ?? 0);
$donate         = htmlspecialchars(strip_tags($data['leftovers_donate']      ?? ''));
$sellOnline     = htmlspecialchars(strip_tags($data['leftovers_sell_online'] ?? ''));
$keep           = htmlspecialchars(strip_tags($data['leftovers_keep']        ?? ''));
$trash          = htmlspecialchars(strip_tags($data['leftovers_trash']       ?? ''));
$lessons        = htmlspecialchars(strip_tags($data['lessons_learned']       ?? ''));

// ── Add to Reach ──────────────────────────────────────────────────────────────
require_once __DIR__ . '/includes/reach.php';
mnc_reach_add($email, 'garage-sale', '', 'Garage Sale Planner summary');

// ── Build email HTML ──────────────────────────────────────────────────────────
$saleDateFmt = $saleDate ? date('F j, Y', strtotime($saleDate)) : '';
$goalRow     = $moneyGoal ? '
  <tr>
    <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;">
      <span style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;">Goal</span>
    </td>
    <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;text-align:right;">
      <span style="font-family:Arial,sans-serif;font-size:15px;font-weight:700;color:#1c1c1c;">$' . $moneyGoal . ' (' . $goalProgress . '% reached)</span>
    </td>
  </tr>' : '';

function wrapRow($label, $value) {
    if (!$value) return '';
    return '
  <tr>
    <td colspan="2" style="padding:12px 0;border-bottom:1px solid #BFE8F3;">
      <div style="font-family:Arial,sans-serif;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;margin-bottom:4px;">' . $label . '</div>
      <div style="font-family:Arial,sans-serif;font-size:14px;color:#1c1c1c;line-height:1.6;">' . nl2br($value) . '</div>
    </td>
  </tr>';
}

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#FCFCFA;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#FCFCFA;padding:40px 0;">
    <tr><td align="center">
      <table width="580" cellpadding="0" cellspacing="0" style="background:#FFFFFF;max-width:580px;width:100%;border:1px solid #BFE8F3;">

        <!-- Header -->
        <tr><td style="background:#FFF1ED;padding:22px 40px;text-align:center;border-bottom:3px solid #F49B8F;"><img src="https://mynestchapter.com/assets/images/email/my-nest-chapter-logo-2027.jpg" width="240" alt="My Nest Chapter" style="display:inline-block;width:240px;max-width:100%;height:auto;"></td></tr>

        <!-- Hero -->
        <tr><td style="padding:40px 40px 28px;">
          <p style="font-family:Georgia,serif;font-size:24px;font-weight:bold;color:#1c1c1c;margin:0 0 6px;">' . $saleTitle . '</p>
          ' . ($saleDateFmt ? '<p style="font-family:Arial,sans-serif;font-size:13px;color:#1c1c1c;margin:0 0 28px;">' . $saleDateFmt . '</p>' : '') . '
          <p style="font-family:Arial,sans-serif;font-size:15px;color:#1c1c1c;line-height:1.7;margin:0 0 28px;">Here&rsquo;s a record of your sale: what you earned, where things went, and what you learned. Keep this somewhere you can find it.</p>
        </td></tr>

        <!-- Numbers -->
        <tr><td style="padding:0 40px 28px;">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;">
                <span style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;">Total earned</span>
              </td>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;text-align:right;">
                <span style="font-family:Georgia,serif;font-size:22px;font-weight:bold;color:#1c1c1c;">$' . $totalEarned . '</span>
              </td>
            </tr>
            ' . $goalRow . '
            <tr>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;">
                <span style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;">Items</span>
              </td>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;text-align:right;">
                <span style="font-family:Arial,sans-serif;font-size:15px;font-weight:700;color:#1c1c1c;">' . $totalItems . ' total &nbsp;&middot;&nbsp; ' . $garageSaleItems . ' for sale &nbsp;&middot;&nbsp; ' . $onlineItems . ' online &nbsp;&middot;&nbsp; ' . $donateItems . ' donated</span>
              </td>
            </tr>
            <tr>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;">
                <span style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;">Transactions</span>
              </td>
              <td style="padding:10px 0;border-bottom:1px solid #BFE8F3;text-align:right;">
                <span style="font-family:Arial,sans-serif;font-size:15px;font-weight:700;color:#1c1c1c;">' . $totalTx . '</span>
              </td>
            </tr>
          </table>
        </td></tr>

        <!-- Leftovers + Lessons -->
        <tr><td style="padding:0 40px 28px;">
          <p style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#1c1c1c;margin:0 0 12px;">What Happens Next</p>
          <table width="100%" cellpadding="0" cellspacing="0">
            ' . wrapRow('Donating', $donate) . '
            ' . wrapRow('Selling online', $sellOnline) . '
            ' . wrapRow('Keeping', $keep) . '
            ' . wrapRow('Tossing', $trash) . '
            ' . wrapRow('Lessons learned', $lessons) . '
          </table>
        </td></tr>

        <!-- Purpose -->
        ' . ($moneyPurpose ? '
        <tr><td style="padding:0 40px 28px;">
          <div style="background:#BFE8F3;padding:20px 24px;">
            <p style="font-family:Arial,sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1c1c1c;margin:0 0 6px;">What the money is for</p>
            <p style="font-family:Arial,sans-serif;font-size:15px;color:#1c1c1c;line-height:1.6;margin:0;">' . $moneyPurpose . '</p>
          </div>
        </td></tr>' : '') . '

        <!-- Sign off -->
        <tr><td style="padding:0 40px 40px;">
          <p style="font-family:Arial,sans-serif;font-size:15px;color:#1c1c1c;line-height:1.7;margin:0 0 8px;">Every item sorted, priced and moved out the door. Here&rsquo;s to your next chapter.</p>
          <p style="font-family:Arial,sans-serif;font-size:14px;color:#1c1c1c;margin:0;">Cece</p>
        </td></tr>

        <!-- Footer -->
        <tr><td style="padding:20px 40px;border-top:1px solid #BFE8F3;">
          <p style="margin:0;font-family:Arial,sans-serif;font-size:12px;color:#1c1c1c;line-height:1.6;">
            You\'re receiving this because you used the Garage Sale Planner at <a href="https://mynestchapter.com" style="color:#1c1c1c;">mynestchapter.com</a>
          </p>
        </td></tr>

      </table>
    </td></tr>
  </table>
</body></html>';

mail(
    $email,
    'Your sale summary: ' . $saleTitle,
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
