<?php
// Three preview layouts for the Hub section (homepage ?hub=a|b|c). Cece picks one; the other two get deleted.
$phone = '<figure class="hub-phone peek-phone">
        <div class="phone-frame"><div class="phone-screen">
          <img src="/assets/images/hub/my-possibilities-phone.webp?v=10" alt="My Possibilities in the Hub on a phone, with ideas written on the page: a road trip out west, take a pottery class, have a garage sale." width="600" height="1154" loading="lazy">
          <div class="phone-writing" aria-hidden="true"><span class="pw pw1"><span class="star s-1"></span><span class="pw-t">a <span class="pw-glint">road</span> trip out west</span></span><span class="pw pw2"><span class="star s-2"></span><span class="pw-t">take a <span class="pw-glint g2">pottery</span> class</span></span><span class="pw pw3"><span class="star s-3"></span><span class="pw-t">have a <span class="pw-glint g3">garage</span> sale</span></span></div>
        </div></div>
      </figure>';
$ico = function ($file) { return '<img class="ho-ico" src="/assets/images/hub/icons/' . $file . '" alt="" width="56" height="56" loading="lazy">'; };
$head = '<h2 id="free-h" class="free-h">What you get in the free Hub.</h2>
        <p class="free-line">More than a place for your possibilities. Freebies, resources, products, and community, all in one spot.</p>';
$short = [
  ['possibilities.webp?v=3', 'My Possibilities', 'Your someday list. Every maybe, big or small.'],
  ['journal.webp', 'My Journal', 'Dig into a possibility or just write about your day.'],
  ['library-shelf.webp', 'My Library', 'Every freebie, plus anything you pick up in the Shop.'],
  ['calendar.webp', 'Calendar', 'Classes, trips, birthdays, the garage sale.'],
  ['people.webp', 'My People', 'Family, friends, birthdays, and the little things.'],
  ['living-room-sofa.webp', 'The Living Room', 'Talk it over with community.'],
];
?>
<?php if ($hubOpt === 'a'): ?>
    <!-- Option A: the hero's three words (explore, plan, talk them over) become the three groups -->
    <div class="wrap ho ho-a">
      <div class="ho-top">
        <div class="ho-copy"><?= $head ?></div>
        <?= $phone ?>
      </div>
      <div class="ho-groups">
        <div class="ho-group">
          <p class="ho-verb script">Explore</p>
          <ul>
            <li><?= $ico('possibilities.webp?v=3') ?><p><b>My Possibilities</b> The place to write down every maybe: a road trip, a pottery class, a garage sale.</p></li>
            <li><?= $ico('journal.webp') ?><p><b>My Journal</b> Dig into a possibility or just write about your day. Prompts help when the page stares back.</p></li>
            <li><?= $ico('library-shelf.webp') ?><p><b>My Library</b> Every freebie, plus what you pick up in the Shop, like my <a href="<?= $shop ?>someday-companion">Someday List</a> or <a href="<?= $shop ?>garage-sale">Garage Sale Planner</a>.</p></li>
          </ul>
        </div>
        <div class="ho-group">
          <p class="ho-verb script">Plan</p>
          <ul>
            <li><?= $ico('calendar.webp') ?><p><b>Calendar</b> Classes, trips, birthdays, the garage sale. Everything with a date, all in one place.</p></li>
            <li><?= $ico('people.webp') ?><p><b>My People</b> Family and friends, their birthdays, and the little things you don&rsquo;t want to forget.</p></li>
          </ul>
        </div>
        <div class="ho-group">
          <p class="ho-verb script">Talk it over</p>
          <ul>
            <li><?= $ico('living-room-sofa.webp') ?><p><b>The Living Room</b> Talk it over with other women in this same chapter, any time you want company.</p></li>
          </ul>
        </div>
      </div>
    </div>
<?php elseif ($hubOpt === 'b'): ?>
    <!-- Option B: the phone in the middle, the six areas around it -->
    <div class="wrap ho ho-b">
      <div class="ho-copy"><?= $head ?></div>
      <div class="ho-ring">
        <ul class="ho-side ho-left">
          <?php foreach (array_slice($short, 0, 3) as $r): ?><li><?= $ico($r[0]) ?><p><b><?= $r[1] ?></b><span><?= $r[2] ?></span></p></li><?php endforeach; ?>
        </ul>
        <?= $phone ?>
        <ul class="ho-side ho-right">
          <?php foreach (array_slice($short, 3) as $r): ?><li><?= $ico($r[0]) ?><p><b><?= $r[1] ?></b><span><?= $r[2] ?></span></p></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
<?php elseif ($hubOpt === 'd' && in_array($look, ['pick', 'trio'], true)): ?>
<?php
  // Two lighter Hub sections (?look=pick | ?look=trio). Pictures do the talking; words stay short.
  $ic = ['My Possibilities' => 'possibilities', 'My Journal' => 'journal', 'Calendar' => 'calendar', 'My People' => 'people', 'My Library' => 'library', 'Community' => 'living-room', 'The Shop' => 'shop', 'Freebies' => 'shop'];
  $picks = [
    'travel'  => ['travel', 'Travel', [['My Possibilities', 'Dream up the where'], ['Calendar', 'Pin the dates'], ['Community', 'Swap travel tips']]],
    'garage'  => ['a garage sale', 'Garage sale', [['The Shop', 'Garage Sale Planner'], ['Calendar', 'Pick sale day'], ['My Library', 'Keep it handy']]],
    'friends' => ['a new friendship', 'New friends', [['Community', 'Women who get it'], ['Calendar', 'Coffee on Thursday'], ['My People', 'Save her number']]],
    'cooking' => ['cooking for one', 'Cooking for one', [['Freebies', 'The 6pm Cheat Sheet'], ['The Shop', 'Cooking for One Planner'], ['Calendar', 'Plan the week']]],
    'vanlife' => ['van life', 'Van life', [['My Possibilities', 'Save every idea'], ['My Journal', 'Write out the what-ifs'], ['Community', 'Talk it over']]],
    'hobbies' => ['a creative hobby', 'A new hobby', [['My Possibilities', 'List what calls to you'], ['Calendar', 'Class on Tuesdays'], ['My Journal', 'Notice how it feels']]],
    'pet'     => ['getting a pet', 'A pet', [['My Possibilities', 'Dog, cat, or both?'], ['My People', 'Vet and sitter numbers'], ['Calendar', 'Adoption day']]],
  ];
  $img = function ($k, $cls = '') { return '<img class="' . $cls . '" src="/assets/images/hub/pick-' . $k . '.webp" alt="" loading="lazy">'; };
  $sw = ['pick' => '1 &middot; Pick a possibility', 'trio' => '2 &middot; Explore, plan, talk'];
?>
    <nav class="hk-switch" aria-label="Preview looks"><span>Preview</span>
      <?php foreach ($sw as $k => $n): ?><a href="?look=<?= $k ?>#possible"<?= $k === $look ? ' aria-current="true"' : '' ?>><?= $n ?></a><?php endforeach; ?>
      <a href="?hub=d#possible">Current</a>
    </nav>
    <div class="wrap px px-<?= $look ?>">
      <header class="px-head">
        <h2 id="free-h" class="free-h">A peek at what you&rsquo;ll find in the Hub.</h2>
        <p class="free-line">I add new freebies and products every month.</p>
      </header>
<?php if ($look === 'pick'): ?>
      <div class="pk" data-pk>
        <div class="pk-pick">
          <p class="pk-q">What&rsquo;s on your list?</p>
          <div class="pk-chips" role="group" aria-label="Pick a possibility">
<?php $i = 0; foreach ($picks as $k => $p): ?>            <button type="button" class="pk-chip" data-k="<?= $k ?>" aria-pressed="<?= $i++ ? 'false' : 'true' ?>"><?= $p[0] ?></button>
<?php endforeach; ?>
          </div>
        </div>
<?php $i = 0; foreach ($picks as $k => $p): ?>
        <figure class="pk-card" data-k="<?= $k ?>"<?= $i++ ? ' hidden' : '' ?>>
          <div class="pk-img"><?= $img($k) ?></div>
          <figcaption>
            <p class="pk-say">Here&rsquo;s how <?= $p[0] ?> could start in the Hub:</p>
            <ol class="pk-steps">
<?php foreach ($p[2] as $st): ?>              <li><img src="/assets/images/hub/icons/sketch-<?= $ic[$st[0]] ?>.webp" alt="" width="34" height="34"><span class="pk-area"><?= $st[0] ?></span><span class="pk-do"><?= $st[1] ?></span></li>
<?php endforeach; ?>
            </ol>
          </figcaption>
        </figure>
<?php endforeach; ?>
      </div>
<?php else: ?>
      <ul class="tr">
        <li class="tr-card"><div class="tr-img"><?= $img('travel') ?></div><p class="tr-verb">Explore</p><p class="tr-where">My Possibilities &middot; My Journal</p></li>
        <li class="tr-card"><div class="tr-img"><?= $img('garage') ?></div><p class="tr-verb">Plan</p><p class="tr-where">Calendar &middot; My People &middot; The Shop</p></li>
        <li class="tr-card"><div class="tr-img"><?= $img('friends') ?></div><p class="tr-verb">Talk it over</p><p class="tr-where">Community &middot; The Blog</p></li>
      </ul>
      <p class="tr-free"><span class="tr-free-k">Free inside</span><span>The 6pm Cheat Sheet</span><span>Empty Nester Quiz</span><span>Pick Your Mood coloring</span></p>
<?php endif; ?>
      <div class="px-cta">
        <h2 id="hub-h" class="sparkle-h px-sparkle">Where your possibilities start to <span class="sparkle-word">sparkle</span>.</h2>
        <a class="btn" href="<?= $hub ?>">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
<?php if ($look === 'pick'): ?>
    <script>
    (function () {
      var root = document.querySelector('[data-pk]'); if (!root) return;
      var chips = root.querySelectorAll('.pk-chip'), cards = root.querySelectorAll('.pk-card');
      chips.forEach(function (c) {
        c.addEventListener('click', function () {
          chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
          cards.forEach(function (card) { card.hidden = card.dataset.k !== c.dataset.k; });
        });
      });
    })();
    </script>
<?php endif; ?>
<?php elseif ($hubOpt === 'd' && $look): ?>
    <?php
    // Three preview looks for the Hub section (?look=a|b|c). Same words, same journal page; only the setting changes.
    $looks = ['a' => 'A &middot; Desk mat', 'b' => 'B &middot; Book', 'c' => 'C &middot; Folio', 'toc' => '1 &middot; Contents book', 'desk' => '4 &middot; Laptop + journal', 'board' => 'Vision board'];
    $stage = ['a' => 'hk-a', 'b' => 'hk-b', 'c' => 'hk-c', 'toc' => 'hk-b hk-toc', 'desk' => 'hk-desk', 'board' => 'hk-boardlook'][$look];
    $areas = [
      ['My Possibilities', 'explore and plan'],
      ['My Journal', 'your thoughts, with prompts as needed'],
      ['Calendar', 'classes, trips, birthdays'],
      ['My People', 'names, numbers, birthdays'],
      ['My Library', 'all your products, free and paid'],
      ['The Blog', 'my stories, as I go'],
      ['Community', 'women who get it'],
      ['The Shop', 'find freebies and products'],
    ];
    ?>
    <nav class="hk-switch" aria-label="Preview looks">
      <span>Preview</span>
      <?php foreach ($looks as $k => $name): ?><a href="?look=<?= $k ?>#possible"<?= $k === $look ? ' aria-current="true"' : '' ?>><?= $name ?></a><?php endforeach; ?>
      <a href="?hub=d#possible">Current</a>
    </nav>
    <div class="wrap hk <?= $stage ?>">
      <div class="hk-stage">
        <div class="hk-left peek-side">
          <h2 id="free-h" class="free-h">A peek at what you&rsquo;ll find in the Hub.</h2>
          <p class="free-line">I add new freebies and products every month.</p>
          <div class="hk-cta">
            <h2 id="hub-h" class="sparkle-h">Where your possibilities start to <span class="sparkle-word">sparkle<span class="sw-star sw1" aria-hidden="true"></span><span class="sw-star sw2" aria-hidden="true"></span><span class="sw-star sw3" aria-hidden="true"></span></span>.</h2>
            <a class="btn" href="<?= $hub ?>">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
<?php if ($look === 'a'): ?>
        <svg class="hk-trail" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M33 80 C 41 96, 47 60, 55 46"/></svg>
        <span class="hk-spark s1" aria-hidden="true"></span><span class="hk-spark s2" aria-hidden="true"></span><span class="hk-spark s3" aria-hidden="true"></span>
<?php elseif ($look === 'b' || $look === 'toc'): ?>
        <span class="hk-spine" aria-hidden="true"></span>
<?php endif; ?>
<?php if ($look === 'toc'): ?>
        <div class="hk-page">
          <span class="hk-ribbon" aria-hidden="true"></span>
          <div class="jp toc" role="group" aria-label="Contents of the free Hub">
            <img class="jp-tl" src="/assets/images/hub/journal-floral-tl.webp" alt="" width="460" height="470" loading="lazy">
            <img class="jp-br" src="/assets/images/hub/journal-floral-br.webp" alt="" width="542" height="557" loading="lazy">
            <p class="jp-title toc-title">Contents</p>
            <ol class="jp-list toc-list">
<?php foreach ($areas as $i => $a): ?>              <li><span class="toc-n"><?= $i + 1 ?></span><b class="script"><?= $a[0] ?></b><span class="toc-dots" aria-hidden="true"></span><span class="toc-d"><?= $a[1] ?></span></li>
<?php endforeach; ?>
            </ol>
          </div>
        </div>
<?php elseif ($look === 'board'): ?>
        <div class="vb" role="group" aria-label="A vision board of possibilities, with the areas of the Hub pinned in the middle">
          <figure class="vb-i vb-pass" data-hub="Plan it in Calendar"><span class="tack t-rasp"></span>
            <p class="vb-k">Boarding pass</p><p class="vb-big">HOME <i>&rarr;</i> ANYWHERE</p><p class="vb-s">travel &middot; seat: window</p></figure>
          <figure class="vb-i vb-polar vb-p1" data-hub="Find it in the Shop"><span class="tack t-teal"></span>
            <img src="/assets/images/hub/garage-sale.webp" alt="" width="1456" height="1088" loading="lazy"><figcaption>a garage sale</figcaption></figure>
          <figure class="vb-i vb-map" data-hub="Dream it in My Possibilities"><span class="tack t-gold"></span>
            <svg viewBox="0 0 200 120" aria-hidden="true"><path class="vb-road" d="M10 100 C 50 60, 70 110, 110 70 S 170 30, 190 20"/><circle cx="10" cy="100" r="5"/><path class="vb-pin" d="M190 6c-6 0-10 4-10 10 0 7 10 16 10 16s10-9 10-16c0-6-4-10-10-10z"/></svg>
            <p class="vb-s">a road trip</p></figure>
          <figure class="vb-i vb-swatch" data-hub="Journal about it"><span class="tack t-rasp"></span>
            <span class="sw" style="--c:#E8A598"></span><span class="sw" style="--c:#9CC5B8"></span><span class="sw" style="--c:#F2D27A"></span>
            <p class="vb-s">a creative hobby</p></figure>
          <figure class="vb-i vb-polar vb-p2" data-hub="Find it in the Shop"><span class="tack t-gold"></span>
            <img src="/assets/images/hub/cooking.webp" alt="" width="1456" height="1088" loading="lazy"><figcaption>cooking for one</figcaption></figure>
          <figure class="vb-i vb-class" data-hub="Put it on your Calendar"><span class="tack t-teal"></span>
            <p class="vb-k">Fall schedule</p><p class="vb-big sm">Intro to Pottery</p><p class="vb-s">back to school &middot; Tues 6pm</p></figure>
          <figure class="vb-i vb-tag" data-hub="Keep their info in My People"><span class="tack t-rasp"></span>
            <p class="vb-big sm">ADOPT ME</p><p class="vb-s">getting a pet</p></figure>
          <figure class="vb-i vb-card" data-hub="Dream it in My Possibilities"><span class="tack t-gold"></span>
            <p class="vb-big sm">Your Name</p><p class="vb-s">open for business</p><p class="vb-k">a side business</p></figure>
          <figure class="vb-i vb-post" data-hub="Talk it over in Community"><span class="tack t-teal"></span>
            <span class="vb-stamp"></span><p class="vb-k">Greetings from</p><p class="vb-big">the open road</p><p class="vb-s">van life &middot; a tiny home</p></figure>
          <figure class="vb-i vb-friend" data-hub="Meet women who get it in Community"><span class="tack t-gold"></span>
            <p class="vb-hand">coffee with a new friend &middot; Thurs!</p></figure>
          <figure class="vb-i vb-sticky" data-hub="Start in My Possibilities"><span class="tack t-rasp"></span>
            <p class="vb-hand">something completely unexpected</p></figure>
          <div class="vb-hub"><span class="tack t-rasp"></span><span class="tack t-rasp r"></span>
            <p class="jp-title script">Inside the Hub&hellip;</p>
            <ul>
<?php foreach ($areas as $a): ?>              <li><b class="script"><?= $a[0] ?></b> <?= $a[1] ?></li>
<?php endforeach; ?>
            </ul>
          </div>
        </div>
<?php elseif ($look === 'desk'): ?>
        <div class="hk-deskset">
          <figure class="hk-laptop">
            <div class="hk-screen"><img src="/assets/images/hub/hub-home.webp" alt="The Hub's Home page on a laptop: a greeting, this week's calendar, where you left off, and My Possibilities." width="1280" height="800" loading="lazy"></div>
            <div class="hk-base" aria-hidden="true"></div>
          </figure>
          <div class="hk-page hk-note">
            <div class="jp" role="group" aria-label="The areas of the free Hub">
              <img class="jp-tl" src="/assets/images/hub/journal-floral-tl.webp" alt="" width="460" height="470" loading="lazy">
              <img class="jp-br" src="/assets/images/hub/journal-floral-br.webp" alt="" width="542" height="557" loading="lazy">
              <p class="jp-title script">Inside the Hub&hellip;</p>
              <ul class="jp-list">
<?php foreach ($areas as $a): ?>                <li><p><b class="script"><?= $a[0] ?></b> <?= $a[1] ?>.</p></li>
<?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
<?php else: ?>
        <div class="hk-page">
<?php if ($look === 'b'): ?>          <span class="hk-ribbon" aria-hidden="true"></span>
<?php elseif ($look === 'c'): ?>          <span class="hk-tape" aria-hidden="true"></span>
<?php endif; ?>
          <div class="jp" role="group" aria-label="The areas of the free Hub">
            <img class="jp-tl" src="/assets/images/hub/journal-floral-tl.webp" alt="" width="460" height="470" loading="lazy">
            <img class="jp-br" src="/assets/images/hub/journal-floral-br.webp" alt="" width="542" height="557" loading="lazy">
            <p class="jp-title script">Inside the Hub&hellip;</p>
            <ul class="jp-list">
              <li><p><b class="script">My Possibilities</b> explore and plan.</p></li>
              <li><p><b class="script">My Journal</b> your thoughts, with prompts as needed.</p></li>
              <li><p><b class="script">Calendar</b> classes, trips, birthdays.</p></li>
              <li><p><b class="script">My People</b> names, numbers, birthdays.</p></li>
              <li><p><b class="script">My Library</b> all your products, free and paid.</p></li>
              <li><p><b class="script">The Blog</b> my stories, as I go.</p></li>
              <li><p><b class="script">Community</b> women who get it.</p></li>
              <li><p><b class="script">The Shop</b> find freebies and products.</p></li>
            </ul>
          </div>
        </div>
<?php endif; ?>
      </div>
    </div>
<?php elseif ($hubOpt === 'd'): ?>
    <!-- Option D (Idea 1): the six areas written on Cece's floral journal page -->
    <div class="wrap ho ho-d">
      <div class="ho-copy"><h2 id="free-h" class="free-h">A peek at what you&rsquo;ll find in the Hub.</h2>
        <p class="free-line">I add new freebies and products every month.</p></div>
      <div class="jp" role="group" aria-label="The areas of the free Hub">
        <img class="jp-tl" src="/assets/images/hub/journal-floral-tl.webp" alt="" width="460" height="470" loading="lazy">
        <img class="jp-br" src="/assets/images/hub/journal-floral-br.webp" alt="" width="542" height="557" loading="lazy">
        <p class="jp-title script">Inside the Hub&hellip;</p>
        <ul class="jp-list">
          <li><p><b class="script">My Possibilities</b> explore and plan.</p></li>
          <li><p><b class="script">My Journal</b> your thoughts, with prompts as needed.</p></li>
          <li><p><b class="script">Calendar</b> classes, trips, birthdays.</p></li>
          <li><p><b class="script">My People</b> names, numbers, birthdays.</p></li>
          <li><p><b class="script">My Library</b> all your products, free and paid.</p></li>
          <li><p><b class="script">The Blog</b> my stories, as I go.</p></li>
          <li><p><b class="script">Community</b> women who get it.</p></li>
          <li><p><b class="script">The Shop</b> find freebies and products.</p></li>
        </ul>
      </div>
      <div class="peek-side ho-close">
        <h2 id="hub-h" class="sparkle-h"><span class="hl">Where your possibilities</span> <span class="hl">start to <span class="sparkle-word">sparkle<span class="sw-star sw1" aria-hidden="true"></span><span class="sw-star sw2" aria-hidden="true"></span><span class="sw-star sw3" aria-hidden="true"></span></span>.</span></h2>
        <a class="btn" href="<?= $hub ?>">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
<?php else: ?>
    <!-- Option C: words and phone side by side, then the six areas in one calm row -->
    <div class="wrap ho ho-c">
      <div class="ho-top">
        <div class="ho-copy"><?= $head ?></div>
        <?= $phone ?>
      </div>
      <ul class="ho-row">
        <?php foreach ($short as $r): ?><li><?= $ico($r[0]) ?><b><?= $r[1] ?></b><span><?= $r[2] ?></span></li><?php endforeach; ?>
      </ul>
    </div>
<?php endif; ?>
