<?php
// The Blog on the website (Dec 2026, was "Articles"): the list (/blog) and each post (/blog/<name>).
// Same look as the Shop pages. The words live in includes/articles-data.php.
require __DIR__ . '/includes/articles-data.php';
require __DIR__ . '/includes/shop-data.php'; // the product card under each post

$site = 'https://mynestchapter.com';
$hub  = 'https://hub.mynestchapter.com/';
$slug = isset($_GET['a']) && is_string($_GET['a']) ? $_GET['a'] : '';
$a    = $articles[$slug] ?? null;
if ($slug !== '' && !$a) { header('Location: /blog', true, 301); exit; }

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function nice_date($d) { return date('F j, Y', strtotime($d)); }
$img = '/assets/images/';

if ($a) {
  $url   = "$site/blog/$slug";
  $title = $a['seo_title'] . ' | My Nest Chapter';
  $desc  = $a['desc'];
  $share = $site . $img . $a['image'];
  $ld = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'Article', 'headline' => $a['seo_title'], 'description' => $a['desc'], 'image' => $share,
     'datePublished' => $a['date'], 'dateModified' => $a['date'], 'mainEntityOfPage' => $url,
     'author' => ['@type' => 'Person', 'name' => 'Cece', 'url' => "$site/#about"],
     'publisher' => ['@type' => 'Organization', 'name' => 'My Nest Chapter', 'url' => "$site/"]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$site/"],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => "$site/blog"],
      ['@type' => 'ListItem', 'position' => 3, 'name' => $a['seo_title'], 'item' => $url]]],
  ]];
} else {
  $url   = "$site/blog";
  $title = 'Empty Nest Blog for Single & Solo Moms | My Nest Chapter';
  $desc  = 'What I tried in my own next chapter after my kids moved out, written down for single and solo moms in the empty nest. From Cece.';
  $share = "$site/assets/images/share-my-nest-chapter-2027.jpg";
  $items = []; $n = 0;
  foreach ($articles as $k => $x) $items[] = ['@type' => 'ListItem', 'position' => ++$n, 'url' => "$site/blog/$k", 'name' => $x['seo_title']];
  $ld = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Blog', 'itemListElement' => $items];
}
?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="<?= e($a ? $a['seo_title'] : 'The My Nest Chapter Blog') ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($share) ?>">
<meta property="og:type" content="<?= $a ? 'article' : 'website' ?>">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg?v=2027">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2027">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<link rel="stylesheet" href="/assets/css/homepage.css?v=15">
<link rel="stylesheet" href="/assets/css/shop.css?v=5">
<link rel="stylesheet" href="/assets/css/articles.css?v=2">
<script src="/assets/js/home.js?v=20261225b" defer></script>
<!-- Visit counts (Umami): no cookies. Named on the Privacy page. -->
<script defer src="https://cloud.umami.is/script.js" data-website-id="035bea77-146e-4093-99c3-b75c4420ad9b" data-domains="mynestchapter.com"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php $navCurrent = 'blog'; $navHub = $hub; require __DIR__ . '/includes/site-nav.php'; ?>

<main id="main">
<?php if (!$a): ?>

  <section class="s-head">
    <div class="wrap">
      <h1>Blog</h1>
      <p>What I tried in my own next chapter after my kids moved out, written down for the moms who are where I was.</p>
    </div>
  </section>
  <section class="a-list" aria-label="All blog posts">
    <div class="wrap">
      <ul class="a-cards">
      <?php foreach ($articles as $k => $x): ?>
        <li><a class="a-card" href="/blog/<?= e($k) ?>">
          <img src="<?= $img . e($x['image']) ?>" alt="" width="<?= (int)$x['image_w'] ?>" height="<?= (int)$x['image_h'] ?>" loading="lazy">
          <span class="a-card-txt">
            <h2><?= e($x['title']) ?></h2>
            <p><?= e($x['dek']) ?></p>
            <span class="a-card-go">Read it <span aria-hidden="true">&rarr;</span></span>
          </span>
        </a></li>
      <?php endforeach; ?>
      </ul>
    </div>
  </section>

<?php else: ?>

  <article class="a-item">
    <div class="wrap">
      <p class="s-back"><a href="/blog"><span aria-hidden="true">&larr;</span> All blog posts</a></p>
      <header class="a-head">
        <h1><?= e($a['title']) ?></h1>
        <p class="a-dek"><?= e($a['dek']) ?></p>
        <p class="a-by">By Cece</p><?php /* Dates are hidden on purpose (Cece, Dec 23 2026); Google still gets them from the page data above. */ ?>
      </header>
      <figure class="a-hero">
        <img src="<?= $img . e($a['image']) ?>" alt="<?= e($a['image_alt']) ?>" width="<?= (int)$a['image_w'] ?>" height="<?= (int)$a['image_h'] ?>">
      </figure>
      <div class="a-body">
        <?= $a['body'] ?>
        <p class="script a-sign">Cece</p>
      </div>

      <aside class="a-freebie" aria-labelledby="free-h">
        <p class="a-free-tag">Free</p>
        <h2 id="free-h"><?= e($a['freebie']) ?></h2>
        <p><?= e($a['freebie_note']) ?></p>
        <a class="btn" href="<?= e($a['hub_link']) ?>" data-umami-event="Article freebie click">Get it in the free Hub <span aria-hidden="true">&rarr;</span></a>
        <p class="a-free-note">Free to join. No card needed.</p>
      </aside>

      <?php $shop = array_intersect_key($products, array_flip($a['shop'] ?? [])); if ($shop): ?>
      <section class="a-shop" aria-labelledby="shop-h">
        <h2 id="shop-h">From my Shop</h2>
        <ul class="s-grid">
        <?php foreach ($shop as $k => $x): ?>
          <li><a class="s-card" href="/shop/<?= e($k) ?>" data-umami-event="Article product click" data-umami-event-product="<?= e($k) ?>">
            <img src="<?= $img ?>shop/<?= e($k) ?>.webp?v=12" alt="" width="800" height="450" loading="lazy">
            <span class="s-card-txt">
              <h3><?= e($x['title']) ?></h3>
              <p><?= e($x['moment']) ?></p>
              <span class="s-card-go"><b><?= e($x['label']) ?></b> <span>Look inside <span aria-hidden="true">&rarr;</span></span></span>
            </span>
          </a></li>
        <?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>
    </div>
  </article>

<?php endif; ?>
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
