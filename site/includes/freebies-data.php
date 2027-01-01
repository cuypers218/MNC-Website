<?php
// Every freebie, used by /freebies and by each /freebies/<name> page. Expects $hub.

$u = fn($c) => $hub . '?utm_source=mynestchapter&utm_medium=freebies-page&utm_campaign=' . $c;
$free = [
  ['nest-is-empty', 'The Nest Is Empty. Your Life Isn\'t.', 'Book', 'My little book about the first months after the last one moved out, and everything I tried after. Read it in any order.', 'Get the free ebook', $u('nest-is-empty-book')],
  ['nester-quiz', 'What Kind of Nester Are You?', 'Quiz', 'A two-minute quiz. Not a personality test, just a way to see where you\'re at right now.', 'Take the quiz', '/nester-quiz'],
  ['6pm-cheat-sheet', 'The 6pm Cheat Sheet', 'Printable', 'The 6pm hour is the hardest part of the day. Nobody tells you that until you\'re already in it. Seven things that helped me get through it.', 'Get it free in the Hub', $u('6pm-cheat-sheet')],
  ['someday-list', 'The Someday List Builder', 'Tool', 'That list in your head of things you\'ve been saying you\'ll do someday. This is where you write them down. It takes five minutes.', 'Build your list', '/someday-list'],
  ['coloring', 'Pick Your Mood Coloring Pages', 'Coloring pages', 'Sometimes you don\'t need to talk about it. You just need something to do with your hands. Pick your mood and get a page made for exactly where you are.', 'Pick your mood', '/coloring'],
  ['sticker-pack', 'The Sticker Pack', 'Stickers', 'Twelve little digital stickers to dress up your Hub or your own journal. Pick the ones that feel like you. You can print them too, if you\'d like.', 'Get them free in the Hub', $u('sticker-pack')],
  ['new-rhythm', 'Finding My New Rhythm', 'Printable', 'The house runs on your schedule now. Fifteen fill-in pages for mornings, evenings, friends and everything in between.', 'Get it free in the Hub', $u('new-rhythm')],
  ['new-chapter-year', 'My New Chapter Year', 'Printable', '12 possibilities for the year ahead.', 'Get it free in the Hub', $u('new-chapter-year')],
];
// Freebies that wait for their day: hidden here until the Hub unlocks them (same moment as
// FREEBIE_OPENS_AT in the Hub: midnight Eastern, December 31, 2026). They appear by themselves.
$opens = ['new-chapter-year' => '2026-12-31T05:00:00Z'];
$free = array_values(array_filter($free, fn($f) => !isset($opens[$f[0]]) || time() >= strtotime($opens[$f[0]])));

// Who each one is for, what is inside, and its Google title and description.
$free_detail = [
  'nest-is-empty' => ['gets' => ['ebook', 'online'], 'what' => 'A short ebook: a letter from me, seven chapters and a closing.', 'how' => 'Read it on your Kindle, iPad or phone, or right in the Hub.',
    'for' => 'For a mom in the first months after her last one moved out.',
    'inside' => ['A letter from me, seven chapters and a closing', 'Ideas to try, and the stories behind them', 'An ebook file for your Kindle, iPad, phone or e-reader', 'The same book to read online in my free Hub'],
    'seo_title' => 'Free Empty Nest Ebook: The Nest Is Empty. Your Life Isn\'t.', 'seo_desc' => 'A free little book for solo moms about the first months of the empty nest. Get the ebook for your Kindle, iPad or phone, or read it online.'],
  'nester-quiz' => ['gets' => ['quiz', 'guide'], 'what' => 'Your type (the Nester, the Busy-er or the Wonderer) and a one-page guide for it, sent to your email.', 'how' => 'Answer five quick questions on your phone or computer.',
    'for' => 'For a single or solo mom who wants a quick look at where she is right now.',
    'inside' => ['Five quick questions', 'Three possible types: Nester, Busy-er or Wonderer', 'A free one-page guide for your type, sent to your email', 'About two minutes'],
    'seo_title' => 'Free Empty Nest Quiz: What Kind of Nester Are You?', 'seo_desc' => 'A free two minute empty nest quiz for single and solo moms: five questions, your type, and a one-page guide for it.'],
  '6pm-cheat-sheet' => ['gets' => ['print'], 'what' => 'Seven things that helped me, one question for tonight and room to write.', 'how' => 'Print it, or read it on your phone.',
    'for' => 'For the mom who finds the evenings the hardest part of the day.',
    'inside' => ['Seven things that helped me at 6pm, like leaving the house for 15 minutes or putting on a show I\'d already seen', 'One question to sit down with tonight, and room to write', 'A short printable PDF'],
    'seo_title' => 'The 6pm Cheat Sheet: Free Empty Nest Printable', 'seo_desc' => 'Seven things that helped me through the quiet 6pm hour, plus one question to write about. A free printable for solo moms.'],
  'someday-list' => ['gets' => ['tool'], 'what' => 'Your own someday list, with ideas to tap if you get stuck.', 'how' => 'Type it on your phone or computer, then email it to yourself.',
    'for' => 'For the solo mom who kept saying someday.',
    'inside' => ['A place to type your somedays, one at a time', 'Starter ideas you can tap', 'Your finished list, with the choice to email it to yourself'],
    'seo_title' => 'Free Someday List Builder for Empty Nest Moms', 'seo_desc' => 'Write down the things you said you\'d do someday. A free five minute list builder for single and solo moms.'],
  'coloring' => ['gets' => ['tool', 'print'], 'what' => 'Coloring pages for the mood you pick.', 'how' => 'Pick your mood online, then print your pages and color.',
    'for' => 'For a mom who wants something to do with her hands tonight.',
    'inside' => ['Three moods to pick from: I need a distraction, I want to unwind, I feel like coloring', 'A printable coloring PDF for the mood you pick', 'Sent to your email, and you can download it right there'],
    'seo_title' => 'Free Printable Coloring Pages: Pick Your Mood', 'seo_desc' => 'Pick your mood and get free coloring pages to print, made for single and solo moms in the empty nest.'],
  'sticker-pack' => ['gets' => ['sticker', 'paper'], 'what' => 'Twelve stickers you can use over and over.', 'how' => 'Put them in your Hub or a digital journal, or print them.',
    'for' => 'For a mom who likes to dress up her Hub or her journal.',
    'inside' => ['Twelve digital stickers', 'Use them in your Hub or your own journal', 'You can print them too'],
    'seo_title' => 'Free Digital Sticker Pack for Your Journal', 'seo_desc' => 'Twelve free digital stickers for your Hub or journal, and you can print them. From My Nest Chapter.'],
  'new-rhythm' => ['gets' => ['type', 'print'], 'what' => 'Fifteen fill-in pages.', 'how' => 'Type right in it, or print it and write by hand.',
    'for' => 'For a mom whose days run on her own schedule now.',
    'inside' => ['Fifteen fill in pages', 'Pages for mornings, evenings, friends and everything in between', 'A PDF you can type in, or print and write by hand'],
    'seo_title' => 'Finding My New Rhythm: Free Empty Nest Printable', 'seo_desc' => 'Fifteen free fill in pages for mornings, evenings and friends, for solo moms in the empty nest.'],
  'new-chapter-year' => ['gets' => ['print'], 'what' => 'One page to fill in with 12 things you\'d like to try, see or learn.', 'how' => 'Print it and write by hand, all at once or one a month.',
    'for' => 'For a mom looking at the year ahead and wondering what she might try.',
    'inside' => ['12 possibilities for the year ahead', 'A printable from my free Hub'],
    'seo_title' => 'My New Chapter Year: Free Printable for 2027', 'seo_desc' => '12 possibilities for the year ahead. A free printable for solo moms in the empty nest.'],
];
