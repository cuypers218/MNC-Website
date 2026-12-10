<?php
// One-time tidy (2026-12-10): moves the leftover old copy of the site out of public reach.
// Moves, never deletes. The empty folder stays because the publishing login may start in it.
if (($_GET['k'] ?? '') !== '546df4ab394236f4cca80f1bb2b8458b') { http_response_code(404); exit; }
header('Content-Type: text/plain'); header('Cache-Control: no-store');
$src = __DIR__ . '/public_html';
$dst = dirname(__DIR__) . '/old-site-copy-2026-12-10';
if (!is_dir($src)) exit("no old folder\n");
if (!is_dir($dst) && !mkdir($dst, 0700)) exit("could not make the private folder\n");
$moved = 0; $failed = [];
foreach (scandir($src) as $n) {
  if ($n === '.' || $n === '..') continue;
  if (!file_exists("$dst/$n") && rename("$src/$n", "$dst/$n")) $moved++; else $failed[] = $n;
}
echo "moved $moved\nfailed " . implode(', ', $failed) . "\nleft " . (count(scandir($src)) - 2) . "\n";
