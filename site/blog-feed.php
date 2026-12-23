<?php
// The Blog as data (Dec 2026), so the Hub's Blog page can show the same posts inside the Hub.
// Cece writes each post once in includes/articles-data.php; the website and the Hub both read it.
require __DIR__ . '/includes/articles-data.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=600');
header('Access-Control-Allow-Origin: https://hub.mynestchapter.com');
$site = 'https://mynestchapter.com';
$out = [];
foreach ($articles as $slug => $a) {
  $out[] = [
    'slug'      => $slug,
    'title'     => $a['title'],
    'dek'       => $a['dek'],
    'date'      => $a['date'],
    'url'       => "$site/blog/$slug",
    'image'     => "$site/assets/images/" . $a['image'],
    'image_alt' => $a['image_alt'],
    'body'      => $a['body'],
    'freebie'   => $a['freebie'],
    'freebie_note' => $a['freebie_note'],
  ];
}
echo json_encode(['posts' => $out], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
