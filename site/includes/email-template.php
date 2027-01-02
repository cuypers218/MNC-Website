<?php
/**
 * My Nest Chapter: shared transactional email wrapper.
 * Current palette (matches site/assets/css/style.css tokens):
 *   Ink        #1E2F33  header band, body text
 *   Soft Sky   #EAF7FA  page background, text on dark
 *   (Fresh Horizon palette, Nov 2026)
 *   Deep Teal  #1F6F78  links, buttons, accents
 *   Line       #D9ECEF  hairline borders
 *   Ink Soft   #46585C  footer and small text
 * Email clients don't reliably load web fonts, so font-family strings
 * here are just DM Sans/Georgia-with-fallback for the rare client that
 * does render them — the real fix this file makes is color, not font.
 */

function mnc_email_wrapper(string $bodyHtml, string $footerNote = ''): string {
    // Dec 2026: Cece's logo on top, white card, charcoal text, Deep Teal round buttons (same as the quiz email).
    $footer = $footerNote !== ''
        ? $footerNote
        : 'You\'re receiving this because you signed up at <a href="https://mynestchapter.com" style="color:#1c1c1c;">mynestchapter.com</a>';

    return '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#FCFCFA;font-family:Montserrat,Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#FCFCFA;padding:40px 0;">
    <tr><td align="center">
      <table width="580" cellpadding="0" cellspacing="0" style="background:#FFFFFF;max-width:580px;width:100%;border:1px solid #BFE8F3;border-radius:16px;overflow:hidden;">
        <tr>
          <td style="background:#FFF1ED;padding:22px 40px;text-align:center;border-bottom:3px solid #F49B8F;">
            <img src="https://mynestchapter.com/assets/images/email/my-nest-chapter-logo-2027.jpg" width="240" alt="My Nest Chapter" style="display:inline-block;width:240px;max-width:100%;height:auto;">
          </td>
        </tr>
        <tr>
          <td style="padding:36px 40px;color:#1c1c1c;font-size:16px;line-height:1.7;font-family:Montserrat,Arial,sans-serif;">
            ' . $bodyHtml . '
          </td>
        </tr>
        <tr>
          <td style="padding:18px 40px;background:#EAF7FA;border-top:1px solid #BFE8F3;">
            <p style="margin:0;font-family:Montserrat,Arial,sans-serif;font-size:12px;color:#1c1c1c;line-height:1.6;">' . $footer . '</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>';
}

function mnc_email_button(string $url, string $label): string {
    return '<p style="text-align:center;margin:28px 0;">
  <a href="' . htmlspecialchars($url) . '"
     style="background:#1F6F78;color:#ffffff;font-family:Montserrat,Arial,sans-serif;font-weight:700;font-size:16px;text-decoration:none;padding:14px 30px;border-radius:999px;display:inline-block;">
    ' . htmlspecialchars($label) . '
  </a>
</p>';
}

/** Cece's handwritten-style sign-off. */
function mnc_email_sign(): string {
    return '<p style="font-family:Caveat,cursive;font-size:28px;margin:8px 0 0;">Cece</p>';
}

function mnc_send_email(string $to, string $subject, string $bodyHtml, string $footerNote = ''): bool {
    $html = mnc_email_wrapper($bodyHtml, $footerNote);
    $headers = implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: Cece at My Nest Chapter <cece@mynestchapter.com>',
        'Reply-To: cece@mynestchapter.com',
        'X-Mailer: PHP/' . phpversion(),
    ]);
    return mail($to, $subject, $html, $headers);
}
