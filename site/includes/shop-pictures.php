<?php
// The pictures behind each product (Dec 26 2026). The cover comes from shop-data.php.
// 'hover'  = what shows when she rolls over the card.
// 'slides' = the pictures after the cover on the product page: [file, caption].
// These are real pages and real screens. When you change a file, bump $pics_v.
$pics_v = '10';
$pages = fn($s, $cap) => [$s . '-pages.webp', $cap];
$shop_pictures = [
  'discover-sewing' => ['hover' => 'discover-sewing-made.webp', 'slides' => [
    ['discover-sewing-what-you-get.webp', 'What you get'],
    ['discover-sewing-projects.webp', 'All 12 projects'],
    ['discover-sewing-inside.webp', 'Look inside: two of the pages'],
    $pages('discover-sewing', 'Pages from the Beginner Guide, the Project & Pattern Book and My Sewing Studio')]],
  'discover-crochet' => ['hover' => 'discover-crochet-made.webp', 'slides' => [
    ['discover-crochet-made.webp', 'Six of the 12 projects'],
    $pages('discover-crochet', 'Pages from the Beginner Guide, the Project & Pattern Book and My Crochet Studio'),
    ['discover-crochet-look-inside.webp', 'Project 01: the reusable kitchen dishcloth']]],
  'beautiful-seasons' => ['slides' => [$pages('beautiful-seasons', 'The cover and seven of the 20 pages to color')]],
  'a-world-of-possibilities' => ['slides' => [$pages('a-world-of-possibilities', 'The cover and seven of the 20 pages to color')]],
  'gen-x-girls-we-used-to-be' => ['slides' => [$pages('gen-x-girls-we-used-to-be', 'The cover and seven of the 30 pages to color')]],
  'my-year-my-way' => ['slides' => [
    $pages('my-year-my-way', 'The cover and seven of the pages inside'),
    ['my-year-my-way-look-inside.webp', 'The My Day page']]],
  'when-your-house-gets-quiet' => ['slides' => [
    $pages('when-your-house-gets-quiet', 'The cover and seven of the pages inside'),
    ['when-your-house-gets-quiet-look-inside.webp', 'The Emotional Check-In page']]],
  'goals-habits' => ['slides' => [
    $pages('goals-habits', 'The workbook cover and seven of the pages inside'),
    ['goals-habits-look-inside.png', 'My Habit Tracker with three sample habits']]],
  'workbook' => ['cover' => 'workbook-cover.webp?v=2', 'slides' => [$pages('workbook', 'The cover and seven of the pages inside')]],
  'someday-companion' => ['cover' => 'someday-companion-cover.webp', 'slides' => [$pages('someday-companion', 'Eight of the pages inside')]],
];
// Apps show their own screen.
foreach (['garage-sale', 'cooking', 'where-to-next', 'room-rental', 'weekend-jar'] as $k) {
  if (isset($products[$k]['screenshot'])) $shop_pictures[$k] = ['hover' => $k . '-screen.webp', 'slides' => [[$products[$k]['screenshot'], $products[$k]['screen']]]];
}
$shop_pictures['where-to-next']['slides'][] = ['where-to-next-journal.webp', 'My travel journal, for before, during and after the trip'];
function pic_cover($k, $x) {
  global $shop_pictures;
  return $shop_pictures[$k]['cover'] ?? $x['cover'] ?? $k . '.webp?v=12';
}
function pic_hover($k) {
  global $shop_pictures;
  $s = $shop_pictures[$k] ?? null;
  return $s ? ($s['hover'] ?? $s['slides'][0][0]) : null;
}
