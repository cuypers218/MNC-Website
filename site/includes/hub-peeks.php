<?php
// Five preview ideas for the "peek at the Hub" section (?look=stack|close|strip|peek|scene).
// Same words, same three squares (Explore / Plan / Talk it over) inside one wide white container.
// Freebies live inside the squares: Quiz + 6pm Cheat Sheet under Explore, Pick Your Mood under Talk it over.
// Preview only. Nothing here is live until Cece picks one.
$H = '/assets/images/hub/';
$peekNames = ['simple' => '0 &middot; Simple', 'stack' => '1 &middot; Paper stack', 'close' => '2 &middot; Close-ups', 'strip' => '3 &middot; One picture', 'peek' => '4 &middot; Tap to peek', 'scene' => '5 &middot; Watercolor'];

// Shared Hub pieces, drawn in the Hub's own look.
$poss = function ($cls = '') use ($H) {
  return '<img class="hp-poss ' . $cls . '" src="' . $H . 'my-possibilities-page.webp" alt="The My Possibilities page from the Hub, with spaces for a brain dump, little things to try and bigger someday ideas." width="640" height="827" loading="lazy">';
};
$week = function ($cls = '') {
  return '<div class="hp-week ' . $cls . '" role="img" aria-label="A week in the Hub calendar with a garage sale, a pottery class and a weekend at the coast written in.">'
    . '<p class="hp-week-h"><span class="hp-cal" aria-hidden="true"></span>This week</p>'
    . '<ul><li><b>Thu</b><span></span></li>'
    . '<li class="on"><b>Sat</b><span>Garage sale, 8am</span></li>'
    . '<li><b>Sun</b><span></span></li>'
    . '<li class="on"><b>Tue</b><span>Pottery class</span></li>'
    . '<li class="on c2"><b>Fri</b><span>Weekend at the coast</span></li></ul></div>';
};
$note = function ($cls = '') {
  return '<div class="hp-note ' . $cls . '" role="img" aria-label="A conversation card in the Hub asking what you did with the extra bedroom, with a space to write a reply.">'
    . '<p class="hp-note-k">Talk it over</p>'
    . '<p class="hp-note-q">What did you do with the extra bedroom?</p>'
    . '<p class="hp-note-r">Write your reply&hellip;</p></div>';
};
$plans = function ($cls = '') {
  return '<div class="hp-plans ' . $cls . '">'
    . '<img src="/assets/images/garage-sale-planner-cover.jpg" alt="Garage Sale Planner" width="966" height="730" loading="lazy">'
    . '<img src="/assets/images/cooking-for-one-cover.jpg" alt="Cooking for One Planner" width="1200" height="800" loading="lazy"></div>';
};
$free = function ($name, $cls = '') { return '<span class="hp-free ' . $cls . '"><em>Free</em> ' . $name . '</span>'; };
$F = ['quiz' => 'Empty Nester Quiz', 'six' => 'The 6pm Cheat Sheet', 'mood' => 'Pick Your Mood coloring'];
?>
<?php if ($lookPreview): ?>
    <nav class="hk-switch" aria-label="Preview looks"><span>Preview</span>
      <?php foreach ($peekNames as $k => $n): ?><a href="?look=<?= $k ?>#possible"<?= $k === $look ? ' aria-current="true"' : '' ?>><?= $n ?></a><?php endforeach; ?>
    </nav>
<?php endif; ?>
    <div class="wrap px hp hp-<?= $look ?>">
      <header class="px-head">
        <?php if ($look === 'simple'): ?><p class="script label">Inside the Hub</p><?php endif; ?>
        <h2 id="free-h" class="free-h">Here&rsquo;s what you can do inside the Hub.</h2>
        <p class="free-line">I add new freebies and products every month.</p>
      </header>

<?php if ($look === 'simple'): /* The live version: a real look at My Possibilities, with what else is inside beside it. */
  $deskShot = is_file(__DIR__ . '/../assets/images/hub/my-possibilities-hub.png'); ?>
      <div class="sm-split<?= $deskShot ? ' has-desk' : '' ?>">
        <figure class="sm-shot">
<?php if ($deskShot): ?>
          <div class="sm-browser">
            <div class="sm-bar" aria-hidden="true"><span></span><span></span><span></span><em>hub.mynestchapter.com</em></div>
            <img class="sm-desk" src="<?= $H ?>my-possibilities-hub.png" width="1452" height="918" alt="The My Possibilities page in the Hub, with spaces for a possibility brain dump, little things to try, bigger someday ideas, what keeps calling to me, and one small step I could take." loading="lazy">
          </div>
<?php endif; ?>
          <div class="sm-phone phone-frame"><img src="<?= $H ?>my-possibilities-phone.webp?v=10" alt="My Possibilities in the Hub on a phone: a lined page that asks what could I try, learn, revisit, or change." width="600" height="1154" loading="lazy"></div>
          <figcaption>My Possibilities, inside the Hub</figcaption>
        </figure>
        <ul class="sm-list">
          <li>
            <img class="sm-ico" src="<?= $H ?>icons/sketch-possibilities.webp" alt="" width="96" height="96" loading="lazy">
            <div><h3 class="hp-verb">Explore what&rsquo;s possible.</h3>
            <p>Freebies, resources and products to try, like the My Possibilities page.</p></div>
          </li>
          <li>
            <img class="sm-ico" src="<?= $H ?>icons/sketch-calendar.webp" alt="" width="96" height="96" loading="lazy">
            <div><h3 class="hp-verb">Plan your days.</h3>
            <p>A calendar for your weekends, a journal to write out what you want to do, and your contacts, for when you want to plan a day with a friend.</p></div>
          </li>
          <li>
            <img class="sm-ico" src="<?= $H ?>icons/sketch-living-room.webp" alt="" width="96" height="96" loading="lazy">
            <div><h3 class="hp-verb">Talk it over.</h3>
            <p>The Living Room, where women in this same chapter talk things over together.</p></div>
          </li>
        </ul>
      </div>

<?php elseif ($look === 'stack'): /* 1 · A neat paper stack per square */ ?>
      <ul class="hp-box st">
        <li class="st-sq">
          <div class="st-pile">
            <span class="st-under st-u1"><?= $F['six'] ?></span>
            <span class="st-under st-u2"><?= $F['quiz'] ?></span>
            <div class="st-top"><?= $poss() ?></div>
          </div>
          <p class="hp-verb">Explore</p>
          <p class="hp-inside">Free inside: <?= $F['quiz'] ?> &middot; <?= $F['six'] ?></p>
        </li>
        <li class="st-sq">
          <div class="st-pile">
            <span class="st-under st-u1 st-img"><img src="/assets/images/cooking-for-one-cover.jpg" alt="" loading="lazy"></span>
            <span class="st-under st-u2 st-img"><img src="/assets/images/garage-sale-planner-cover.jpg" alt="" loading="lazy"></span>
            <div class="st-top st-paper"><?= $week() ?></div>
          </div>
          <p class="hp-verb">Plan</p>
          <p class="hp-inside">Calendar &middot; Garage Sale and Cooking for One planners</p>
        </li>
        <li class="st-sq">
          <div class="st-pile">
            <span class="st-under st-u2"><?= $F['mood'] ?></span>
            <div class="st-top st-paper"><?= $note() ?></div>
          </div>
          <p class="hp-verb">Talk it over</p>
          <p class="hp-inside">Free inside: <?= $F['mood'] ?></p>
        </li>
      </ul>

<?php elseif ($look === 'close'): /* 2 · Tight, tilted close-ups with luggage tags */ ?>
      <ul class="hp-box cl">
        <li class="cl-sq">
          <div class="cl-shot cl-poss"><?= $poss() ?></div>
          <div class="cl-tags"><?= $free($F['quiz'], 'hp-tag') ?><?= $free($F['six'], 'hp-tag') ?></div>
          <p class="hp-verb">Explore</p>
        </li>
        <li class="cl-sq">
          <div class="cl-shot cl-cal"><?= $week('big') ?></div>
          <p class="hp-verb">Plan</p>
        </li>
        <li class="cl-sq">
          <div class="cl-shot cl-talk"><?= $note('big') ?></div>
          <div class="cl-tags"><?= $free($F['mood'], 'hp-tag') ?></div>
          <p class="hp-verb">Talk it over</p>
        </li>
      </ul>

<?php elseif ($look === 'strip'): /* 3 · One watercolor table behind three windows */ ?>
      <div class="hp-box sp">
        <div class="sp-scroll">
          <div class="sp-scene">
            <span class="sp-tab sp-t1">Explore</span><span class="sp-tab sp-t2">Plan</span><span class="sp-tab sp-t3">Talk it over</span>
            <?= $poss('sp-poss') ?>
            <?= $free($F['quiz'], 'hp-tag sp-f1') ?><?= $free($F['six'], 'hp-tag sp-f2') ?>
            <img class="sp-pen" src="<?= $H ?>pen.webp" alt="" loading="lazy">
            <?= $week('sp-week') ?>
            <?= $note('sp-note') ?>
            <?= $free($F['mood'], 'hp-tag sp-f3') ?>
            <span class="sp-bar sp-b1" aria-hidden="true"></span><span class="sp-bar sp-b2" aria-hidden="true"></span>
          </div>
        </div>
      </div>

<?php elseif ($look === 'peek'): /* 4 · Icon face; hover or tap slides the real Hub piece into view */ ?>
      <ul class="hp-box pe" data-pe>
        <li class="pe-sq">
          <button type="button" class="pe-btn" aria-expanded="false">
            <span class="pe-under"><?= $poss('pe-poss') ?><span class="pe-frees"><?= $free($F['quiz']) ?><?= $free($F['six']) ?></span></span>
            <span class="pe-face"><img src="<?= $H ?>icons/sketch-possibilities.webp" alt="" width="96" height="96"><span class="hp-verb">Explore</span><span class="pe-hint">Peek</span></span>
          </button>
        </li>
        <li class="pe-sq">
          <button type="button" class="pe-btn" aria-expanded="false">
            <span class="pe-under"><?= $week('pe-week') ?><?= $plans('pe-plans') ?></span>
            <span class="pe-face"><img src="<?= $H ?>icons/sketch-calendar.webp" alt="" width="96" height="96"><span class="hp-verb">Plan</span><span class="pe-hint">Peek</span></span>
          </button>
        </li>
        <li class="pe-sq">
          <button type="button" class="pe-btn" aria-expanded="false">
            <span class="pe-under"><?= $note('pe-note') ?><span class="pe-frees"><?= $free($F['mood']) ?></span></span>
            <span class="pe-face"><img src="<?= $H ?>icons/sketch-living-room.webp" alt="" width="96" height="96"><span class="hp-verb">Talk it over</span><span class="pe-hint">Peek</span></span>
          </button>
        </li>
      </ul>
      <script>
      (function () {
        document.querySelectorAll('[data-pe] .pe-btn').forEach(function (b) {
          b.addEventListener('click', function () { b.setAttribute('aria-expanded', b.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'); });
        });
      })();
      </script>

<?php else: /* scene · 5 · Watercolor scenes with one Hub piece laid on the table */ ?>
      <ul class="hp-box sc">
        <li class="sc-sq">
          <div class="sc-art"><img class="sc-bg" src="<?= $H ?>workbook.webp" alt="" loading="lazy"><?= $poss('sc-poss') ?><span class="sc-tags"><?= $free($F['quiz'], 'hp-tag') ?><?= $free($F['six'], 'hp-tag') ?></span></div>
          <p class="hp-verb">Explore</p>
        </li>
        <li class="sc-sq">
          <div class="sc-art"><img class="sc-bg" src="<?= $H ?>garage-sale.webp" alt="" loading="lazy"><?= $week('sc-week') ?></div>
          <p class="hp-verb">Plan</p>
        </li>
        <li class="sc-sq">
          <div class="sc-art"><img class="sc-bg sc-talk" src="<?= $H ?>talk-table.webp" alt="" loading="lazy"><?= $note('sc-note') ?><span class="sc-tags"><?= $free($F['mood'], 'hp-tag') ?></span></div>
          <p class="hp-verb">Talk it over</p>
        </li>
      </ul>
<?php endif; ?>

      <div class="px-cta">
        <p id="hub-h" class="sparkle-h px-sparkle">Where your possibilities start to <span class="sparkle-word">sparkle</span>.</p>
        <a class="btn" href="<?= $hub ?>">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
