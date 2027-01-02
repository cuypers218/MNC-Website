<?php
// Reader page for the Now What? paperback (Dec 2026). The QR code on page 144 of the Amazon
// book opens this address, so never change or remove it. The word is printed in the book.
// No email is asked for: Amazon does not want book links that lead to forms collecting one.
// The PDF sits in includes/, which .htaccess blocks from being opened directly.
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
// This repo is public: only a fingerprint of the word is here, and the PDF is NOT in git.
// The PDF was uploaded straight to the web host at includes/reader/.
const READER_WORD_HASH = '8f398886c326b5f8f07b20ac250c87de6723e062474465273fe1524f2b9092fa';
// Stored in two pieces (upload size limit) and joined here.
$parts = [__DIR__ . '/includes/reader/now-what-workbook-digital.part0.pdf', __DIR__ . '/includes/reader/now-what-workbook-digital.part1.pdf'];
$given = $_POST['word'] ?? $_GET['word'] ?? '';
$given = is_string($given) ? strtolower(preg_replace('/[^a-z]/i', '', $given)) : '';
$open = hash_equals(READER_WORD_HASH, hash('sha256', $given));
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
if ($open && isset($_GET['download']) && is_file($parts[0]) && is_file($parts[1])) {
  while (ob_get_level()) ob_end_clean();
  header('Content-Type: application/pdf');
  header('Content-Disposition: attachment; filename="Now-What-Workbook-Digital.pdf"');
  header('Content-Length: ' . (filesize($parts[0]) + filesize($parts[1])));
  foreach ($parts as $part) readfile($part);
  exit;
}
$missed = !$open && $_SERVER['REQUEST_METHOD'] === 'POST';
$hub = 'https://hub.mynestchapter.com/';
?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Your digital Now What? workbook | My Nest Chapter</title>
<meta name="robots" content="noindex">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg?v=2027">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2027">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/homepage.css?v=15">
<link rel="stylesheet" href="/assets/css/shop.css?v=5">
<style>
.r-box{max-width:560px;margin:0 auto;padding:48px 0 88px}
.r-box label{display:block;font-weight:600;font-size:1.15rem;margin:0 0 10px}
.r-row{display:flex;flex-wrap:wrap;gap:12px}
.r-row input{flex:1 1 220px;min-width:0;min-height:52px;padding:10px 20px;font:inherit;font-size:1.1rem;color:var(--ink);background:#fff;border:2px solid #8a7a7e;border-radius:999px}
.r-row input:focus-visible{outline:3px solid var(--btn);outline-offset:2px}
.r-row .btn,.r-get{border:0;cursor:pointer;justify-content:center}
.r-get{font-size:1.1rem;padding:18px 34px}
.r-hint{margin:14px 0 0;color:var(--ink)}
.r-miss{margin:0 0 18px;padding:14px 18px;border-radius:14px;background:#FFF1ED;color:var(--ink);font-weight:600}
.r-steps{margin:32px 0 0;padding:28px 30px 28px 48px;border-radius:18px;background:#FFF1ED;display:grid;gap:12px;color:var(--ink)}
.r-steps li::marker{font-weight:700;color:var(--btn)}
.r-hub{margin:36px 0 0;padding-top:28px;border-top:1px solid #FFE2D1;color:var(--ink)}
@media(max-width:480px){.r-row .btn,.r-get{width:100%}}
</style>
<script src="/assets/js/home.js?v=20261225b" defer></script>
<!-- Visit counts (Umami): no cookies. Named on the Privacy page. -->
<script defer src="https://cloud.umami.is/script.js" data-website-id="035bea77-146e-4093-99c3-b75c4420ad9b" data-domains="mynestchapter.com" data-exclude-search="true"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php $navHub = $hub; require __DIR__ . '/includes/site-nav.php'; ?>
<main id="main">
  <section class="s-head">
    <div class="wrap">
<?php if ($open): ?>
      <h1>Here&rsquo;s your digital copy</h1>
      <p>It&rsquo;s the same Now What? workbook, with boxes you can type in.</p>
<?php else: ?>
      <h1>Would you rather type your answers?</h1>
      <p>You have my Now What? workbook in your hands. This is the digital copy that goes with it.</p>
<?php endif; ?>
    </div>
  </section>
  <section>
    <div class="wrap"><div class="r-box">
<?php if ($open): ?>
      <a class="btn r-get" href="/now-what-book?download=1&amp;word=<?= e($given) ?>" download data-umami-event="Book reader: digital workbook download">Download my workbook</a>
      <ol class="r-steps">
        <li>Save the workbook to your computer, tablet or phone.</li>
        <li>Open it in a PDF reader. The free Adobe Acrobat Reader works well.</li>
        <li>Tap a box and type. Save it before you close it, so your answers are there when you come back.</li>
      </ol>
<?php else: ?>
      <form method="post" action="/now-what-book">
        <?php if ($missed): ?><p class="r-miss" id="miss" role="alert">That word didn&rsquo;t match. It&rsquo;s printed under the square code near the back of your book, on page 144.</p><?php endif; ?>
        <label for="word">Type the word from your book</label>
        <div class="r-row">
          <input id="word" name="word" type="text" required maxlength="40" autocomplete="off" autocapitalize="none" spellcheck="false"<?= $missed ? ' aria-invalid="true" aria-describedby="miss"' : ' aria-describedby="hint"' ?>>
          <button class="btn" type="submit">Open it</button>
        </div>
        <?php if (!$missed): ?><p class="r-hint" id="hint">It&rsquo;s under the square code on page 144.</p><?php endif; ?>
      </form>
<?php endif; ?>
      <p class="r-hub">Trouble opening it? Write to me at <a href="mailto:cece@mynestchapter.com">cece@mynestchapter.com</a>.</p>
    </div></div>
  </section>
</main>
<footer class="foot">
  <div class="wrap foot-in">
    <p class="brand"><img src="/assets/images/logo-stacked.svg?v=2027" width="160" height="80" alt="My Nest Chapter" loading="lazy"></p>
    <p>Solo mom. Empty nest. Now what?</p>
    <p class="fine"><a href="mailto:cece@mynestchapter.com">cece@mynestchapter.com</a><span class="sep" aria-hidden="true">&middot;</span><a href="/shop">Shop</a><span class="sep" aria-hidden="true">&middot;</span><a href="/freebies">Freebies</a><span class="sep" aria-hidden="true">&middot;</span><a href="/blog">Blog</a><span class="sep" aria-hidden="true">&middot;</span><a href="/questions">Questions</a><span class="sep" aria-hidden="true">&middot;</span><a href="/privacy">Privacy</a><span class="sep" aria-hidden="true">&middot;</span><span>&copy; <?= date('Y') ?> My Nest Chapter</span></p>
  </div>
</footer>
</body>
</html>
