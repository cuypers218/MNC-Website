<?php
// The little tags on every cover: what it is and how she can use it. Used by the Shop and the
// Freebies. The solid one says what it is; the white ones are the other ways she gets it.
$item_tags = [
  'app'     => ['App', '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18h3"/>'],
  'help'    => ['Help as you go', '<path d="M21 11.5a8.5 8.5 0 01-12.3 7.6L3.5 20.5l1.4-5.2A8.5 8.5 0 1121 11.5z"/><path d="M9.8 9.5a2.3 2.3 0 114 1.7c-.8.6-1.5 1-1.5 2M12.3 15.7v.01"/>'],
  'type'    => ['Fillable PDF', '<path d="M4 20l1-4.5L16.5 4a2.1 2.1 0 013 3L8 18.5 4 20z"/><path d="M14.5 6l3 3"/>'],
  'print'   => ['Printable PDF', '<path d="M7 9V3h10v6M7 17H4.5A1.5 1.5 0 013 15.5v-5A1.5 1.5 0 014.5 9h15a1.5 1.5 0 011.5 1.5v5a1.5 1.5 0 01-1.5 1.5H17"/><path d="M7 14h10v7H7z"/>'],
  'ebook'   => ['Ebook', '<path d="M12 6.5C10 5 7 4.5 3 4.5v14c4 0 7 .5 9 2 2-1.5 5-2 9-2v-14c-4 0-7 .5-9 2zM12 6.5v14"/>'],
  'online'  => ['Read it online', '<rect x="3" y="4" width="18" height="12.5" rx="2"/><path d="M8.5 20.5h7M12 16.5v4"/>'],
  'quiz'    => ['Quiz', '<path d="M4 6.5l1.5 1.5L8 5M4 13l1.5 1.5L8 11.5M4 19.5L5.5 21 8 18M11.5 6.5H20M11.5 13H20M11.5 19.5H20"/>'],
  'guide'   => ['One-page guide', '<path d="M6 2.5h8l4.5 4.5v14.5H6zM14 2.5V7h4.5M9 12h6.5M9 16h6.5"/>'],
  'tool'    => ['Online tool', '<rect x="3" y="4" width="18" height="12.5" rx="2"/><path d="M8.5 20.5h7M12 16.5v4"/>'],
  'sticker' => ['Digital stickers', '<path d="M12 20.5S3.5 15.6 3.5 9.3A4.6 4.6 0 0112 6.8a4.6 4.6 0 018.5 2.5c0 6.3-8.5 11.2-8.5 11.2z"/>'],
  'paper'   => ['Printable', '<path d="M7 9V3h10v6M7 17H4.5A1.5 1.5 0 013 15.5v-5A1.5 1.5 0 014.5 9h15a1.5 1.5 0 011.5 1.5v5a1.5 1.5 0 01-1.5 1.5H17"/><path d="M7 14h10v7H7z"/>'],
];
function tags($x) { global $item_tags; $solid = ['app', 'ebook', 'quiz', 'tool', 'sticker']; ?>
  <span class="s-tags"><?php foreach ($x['gets'] ?? [] as $t): ?><span class="s-tag s-tag-<?= $t ?><?= in_array($t, $solid, true) ? ' s-tag-main' : '' ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $item_tags[$t][1] ?></svg><?= e($item_tags[$t][0]) ?></span> <?php endforeach; ?></span>
<?php }
