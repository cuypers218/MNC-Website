// Product pictures: arrows, small pictures and tap to enlarge. Without this script the row still swipes.
(function () {
  var g = document.querySelector('[data-pics]');
  if (!g) return;
  var row = g.querySelector('.p-row'), slides = row.children;
  var thumbs = g.querySelectorAll('.p-thumbs button'), arrows = g.querySelectorAll('.p-arrow');
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var now = 0;
  function mark(i) {
    now = i;
    thumbs.forEach(function (b, n) { b.setAttribute('aria-current', n === i ? 'true' : 'false'); });
  }
  function go(i) {
    i = (i + slides.length) % slides.length;
    row.scrollTo({ left: i * row.clientWidth, behavior: calm ? 'auto' : 'smooth' });
    mark(i);
  }
  thumbs.forEach(function (b, n) { b.addEventListener('click', function () { go(n); }); });
  arrows.forEach(function (b) { b.addEventListener('click', function () { go(now + Number(b.dataset.step)); }); });
  var t;
  row.addEventListener('scroll', function () {
    clearTimeout(t);
    t = setTimeout(function () { mark(Math.round(row.scrollLeft / row.clientWidth)); }, 90);
  }, { passive: true });
  window.addEventListener('resize', function () { row.scrollLeft = now * row.clientWidth; });

  var box = document.querySelector('.p-big');
  if (!box || !box.showModal) return;
  var big = box.querySelector('img');
  row.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    e.preventDefault();
    big.src = a.href; big.alt = a.querySelector('img').alt;
    box.showModal();
  });
  box.addEventListener('click', function () { box.close(); });
})();
