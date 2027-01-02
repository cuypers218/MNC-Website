<?php
// One page for each freebie (/freebies/<name>): title, who it's for, what's inside.
$site = 'https://mynestchapter.com';
$hub  = 'https://hub.mynestchapter.com/';
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
require __DIR__ . '/includes/freebies-data.php';
require __DIR__ . '/includes/tags.php';
$slug = isset($_GET['item']) && is_string($_GET['item']) ? $_GET['item'] : '';
$f = null; foreach ($free as $row) if ($row[0] === $slug) $f = $row;
if (!$f || !isset($free_detail[$slug])) { header('Location: /freebies', true, 302); exit; }
[$img, $t, $kind, $body, $cta, $href] = $f;
$d = $free_detail[$slug];
$url = "$site/freebies/$slug";
$title = $d['seo_title'];
$desc = $d['seo_desc'];
?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="<?= e($t) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($site) ?>/assets/images/freebies/<?= e($img) ?>.jpg">
<meta property="og:type" content="website">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg?v=2027">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2027">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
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
  <article class="s-item">
    <div class="wrap">
      <p class="s-back"><a href="/freebies"><span aria-hidden="true">&larr;</span> Back to Freebies</a></p>
      <div class="s-top">
        <div class="s-art s-art-cover">
          <img src="/assets/images/freebies/covers/<?= e($img) ?>.webp" alt="" width="800" height="1000">
        </div>
        <div class="s-buy">
          <h1><?= e($t) ?></h1>
          <p class="s-moment"><?= e($body) ?></p>
          <p class="s-price"><b>Free</b></p>
          <?php tags($d); ?>
          <p class="s-for"><b>What you get:</b> <?= e($d['what']) ?></p>
          <p class="s-for"><b>How to use it:</b> <?= e($d['how']) ?></p>
          <p class="s-for"><b>Who it&rsquo;s for:</b> <?= e($d['for']) ?></p>
          <a class="btn" href="<?= e($href) ?>" data-umami-event="Freebie click: <?= e($t) ?>"><?= e($cta) ?> <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
      <div class="s-two">
        <section class="s-inside" aria-labelledby="in-h">
          <h2 id="in-h">What&rsquo;s inside</h2>
          <ul><?php foreach ($d['inside'] as $line): ?><li><?= e($line) ?></li><?php endforeach; ?></ul>
        </section>
      </div>
    </div>
  </article>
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
