<?php
// The Shop on the website (Dec 2026): the front (/shop), a page for each category
// (/shop/workbooks and so on, /shop/everything for all of it) and one for each product (/shop/<name>).
// These exist so search engines and AI tools can read what's for sale. Buying happens in the Hub.
require __DIR__ . '/includes/shop-data.php';
require __DIR__ . '/includes/shop-pictures.php';

$site = 'https://mynestchapter.com';
$hub  = 'https://hub.mynestchapter.com/';
$slug = isset($_GET['item']) && is_string($_GET['item']) ? $_GET['item'] : '';
$p    = $products[$slug] ?? null;
if ($slug !== '' && !$p) { header('Location: /shop', true, 301); exit; }
$cat  = isset($_GET['cat']) && is_string($_GET['cat']) ? $_GET['cat'] : '';
$all  = $cat === 'everything';
if ($cat !== '' && !$all && !isset($shop_categories[$cat])) { header('Location: /shop', true, 301); exit; }
// The category a product sits in, for its way back.
$home_cat = '';
foreach ($shop_categories as $cid => $c) if ($p && in_array($slug, $c['slugs'], true)) $home_cat = $cid;

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$img = '/assets/images/shop/';

if ($p) {
  $url   = "$site/shop/$slug";
  $title = $p['seo_title'] ?? $p['title'] . ' (' . $p['label'] . ') | My Nest Chapter';
  $desc  = $p['seo_desc'] ?? $p['moment'] . ' ' . $p['title'] . ', ' . $p['label'] . ', for solo moms in the empty nest chapter.';
  $share = $site . $img . $slug . '.webp';
  $ld = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'Product', 'name' => $p['title'], 'description' => implode(' ', $p['note']), 'image' => $share, 'url' => $url,
     'brand' => ['@type' => 'Brand', 'name' => 'My Nest Chapter'],
     'offers' => ['@type' => 'Offer', 'price' => $p['price'], 'priceCurrency' => 'USD', 'availability' => 'https://schema.org/InStock', 'url' => $url,
       // Digital: delivered free and right away. All sales final (Cece, Dec 21 2026).
       'shippingDetails' => ['@type' => 'OfferShippingDetails',
         'shippingRate' => ['@type' => 'MonetaryAmount', 'value' => 0, 'currency' => 'USD'],
         'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => 'US'],
         'deliveryTime' => ['@type' => 'ShippingDeliveryTime',
           'handlingTime' => ['@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => 0, 'unitCode' => 'DAY'],
           'transitTime'  => ['@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => 0, 'unitCode' => 'DAY']]],
       'hasMerchantReturnPolicy' => ['@type' => 'MerchantReturnPolicy', 'applicableCountry' => 'US',
         'returnPolicyCategory' => 'https://schema.org/MerchantReturnNotPermitted']]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$site/"],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => "$site/shop"],
      ['@type' => 'ListItem', 'position' => 3, 'name' => $shop_categories[$home_cat]['name'], 'item' => "$site/shop/$home_cat"],
      ['@type' => 'ListItem', 'position' => 4, 'name' => $p['title'], 'item' => $url]]],
  ]];
} elseif ($cat !== '') {
  $url   = "$site/shop/$cat";
  $c     = $shop_categories[$cat] ?? ['name' => 'Everything in the Shop', 'line' => ''];
  $title = $c['seo_title'] ?? $c['name'] . ' | My Nest Chapter';
  $desc  = $c['seo_desc'] ?? 'Every workbook, planner, app, coloring book and craft set I made for single and solo moms in the empty nest, all on one page. From $4.99.';
  $share = "$site/assets/images/share-my-nest-chapter.jpg";
  $items = []; $n = 0;
  foreach ($all ? array_merge(...array_column(array_values($shop_categories), 'slugs')) : $c['slugs'] as $k) if (isset($products[$k])) $items[] = ['@type' => 'ListItem', 'position' => ++$n, 'url' => "$site/shop/$k", 'name' => $products[$k]['title']];
  $ld = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'ItemList', 'name' => $c['name'], 'itemListElement' => $items],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$site/"],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => "$site/shop"],
      ['@type' => 'ListItem', 'position' => 3, 'name' => $c['name'], 'item' => $url]]]]];
} else {
  $url   = "$site/shop";
  $title = 'Empty Nest Workbooks, Planners & Hobby Books | My Nest Chapter';
  $desc  = 'Workbooks, planners, coloring books and beginner sewing and crochet sets I made for single and solo moms in the empty nest. Digital, from $4.99.';
  $share = "$site/assets/images/share-my-nest-chapter.jpg";
  $items = []; $n = 0;
  foreach ($shop_categories as $cid => $c) $items[] = ['@type' => 'ListItem', 'position' => ++$n, 'url' => "$site/shop/$cid", 'name' => $c['name']];
  $ld = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'The Shop', 'itemListElement' => $items];
}

// What she gets, as little tags: an app, a PDF to type in, a PDF to print.
function tags($x) { global $shop_tags;
  $icons = [
    'app'   => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18h3"/>',
    'help'  => '<path d="M21 11.5a8.5 8.5 0 01-12.3 7.6L3.5 20.5l1.4-5.2A8.5 8.5 0 1121 11.5z"/><path d="M9.8 9.5a2.3 2.3 0 114 1.7c-.8.6-1.5 1-1.5 2M12.3 15.7v.01"/>',
    'type'  => '<path d="M4 20l1-4.5L16.5 4a2.1 2.1 0 013 3L8 18.5 4 20z"/><path d="M14.5 6l3 3"/>',
    'print' => '<path d="M7 9V3h10v6M7 17H4.5A1.5 1.5 0 013 15.5v-5A1.5 1.5 0 014.5 9h15a1.5 1.5 0 011.5 1.5v5a1.5 1.5 0 01-1.5 1.5H17"/><path d="M7 14h10v7H7z"/>',
  ]; ?>
  <span class="s-tags"><?php foreach ($x['gets'] ?? [] as $t): ?><span class="s-tag s-tag-<?= $t ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $icons[$t] ?></svg><?= e($shop_tags[$t]) ?></span> <?php endforeach; ?></span>
<?php }

function card($k, $x, $img, $h = 'h2') { global $pics_v; $over = pic_hover($k); ?>
  <li><a class="s-card" href="/shop/<?= e($k) ?>">
    <span class="s-pic">
      <img src="<?= $img . e(pic_cover($k, $x)) ?>" alt="" loading="lazy">
      <?php if ($over): ?><img class="s-over" src="<?= $img . e($over) ?>?v=<?= $pics_v ?>" alt="" loading="lazy"><?php endif; ?>
      <?php tags($x); ?>
    </span>
    <span class="s-card-txt">
      <<?= $h ?>><?= e($x['title']) ?></<?= $h ?>>
      <p><?= e($x['moment']) ?></p>
      <span class="s-card-go"><b><?= e($x['label']) ?></b> <span>Look inside <span aria-hidden="true">&rarr;</span></span></span>
    </span>
  </a></li>
<?php } ?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="<?= e($p ? $p['title'] : 'The Shop') ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($share) ?>">
<meta property="og:type" content="<?= $p ? 'product' : 'website' ?>">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<link rel="stylesheet" href="/assets/css/homepage.css?v=11">
<link rel="stylesheet" href="/assets/css/shop.css?v=9">
<script src="/assets/js/home.js?v=20261225b" defer></script>
<?php if ($p): ?><script src="/assets/js/shop.js?v=1" defer></script>
<?php endif; ?><!-- Visit counts (Umami): no cookies. Named on the Privacy page. -->
<script defer src="https://cloud.umami.is/script.js" data-website-id="035bea77-146e-4093-99c3-b75c4420ad9b" data-domains="mynestchapter.com"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php $navCurrent = 'shop'; $navHub = $hub; require __DIR__ . '/includes/site-nav.php'; ?>

<main id="main">
<?php if ($cat !== ''): ?>

  <section class="s-head s-head-lace s-head-cat">
    <div class="wrap">
      <h1><?= e($c['name']) ?></h1>
    </div>
  </section>
  <section class="s-list" aria-label="Products">
    <div class="wrap">
      <nav class="s-aisles" aria-label="Shop categories">
        <?php foreach ($shop_categories as $cid => $x): ?>
        <a href="/shop/<?= e($cid) ?>"<?= $cid === $cat ? ' aria-current="page"' : '' ?>><?= e($x['name']) ?></a>
        <?php endforeach; ?>
        <a href="/shop/everything"<?= $all ? ' aria-current="page"' : '' ?>>Everything</a>
      </nav>
      <?php if ($all): foreach ($shop_categories as $cid => $x): ?>
      <section class="s-aisle" aria-labelledby="<?= e($cid) ?>-h">
        <div class="s-aisle-head">
          <h2 id="<?= e($cid) ?>-h"><?= e($x['name']) ?></h2>
        </div>
        <ul class="s-grid"><?php foreach ($x['slugs'] as $k) if (isset($products[$k])) card($k, $products[$k], $img, 'h3'); ?></ul>
      </section>
      <?php endforeach; else: ?>
      <div class="s-aisle">
        <?php if ($c['line'] !== ''): ?><p class="s-cat-line"><?= e($c['line']) ?></p><?php endif; ?>
        <ul class="s-grid"><?php foreach ($c['slugs'] as $k) if (isset($products[$k])) card($k, $products[$k], $img); ?></ul>
      </div>
      <?php endif; ?>
    </div>
  </section>

<?php elseif (!$p): ?>

  <section class="s-head s-head-lace">
    <div class="wrap">
      <h1>The Shop</h1>
    </div>
  </section>
  <section class="s-list" aria-label="Shop categories">
    <div class="wrap">
      <ul class="cats s-cats">
        <?php foreach ($shop_categories as $cid => $c): if ($cid === 'more') continue; ?>
        <li id="<?= e($cid) ?>"><a class="cat" href="/shop/<?= e($cid) ?>">
          <img src="/assets/images/categories/<?= e($cid) ?>.webp" alt="" width="800" height="600">
          <span class="cat-txt"><h2 class="s-cat-name"><?= e($c['name']) ?></h2><span class="cat-line"><?= e($c['line']) ?></span></span>
        </a></li>
        <?php endforeach; ?>
      </ul>
      <p class="cats-all"><a href="/shop/everything">See everything on one page <span aria-hidden="true">&rarr;</span></a></p>
    </div>
  </section>

<?php else: ?>

  <article class="s-item">
    <div class="wrap">
      <p class="s-back"><a href="/shop/<?= e($home_cat) ?>"><span aria-hidden="true">&larr;</span> Back to <?= e($shop_categories[$home_cat]['name']) ?></a></p>
      <div class="s-top">
        <?php
          $slides = array_merge([[pic_cover($slug, $p), $p['title'] . ' cover']], array_map(fn($x) => [$x[0] . '?v=' . $pics_v, $x[1]], $shop_pictures[$slug]['slides'] ?? []));
        ?>
        <div class="p-pics" data-pics role="group" aria-label="Pictures of <?= e($p['title']) ?>">
          <div class="p-stage">
            <div class="p-row" tabindex="0">
              <?php foreach ($slides as $i => [$file, $cap]): ?>
              <figure>
                <a href="<?= $img . e($file) ?>"><img src="<?= $img . e($file) ?>" alt="<?= e($cap) ?>"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>></a>
                <?php if ($i): ?><figcaption><?= e($cap) ?></figcaption><?php endif; ?>
              </figure>
              <?php endforeach; ?>
            </div>
            <?php if (count($slides) > 1): ?>
            <button class="p-arrow p-prev" type="button" data-step="-1" aria-label="Previous picture"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button class="p-arrow p-next" type="button" data-step="1" aria-label="Next picture"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            <?php endif; ?>
          </div>
          <?php if (count($slides) > 1): ?>
          <div class="p-thumbs">
            <?php foreach ($slides as $i => [$file, $cap]): ?>
            <button type="button" aria-label="Show picture <?= $i + 1 ?>: <?= e($cap) ?>" aria-current="<?= $i ? 'false' : 'true' ?>"><img src="<?= $img . e($file) ?>" alt="" loading="lazy"></button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <dialog class="p-big" aria-label="Larger picture"><form method="dialog"><button aria-label="Close">&times;</button></form><img alt=""></dialog>
        </div>
        <div class="s-buy">
          <h1><?= e($p['title']) ?></h1>
          <p class="s-moment"><?= e($p['moment']) ?></p>
          <?php if (!empty($p['for'])): ?><p class="s-for"><b>Who it&rsquo;s for:</b> <?= e($p['for']) ?></p><?php endif; ?>
          <p class="s-price"><b><?= e($p['label']) ?></b></p>
          <?php tags($p); ?>
          <a class="btn" href="<?= $hub ?>#/shop/<?= e($slug) ?>" data-umami-event="Get it in the Hub click">Get it in the Hub <span aria-hidden="true">&rarr;</span></a>
          <p class="s-after"><?= e($p['after']) ?></p>
          <p class="s-final">All sales are final, since these are digital. If something won&rsquo;t open or doesn&rsquo;t work, <a href="mailto:cece@mynestchapter.com">email me</a> and I&rsquo;ll make it right.</p>
        </div>
      </div>

      <div class="s-two">
        <section class="s-note" aria-labelledby="why-h">
          <h2 id="why-h">Why I made it</h2>
          <?php foreach ($p['note'] as $line): ?><p><?= e($line) ?></p><?php endforeach; ?>
          <p class="script s-sign">Cece</p>
        </section>
        <section class="s-inside" aria-labelledby="in-h">
          <h2 id="in-h">What&rsquo;s inside</h2>
          <ul><?php foreach ($p['inside'] as $line): ?><li><?= e($line) ?></li><?php endforeach; ?></ul>
        </section>
      </div>

    </div>
  </article>

  <section class="s-more" aria-labelledby="more-h">
    <div class="wrap">
      <h2 id="more-h">More in the Shop</h2>
      <ul class="s-grid s-grid-small"><?php foreach ($products as $k => $x) if ($k !== $slug) card($k, $x, $img, 'h3'); ?></ul>
    </div>
  </section>

<?php endif; ?>

  <section class="band band-bold closing">
    <div class="wrap closing-in">
      <h2>Your next chapter starts with a free Hub.</h2>
      <a class="btn btn-on-bold" href="<?= $hub ?>" data-umami-event="Join the Hub click">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
      <p class="free-note">Free to join. No card needed.</p>
    </div>
  </section>
</main>

<footer class="foot">
  <div class="wrap foot-in">
    <p class="brand">My Nest <span>Chapter</span></p>
    <p>Solo mom. Empty nest. Now what?</p>
    <p class="fine"><a href="mailto:cece@mynestchapter.com">cece@mynestchapter.com</a><span class="sep" aria-hidden="true">&middot;</span><a href="/shop">Shop</a><span class="sep" aria-hidden="true">&middot;</span><a href="/freebies">Freebies</a><span class="sep" aria-hidden="true">&middot;</span><a href="/blog">Blog</a><span class="sep" aria-hidden="true">&middot;</span><a href="/questions">Questions</a><span class="sep" aria-hidden="true">&middot;</span><a href="/privacy">Privacy</a><span class="sep" aria-hidden="true">&middot;</span><span>&copy; <?= date('Y') ?> My Nest Chapter</span></p>
  </div>
</footer>
</body>
</html>
