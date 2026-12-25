<?php
// Homepage (launched Nov 16 2026): warm white page with flowing coral bands.
// Coral leads; lagoon and raspberry are small sparkle pops.
// Story order, top to bottom: who I am -> what's possible -> where it lives (the Hub)
// -> things I made -> my story -> your next step.
$hub = 'https://hub.mynestchapter.com/';
$login = $hub . '?mode=login';
$shop = '/shop/';
$star = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0l2.6 9.4L24 12l-9.4 2.6L12 24l-2.6-9.4L0 12l9.4-2.6z"/></svg>';
?><!DOCTYPE html>
<html lang="en" data-lead="blush">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Solo mom. Empty nest. Now what? | My Nest Chapter</title>
<meta name="description" content="My Nest Chapter is a free Hub for single and solo moms in the empty nest chapter: a place to plan, explore, connect, and discover what's possible.">
<link rel="canonical" href="https://mynestchapter.com/">
<meta property="og:title" content="Solo mom. Empty nest. Now what?">
<meta property="og:description" content="A free Hub for single and solo moms in the empty nest chapter.">
<meta property="og:url" content="https://mynestchapter.com/">
<meta property="og:image" content="https://mynestchapter.com/assets/images/share-my-nest-chapter.jpg">
<meta property="og:type" content="website">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<script type="application/ld+json">
{"@context":"https://schema.org","@graph":[
 {"@type":"Organization","@id":"https://mynestchapter.com/#org","name":"My Nest Chapter","url":"https://mynestchapter.com/","logo":"https://mynestchapter.com/assets/images/apple-touch-icon.png","email":"cece@mynestchapter.com","founder":{"@type":"Person","name":"Cece"}},
 {"@type":"WebSite","@id":"https://mynestchapter.com/#site","name":"My Nest Chapter","url":"https://mynestchapter.com/","publisher":{"@id":"https://mynestchapter.com/#org"},"description":"A free Hub for single and solo moms in the empty nest chapter: a place to plan, explore, connect, and discover what's possible."},
 {"@type":"FAQPage","@id":"https://mynestchapter.com/#faq","mainEntity":[{"@type": "Question", "name": "What is My Nest Chapter?", "acceptedAnswer": {"@type": "Answer", "text": "A free Hub for single and solo moms in the empty nest chapter: a place to plan, explore, connect, and discover what's possible."}}, {"@type": "Question", "name": "Who is it for?", "acceptedAnswer": {"@type": "Answer", "text": "Single and solo moms whose kids have grown up and moved out, and who are wondering what's next."}}, {"@type": "Question", "name": "Is it free?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. Joining the Hub is free, and no card is needed. The planners and workbooks in the Shop cost money, and each one shows its price."}}, {"@type": "Question", "name": "What can I do in the Hub?", "acceptedAnswer": {"@type": "Answer", "text": "Plan your weekends on a calendar, write in a journal, keep your contacts, try the freebies, and talk things over in The Living Room with women in this same chapter."}}, {"@type": "Question", "name": "Do I need to download an app?", "acceptedAnswer": {"@type": "Answer", "text": "No. The Hub opens in the web browser on your phone, tablet, or computer."}}, {"@type": "Question", "name": "Who made it?", "acceptedAnswer": {"@type": "Answer", "text": "I'm Cece. I raised my kids mostly on my own. When they grew up and moved out, I didn't know what was next, so I made a place with everything I wanted back then."}}]}
]}
</script>
<link rel="stylesheet" href="/assets/css/homepage.css?v=11">
<script>document.documentElement.classList.add('js')</script>
<script src="/assets/js/home.js?v=20261225b" defer></script>
<!-- Visit counts (Umami): no cookies. Named on the Privacy page. -->
<script defer src="https://cloud.umami.is/script.js" data-website-id="035bea77-146e-4093-99c3-b75c4420ad9b" data-domains="mynestchapter.com"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <filter id="wash" x="-50%" y="-50%" width="200%" height="200%">
    <feTurbulence type="fractalNoise" baseFrequency="0.011" numOctaves="4" seed="11" result="noise"/>
    <feDisplacementMap in="SourceGraphic" in2="noise" scale="55" xChannelSelector="R" yChannelSelector="G" result="bled"/>
    <feGaussianBlur in="bled" stdDeviation="12"/>
  </filter>
</svg>

<?php $navCurrent = ''; $navHub = $hub; $navOnHome = true; require __DIR__ . '/includes/site-nav.php'; ?>

<main id="main">

  <!-- 1. Head: who I am, and the question -->
  <section class="hero">
    <div class="wrap hero-in">
      <div class="hero-copy">
        <span class="cf cf-a" style="top:-34px;left:56%"><?= $star ?></span>
        <span class="cf cf-b sm" style="top:-6px;left:64%"><?= $star ?></span>
        <h1><span class="l1">Solo mom. <span class="keep">Empty nest.</span></span> <span class="nw">Now what<span class="q">?</span> <em>Anything!</em></span></h1>
        <p class="lead">This chapter is wide open and full of possibilities.</p>
        <p class="lead hub-line">Start finding yours in the free My Nest Chapter Hub, a place to <b>plan</b>, <b>explore</b>, <b>connect</b>, and <b>discover</b> what&rsquo;s possible with women who get it.</p>
        <div class="cta-row">
          <a class="btn" href="<?= $hub ?>" data-umami-event="Join the Hub click">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
          <a class="text-link" href="#possible">Take a peek inside</a>
        </div>
        <p class="free-note">Free to join. No card needed.</p>
      </div>
      <figure class="hero-note">
        <span class="cf cf-c" style="top:-18px;right:6%"><?= $star ?></span>
        <aside class="note" aria-label="Possibilities">
          <span class="cf cf-b" style="top:-16px;left:-14px"><?= $star ?></span>
          <p class="note-title">Possibilities&hellip;</p>
          <ul class="note-list">
            <li><span class="star s-1" aria-hidden="true"></span>travel</li>
            <li><span class="star s-2" aria-hidden="true"></span>a new friendship</li>
            <li><span class="star s-3" aria-hidden="true"></span>back to school</li>
            <li><span class="star s-1" aria-hidden="true"></span>getting a pet</li>
            <li><span class="star s-2" aria-hidden="true"></span>a home refresh</li>
            <li><span class="star s-3" aria-hidden="true"></span>a new career</li>
            <li><span class="star s-1" aria-hidden="true"></span>a garage sale</li>
            <li><span class="star s-1" aria-hidden="true"></span>volunteering</li>
            <li><span class="star s-2" aria-hidden="true"></span>van life</li>
            <li><span class="star s-1" aria-hidden="true"></span>a tiny home</li>
            <li><span class="star s-3" aria-hidden="true"></span>a creative hobby</li>
            <li><span class="star s-1" aria-hidden="true"></span>a side business</li>
            <li><span class="star s-2" aria-hidden="true"></span>a road trip</li>
            <li><span class="star s-3" aria-hidden="true"></span>cooking for one</li>
            <li class="raspberry"><span class="star s-rasp" aria-hidden="true"></span>something completely unexpected</li>
          </ul>
        </aside>
      </figure>
    </div>
  </section>

  <!-- 1b. Why I'm here: one solid coral box on white -->
  <section class="why" aria-labelledby="why-h">
    <div class="wrap">
      <div class="why-box">
        <p class="script label">From Cece</p>
        <h2 id="why-h">I&rsquo;m not here to tell you what your next chapter should be. I&rsquo;m here to help you discover what&rsquo;s possible.</h2>
      </div>
    </div>
  </section>

  <!-- 2. A peek inside the Hub: the phone hangs over into the coral band -->
  <section class="band band-tint chapters peek wave-bottom hub-one" id="possible" aria-labelledby="free-h">
<?php include __DIR__ . '/includes/hub-inside.php'; ?>
  </section>

  <!-- 3b. One freebie to start with -->
  <section class="free-pick" aria-labelledby="someday-h">
    <div class="wrap">
      <div class="fp-split">
        <div class="fp-text">
          <p class="script label">Free in the Hub</p>
          <h2 id="someday-h">Start your Someday List.</h2>
          <p class="fp-line">The things you keep saying you&rsquo;ll do someday, written down in one place. It takes about five minutes.</p>
          <a class="btn" href="<?= $hub ?>" data-umami-event="Join the Hub click">Join free and start yours <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="fp-art" aria-hidden="true">
          <div class="fp-paper">
            <span class="fp-tape"></span>
            <ul class="fp-words"><li>Someday&hellip;</li><li>take a pottery class</li><li>see the coast</li><li>learn to paint</li><li>host a dinner</li></ul>
          </div>
        </div>
      </div>
      </div>
    </div>
  </section>

  <!-- 4. My story -->
  <section class="about" id="about" aria-labelledby="about-h">
    <span class="splash sp-3" aria-hidden="true"></span>
    <div class="wrap about-in">
      <div class="about-side">
        <p class="script label">About me</p>
        <h2 id="about-h">Hi, I&rsquo;m Cece.</h2>
        <figure class="about-photo"><img src="/assets/images/cece-portrait.jpg" alt="Portrait of Cece, with her red hair pinned up and her glasses on" width="640" height="800" loading="lazy"></figure>
      </div>
      <div class="about-copy">
        <p>I raised my kids mostly on my own. When they grew up and moved out, I didn&rsquo;t know what to do with myself. I didn&rsquo;t know who I was anymore, and I didn&rsquo;t know what was next.</p>
        <p class="about-turn">Then it dawned on me. Everything was possible.</p>
        <p>I don&rsquo;t want other single moms to be left wondering where to start after their kids leave. So I made a place with everything I wanted back then, all in one spot, to help you start on your next possibility.</p>
        <p class="script sign">Cece</p>
      </div>
    </div>
  </section>

  <!-- 5. Things I made -->
  <section class="band band-tint made" aria-labelledby="made-h">
    <span class="splash sp-2" aria-hidden="true"></span>
    <div class="wrap">
      <div class="sec-head">
        <p class="script label">In the Hub Shop</p>
        <h2 id="made-h">Roadmaps for some of your possibilities.</h2>
        <p>Planners and guides I made, each one a way into a possibility on that list. They live in the Hub Shop, so anything you buy stays in your Library.</p>
      </div>
      <div class="products">
        <a class="product" href="<?= $shop ?>garage-sale">
          <div class="p-txt"><h3>Garage Sale Planner</h3><p>Their old rooms could be anything now.</p><p class="p-go"><span class="p-price">$14.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>cooking">
          <div class="p-txt"><h3>Cooking for One</h3><p>It&rsquo;s 6pm, and dinner is all yours.</p><p class="p-go"><span class="p-price">$19.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>someday-companion">
          <div class="p-txt"><h3>The Someday List Companion</h3><p>Goes deeper than the free Someday List, so someday can start now.</p><p class="p-go"><span class="p-price">$4.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>workbook">
          <div class="p-txt"><h3>Now What? Workbook</h3><p>For when you want to write out where you are, one page at a time.</p><p class="p-go"><span class="p-price">$9.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>goals-habits">
          <div class="p-txt"><h3>Empty Nest Goals &amp; Habits Bundle</h3><p>What do you want your days to look like now?</p><p class="p-go"><span class="p-price">$17.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>room-rental">
          <div class="p-txt"><h3>The Room Rental Guide</h3><p>For when you&rsquo;re ready to share your home, for a little company or a little extra income.</p><p class="p-go"><span class="p-price">$14.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>weekend-jar">
          <div class="p-txt"><h3>The Weekend Idea Jar</h3><p>Two jars of weekend ideas, one for going out and one for staying in.</p><p class="p-go"><span class="p-price">$7.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>where-to-next">
          <div class="p-txt"><h3>Where to Next?</h3><p>A weekend getaway planner for one, from picking a place to packing your bag.</p><p class="p-go"><span class="p-price">$14.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>when-your-house-gets-quiet">
          <div class="p-txt"><h3>When Your House Gets Quiet</h3><p>A gentle support workbook for the harder days of the empty nest.</p><p class="p-go"><span class="p-price">$4.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>beautiful-seasons">
          <div class="p-txt"><h3>Beautiful Seasons Coloring Book</h3><p>Twenty cozy scenes to print and color, from a snowy cabin to a camper in the woods.</p><p class="p-go"><span class="p-price">$4.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>gen-x-girls-we-used-to-be">
          <div class="p-txt"><h3>Gen X: The Girls We Used to Be Coloring Book</h3><p>Thirty scenes from the 70s, 80s and 90s, from the roller rink to the record store.</p><p class="p-go"><span class="p-price">$4.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>a-world-of-possibilities">
          <div class="p-txt"><h3>A World of Possibilities Coloring Book</h3><p>Twenty scenes of things you might love to try, from a pottery studio to a night of stargazing.</p><p class="p-go"><span class="p-price">$4.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>my-year-my-way">
          <div class="p-txt"><h3>My Year, My Way</h3><p>A 2027 planner for goals, gratitude and small daily rhythms.</p><p class="p-go"><span class="p-price">$5.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>discover-sewing">
          <div class="p-txt"><h3>Discover Sewing</h3><p>A beginner sewing set with 12 projects, full-size patterns and My Sewing Studio.</p><p class="p-go"><span class="p-price">$8.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
        <a class="product" href="<?= $shop ?>discover-crochet">
          <div class="p-txt"><h3>Discover Crochet</h3><p>A beginner crochet set with 12 easy projects, printable patterns and My Crochet Studio.</p><p class="p-go"><span class="p-price">$8.99</span> See what&rsquo;s inside <span aria-hidden="true">&rarr;</span></p></div>
        </a>
      </div>
    </div>
  </section>

  <!-- 5b. Plain questions and answers: for readers, search engines and AI tools -->
  <section class="faq" id="questions" aria-labelledby="faq-h">
    <div class="wrap">
      <h2 id="faq-h">Questions you might have.</h2>
      <div class="faq-grid">
        <div class="faq-item">
          <h3>What is My Nest Chapter?</h3>
          <p>A free Hub for single and solo moms in the empty nest chapter: a place to plan, explore, connect, and discover what&rsquo;s possible.</p>
        </div>
        <div class="faq-item">
          <h3>Who is it for?</h3>
          <p>Single and solo moms whose kids have grown up and moved out, and who are wondering what&rsquo;s next.</p>
        </div>
        <div class="faq-item">
          <h3>Is it free?</h3>
          <p>Yes. Joining the Hub is free, and no card is needed. The planners and workbooks in the Shop cost money, and each one shows its price.</p>
        </div>
        <div class="faq-item">
          <h3>What can I do in the Hub?</h3>
          <p>Plan your weekends on a calendar, write in a journal, keep your contacts, try the freebies, and talk things over in The Living Room with women in this same chapter.</p>
        </div>
        <div class="faq-item">
          <h3>Do I need to download an app?</h3>
          <p>No. The Hub opens in the web browser on your phone, tablet, or computer.</p>
        </div>
        <div class="faq-item">
          <h3>Who made it?</h3>
          <p>I&rsquo;m Cece. I raised my kids mostly on my own. When they grew up and moved out, I didn&rsquo;t know what was next, so I made a place with everything I wanted back then.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. Feet: your next step -->
  <section class="band band-bold closing">
    <span class="cf cf-a" style="top:18%;left:9%"><?= $star ?></span>
    <span class="cf cf-c sm" style="top:30%;left:14%"><?= $star ?></span>
    <span class="cf cf-b" style="bottom:24%;right:10%"><?= $star ?></span>
    <span class="cf cf-c" style="top:22%;right:15%"><?= $star ?></span>
    <span class="cf cf-a sm" style="bottom:30%;left:18%"><?= $star ?></span>
    <span class="cf cf-b sm" style="bottom:16%;right:19%"><?= $star ?></span>
    <div class="wrap closing-in">
      <h2>Your life is yours. Your next chapter is yours. And you get to decide what happens next.</h2>
      <a class="btn btn-on-bold" href="<?= $hub ?>" data-umami-event="Join the Hub click">Join the free Hub <span aria-hidden="true">&rarr;</span></a>
      <p class="free-note">Free to join. No card needed.</p>
      <p class="small">Already a member? <a href="<?= $login ?>">Log in</a></p>
    </div>
  </section>

</main>

<footer class="foot">
  <div class="wrap foot-in">
    <p class="brand">My Nest <span>Chapter</span></p>
    <p>Solo mom. Empty nest. Now what?</p>
    <p class="fine"><a href="mailto:cece@mynestchapter.com">cece@mynestchapter.com</a><span class="sep" aria-hidden="true">&middot;</span><a href="/shop">Shop</a><span class="sep" aria-hidden="true">&middot;</span><a href="/freebies">Freebies</a><span class="sep" aria-hidden="true">&middot;</span><a href="/blog">Blog</a><span class="sep" aria-hidden="true">&middot;</span><a href="/privacy">Privacy</a><span class="sep" aria-hidden="true">&middot;</span><span>&copy; <?= date('Y') ?> My Nest Chapter</span></p>
  </div>
</footer>
</body>
</html>