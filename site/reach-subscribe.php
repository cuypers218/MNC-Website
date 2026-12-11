<?php
/**
 * Generic Hostinger Reach signup endpoint.
 * Called by: homepage newsletter ("COUNT ME IN"), the Freebies page's
 * 6pm Cheat Sheet gate, and the 6pm Experience widget's email gate.
 * All three were pointing here before this file existed — see CLAUDE.md
 * 2026-09-06 entry.
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/email-template.php';

$data      = json_decode(file_get_contents('php://input'), true);
$email     = filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$firstName = trim($data['first_name'] ?? '');
$segment   = trim($data['segment'] ?? '');
$freebie   = trim($data['freebie'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}

// ── Save locally regardless of what Reach does ─────────────
try {
    $db = getDB();
    $stmt = $db->prepare('INSERT IGNORE INTO email_subscribers (email, first_name, source) VALUES (?, ?, ?)');
    $stmt->execute([$email, $firstName, $freebie !== '' ? $freebie : 'reach-subscribe']);
} catch (Exception $e) {
    error_log('reach-subscribe local save failed: ' . $e->getMessage());
}

// ── Add to Reach ────────────────────────────────────────────
require_once __DIR__ . '/includes/reach.php';
$tagKey = $freebie === '6pm-cheat-sheet' ? '6pm' : (isset(MNC_REACH_TAGS[$freebie]) ? $freebie : 'newsletter');
$note   = $freebie === 'hub-member' ? 'Joined the Hub' : ($freebie !== '' ? 'Freebie: ' . $freebie : 'Newsletter signup');
// Ad labels (utm) from the Hub signup, e.g. "facebook / paid / spring", so Cece
// can see which ad or post brought someone. Letters, numbers and - _ . / only.
$utm = preg_replace('~[^A-Za-z0-9 _./-]~', '', (string)($data['utm'] ?? ''));
if ($utm !== '') $note .= ' | ' . $utm;
$note = mb_substr($note, 0, 75);
mnc_reach_add($email, $tagKey, $firstName, $note);

// ── The 6pm Cheat Sheet email itself is sent by Reach (2026-12-10) ──
// Reach's welcome automation mails it to everyone tagged "6pm Cheat Sheet",
// so this file no longer sends it too (people were getting it twice).

http_response_code(200);
echo json_encode(['success' => true]);
