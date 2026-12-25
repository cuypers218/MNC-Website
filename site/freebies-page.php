<?php
// Freebies on the website (Dec 2026): every free thing Cece made, in one place, so Google and
// Pinterest can find them. The quiz, Someday List and coloring pages open right here; the
// printables live in the free Hub. Card pictures are her Pinterest pins.
$site = 'https://mynestchapter.com';
$hub  = 'https://hub.mynestchapter.com/';
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$u = fn($c) => $hub . '?utm_source=mynestchapter&utm_medium=freebies-page&utm_campaign=' . $c;
$free = [
  ['nest-is-empty', 'The Nest Is Empty. Your Life Isn\'t.', 'Book', 'My little book about the first months after the last one moved out, and everything I tried after. Read it free in my Hub, one chapter at a time, in any order.', 'Read it free in the Hub', $u('nest-is-empty-book')],
  ['nester-quiz', 'What Kind of Nester Are You?', 'Quiz', 'A two-minute quiz. Not a personality test, just a way to see where you\'re at right now.', 'Take the quiz', '/nester-quiz'],
  ['6pm-cheat-sheet', 'The 6pm Cheat Sheet', 'Printable', 'The 6pm hour is the hardest part of the day. Nobody tells you that until you\'re already in it. Seven things that helped me get through it.', 'Get it free in the Hub', $u('6pm-cheat-sheet')],
  ['someday-list', 'The Someday List Builder', 'Tool', 'That list in your head of things you\'ve been saying you\'ll do someday. This is where you write them down. It takes five minutes.', 'Build your list', '/widgets/someday-list/'],
  ['coloring', 'Pick Your Mood Coloring Pages', 'Coloring pages', 'Sometimes you don\'t need to talk about it. You just need something to do with your hands. Pick your mood and get a page made for exactly where you are.', 'Pick your mood', '/widgets/coloring-widget/'],
  ['sticker-pack', 'The Sticker Pack', 'Stickers', 'Twelve little digital stickers to dress up your Hub or your own journal. Pick the ones that feel like you. You can print them too, if you\'d like.', 'Get them free in the Hub', $u('sticker-pack')],
  ['new-rhythm', 'Finding My New Rhythm', 'Printable', 'The house runs on your schedule now. Fifteen fill-in pages for mornings, evenings, friends and everything in between.', 'Get it free in the Hub', $u('new-rhythm')],
  ['new-chapter-year', 'My New Chapter Year', 'Printable', '12 possibilities for the year ahead.', 'Get it free in the Hub', $u('new-chapter-year')],
];
// Freebies that wait for their day: hidden here until the Hub unlocks them (same moment as
// FREEBIE_OPENS_AT in the Hub: midnight Eastern, December 31, 2026). They appear by themselves.
$opens = ['new-chapter-year' => '2026-12-31T05:00:00Z'];
$free = array_values(array_filter($free, fn($f) => !isset($opens[$f[0]]) || time() >= strtotime($opens[$f[0]])));
$url = "$site/freebies";
$title = 'Free printables, a quiz and coloring pages for empty nest moms | My Nest Chapter';
$desc = 'Free things Cece made for single and solo moms in the empty nest: her book The Nest Is Empty, the 6pm Cheat Sheet, a quiz, coloring pages, stickers, a Someday List and more.';
$items = []; $n = 0;
foreach ($free as $f) $items[] = ['@type' => 'ListItem', 'position' => ++$n, 'name' => $f[1]];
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
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<link rel="stylesheet" href="/assets/css/homepage.css?v=11">
<link rel="stylesheet" href="/assets/css/shop.css?v=5">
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
      <p>Free things I made for this chapter. Take what you like. The printables are waiting in my free Hub.</p>
    </div>
  </section>
  <section class="s-list" aria-label="Free things">
    <div class="wrap">
      <ul class="s-grid f-grid">
      <?php foreach ($free as [$img, $t, $kind, $body, $cta, $href]): ?>
        <li><a class="s-card" href="<?= e($href) ?>" data-umami-event="Freebie click: <?= e($t) ?>">
          <img src="/assets/images/freebies/<?= e($img) ?>.jpg" alt="" width="600" height="900" loading="lazy">
          <span class="s-card-txt">
            <span class="f-kind"><?= e($kind) ?></span>
            <h2><?= e($t) ?></h2>
            <p><?= e($body) ?></p>
            <span class="s-card-go"><b>Free</b> <span><?= e($cta) ?> <span aria-hidden="true">&rarr;</span></span></span>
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
    <p class="brand">My Nest <span>Chapter</span></p>
    <p>Solo mom. Empty nest. Now what?</p>
    <p class="fine"><a href="mailto:cece@mynestchapter.com">cece@mynestchapter.com</a><span class="sep" aria-hidden="true">&middot;</span><a href="/shop">Shop</a><span class="sep" aria-hidden="true">&middot;</span><a href="/freebies">Freebies</a><span class="sep" aria-hidden="true">&middot;</span><a href="/blog">Blog</a><span class="sep" aria-hidden="true">&middot;</span><a href="/questions">Questions</a><span class="sep" aria-hidden="true">&middot;</span><a href="/privacy">Privacy</a><span class="sep" aria-hidden="true">&middot;</span><span>&copy; <?= date('Y') ?> My Nest Chapter</span></p>
  </div>
</footer>
</body>
</html>
