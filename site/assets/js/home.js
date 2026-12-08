// Little moments of fun on the one-page site.
// A trail of tiny stars follows the mouse anywhere on the page, and sparkles pop off the Join buttons.
// On phones, a tap makes a small burst instead.
// Everything is skipped for people who ask their device for less motion.
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reduce) return;

  // Sparkles.
  // 'gold' and 'teal' draw metallic, glinting sparkles (see .spark.gold / .spark.teal in homepage.css)
  var colors = ['#63D1D2', '#F49B8F', '#FFB0A5', '#8DDEDF', '#B00C60', '#F49B8F', '#63D1D2', 'gold', 'gold'];
  var live = 0, last = 0, lx = 0, ly = 0;

  function spark(x, y, spread, palette, big, fleck, life) {
    if (live > 90) return;
    var s = document.createElement('span');
    var size = fleck ? 3 + Math.random() * 5 : big ? 9 + Math.random() * 14 : 6 + Math.random() * 9;
    var angle = Math.random() * Math.PI * 2;
    var dist = spread ? 20 + Math.random() * spread : 6 + Math.random() * 14;
    s.className = fleck ? 'spark fleck' : 'spark';
    s.style.left = x + 'px';
    s.style.top = y + 'px';
    var pal = palette || colors;
    var c = pal[(Math.random() * pal.length) | 0];
    if (c === 'gold' || c === 'teal') s.className += ' ' + c; else s.style.background = c;
    if (life) { s.style.setProperty('--life', life + 's'); s.style.animationDuration = /gold|teal/.test(s.className) ? '' : life + 's'; }
    s.style.setProperty('--sz', size.toFixed(1) + 'px');
    s.style.setProperty('--dx', (Math.cos(angle) * dist).toFixed(1) + 'px');
    s.style.setProperty('--dy', (Math.sin(angle) * dist + (spread ? 0 : 16)).toFixed(1) + 'px');
    document.body.appendChild(s);
    live++;
    var gone = false;
    function done() { if (gone) return; gone = true; s.remove(); live--; }
    s.addEventListener('animationend', done);
    setTimeout(done, (life || 0.9) * 1000 + 400);
  }

  // Metallic light teal sparkles pop off the Join buttons when she hovers (or taps on a phone).
  Array.prototype.forEach.call(document.querySelectorAll('a.btn'), function (btn) {
    var lastPop = 0;
    function pop() {
      var now = Date.now();
      if (now - lastPop < 700) return;
      lastPop = now;
      var r = btn.getBoundingClientRect();
      for (var i = 0; i < 12; i++) {
        var x = r.left + window.scrollX + Math.random() * r.width;
        var y = r.top + window.scrollY + (i % 2 ? r.height - 2 : 2);
        spark(x, y, 38, ['teal', 'teal', 'teal', '#F49B8F'], false, i % 3 !== 0, 0.9);
      }
    }
    btn.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') pop(); });
    btn.addEventListener('pointerdown', pop);
  });

  document.addEventListener('pointermove', function (e) {
    if (e.pointerType !== 'mouse') return;
    var now = performance.now();
    var moved = Math.abs(e.pageX - lx) + Math.abs(e.pageY - ly);
    if (now - last < 38 || moved < 10) return;
    last = now; lx = e.pageX; ly = e.pageY;
    spark(e.pageX, e.pageY, 0);
  });
  document.addEventListener('pointerdown', function (e) {
    if (e.pointerType === 'mouse') return;
    for (var i = 0; i < 8; i++) spark(e.pageX, e.pageY, 34);
  });
})();

// Ad labels: when someone arrives from an ad link (utm_source, utm_campaign...),
// carry those labels onto every Hub link so the Hub can see which ad brought each new member.
// No cookies, no trackers: the labels only ride along in the link she clicks.
(function () {
  var here = new URLSearchParams(window.location.search), keep = [];
  here.forEach(function (v, k) { if (/^utm_(source|medium|campaign|content|term)$/.test(k) && v) keep.push([k, v.slice(0, 100)]); });
  if (!keep.length) return;
  document.querySelectorAll('a[href^="https://hub.mynestchapter.com"]').forEach(function (a) {
    var u = new URL(a.href);
    keep.forEach(function (p) { u.searchParams.set(p[0], p[1]); });
    a.href = u.toString();
  });
})();
