<?php
// One menu for every page (Dec 2026). Set $navCurrent to 'shop', 'freebies', 'blog'
// or 'about' before including, so that link is marked as the page you're on.
// $navHub is the Hub's address; $navOnHome is true on the home page (its links jump within the page).
$navHub = $navHub ?? 'https://hub.mynestchapter.com/';
$navCurrent = $navCurrent ?? '';
$navHome = !empty($navOnHome) ? '' : '/';
$navLink = function (string $key, string $href, string $label, string $cls = 'hide-sm') use ($navCurrent) {
  $cur = $navCurrent === $key ? ' aria-current="page"' : '';
  return '<a class="nav-link ' . $cls . '" href="' . htmlspecialchars($href) . '"' . $cur . '>' . $label . '</a>';
};
?>
<header class="top">
  <div class="wrap top-in">
    <a class="brand" href="/" aria-label="My Nest Chapter, home"><img src="/assets/images/logo-line.svg?v=2027" width="207" height="26" alt="My Nest Chapter"></a>
    <nav class="top-nav" aria-label="Main">
      <?= $navLink('shop', '/shop', 'Shop') ?>
      <?= $navLink('freebies', '/freebies', 'Freebies') ?>
      <?= $navLink('blog', '/blog', 'Blog') ?>
      <?= $navLink('about', $navHome . '#about', 'About me', 'hide-sm hide-md') ?>
      <a class="nav-link" href="<?= htmlspecialchars($navHub) ?>?mode=login">Log in</a>
      <a class="btn btn-sm" href="<?= htmlspecialchars($navHub) ?>" data-umami-event="Join the Hub click">Join the Hub</a>
    </nav>
  </div>
  <nav class="sub-nav" aria-label="Pages">
    <?= $navLink('shop', '/shop', 'Shop', '') ?>
    <?= $navLink('freebies', '/freebies', 'Freebies', '') ?>
    <?= $navLink('blog', '/blog', 'Blog', '') ?>
  </nav>
</header>
