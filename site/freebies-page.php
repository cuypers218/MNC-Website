<?php
// Freebies on the website (Dec 2026): every free thing Cece made, in one place, so Google and
// Pinterest can find them. The quiz, Someday List and coloring pages open right here; the
// rest lives in the free Hub. Cards show the cover, what it is, what she gets and how to use it.
$site = 'https://mynestchapter.com';
$hub  = 'https://hub.mynestchapter.com/';
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
require __DIR__ . '/includes/freebies-data.php';
require __DIR__ . '/includes/tags.php';
$url = "$site/freebies";
$title = 'Free Empty Nest Printables, Quiz & Coloring | My Nest Chapter';
$desc = 'Free things I made for single and solo moms in the empty nest: my ebook, the 6pm Cheat Sheet, a quiz, coloring pages, stickers and a Someday List.';
$items = []; $n = 0;
foreach ($free as $f) $items[] = ['@type' => 'ListItem', 'position' => ++$n, 'name' => $f[1], 'url' => "$site/freebies/{$f[0]}"];
$ld = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Freebies', 'itemListElement' => $items];
?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="Freebies from My Nest Chapter">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($site) ?>/assets/images/freebies/nester-quiz.jpg">
<meta property="og:type" content="website">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg?v=2027">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2027">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<link rel="stylesheet" href="/assets/css/homepage.css?v=15">
<link rel="stylesheet" href="/assets/css/shop.css?v=10">
<script src="/assets/js/home.js?v=20261225b" defer></script>
<!-- Visit counts (Umami): no cookies. Named on the Privacy page. -->
<script defer src="https://cloud.umami.is/script.js" data-website-id="035bea77-146e-4093-99c3-b75c4420ad9b" data-domains="mynestchapter.com"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php $navCurrent = 'freebies'; $navHub = $hub; require __DIR__ . '/includes/site-nav.php'; ?>
<main id="main">
  <section class="s-head">
    <div class="wrap">
      <h1>Freebies</h1>
      <p>Free things I made for this chapter. Take what you like. Each one says what it is and how you can use it.</p>
    </div>
  </section>
  <section class="s-list" aria-label="Free things">
    <div class="wrap">
      <ul class="s-grid">
      <?php foreach ($free as [$img, $t]): $d = $free_detail[$img]; ?>
        <li><a class="s-card" href="/freebies/<?= e($img) ?>">
          <span class="s-pic">
            <img src="/assets/images/freebies/covers/<?= e($img) ?>.webp" alt="" width="800" height="1000" loading="lazy">
            <?php tags($d); ?>
          </span>
          <span class="s-card-txt">
            <h2><?= e($t) ?></h2>
            <p><b>What you get:</b> <?= e($d['what']) ?></p>
            <p><b>How to use it:</b> <?= e($d['how']) ?></p>
            <span class="s-card-go"><b>Free</b> <span>Look inside <span aria-hidden="true">&rarr;</span></span></span>
          </span>
        </a></li>
      <?php endforeach; ?>
      </ul>
      <aside class="f-more">
        <h2>Freebies are only part of it.</h2>
        <p>Join the free Hub and you get all of this too:</p>
        <ul class="f-list">
          <li><b>A whole calendar</b> for your weekends and the days that matter to you.</li>
          <li><b>My Notebook</b> for your to-dos, shopping lists and notes. You can print it too.</li>
          <li><b>A journal</b> to write out whatever is on your mind.</li>
          <li><b>My Possibilities</b>, a place for everything you want to try.</li>
          <li><b>The Living Room</b>, where you can talk with women in this same chapter.</li>
          <li><b>Exclusive freebies</b> for members, with new ones every month.</li>
        </ul>
        <a class="btn" href="<?= e($u('freebies-join')) ?>" data-umami-event="Join the Hub click">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
        <p class="f-fine">Joining is free. No card needed.</p>
      </aside>
    </div>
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
