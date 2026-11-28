document.querySelector('[data-burger]')?.addEventListener('click', function () {
  const open = document.querySelector('[data-nav]').classList.toggle('open');
  this.setAttribute('aria-expanded', String(open));
});

document.querySelectorAll('[data-carousel]').forEach(function (root) {
  const slides = Array.from(root.querySelectorAll('.slide'));
  const dots = Array.from(root.querySelectorAll('[data-dot]'));
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let i = 0, timer = null, startX = null;

  function show(n) {
    i = (n + slides.length) % slides.length;
    slides.forEach(function (s, k) {
      const on = k === i;
      s.classList.toggle('active', on);
      s.setAttribute('aria-hidden', String(!on));
      s.querySelectorAll('a').forEach(function (a) { a.tabIndex = on ? 0 : -1; });
    });
    dots.forEach(function (d, k) { d.classList.toggle('active', k === i); });
  }
  function play() { stop(); if (!reduce) timer = setInterval(function () { show(i + 1); }, 5000); }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }

  root.querySelector('[data-prev]').addEventListener('click', function () { show(i - 1); play(); });
  root.querySelector('[data-next]').addEventListener('click', function () { show(i + 1); play(); });
  dots.forEach(function (d) { d.addEventListener('click', function () { show(Number(d.dataset.dot)); play(); }); });
  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', play);
  root.addEventListener('focusin', stop);
  root.addEventListener('focusout', play);
  root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
  root.addEventListener('touchend', function (e) {
    if (startX === null) return;
    const dx = e.changedTouches[0].clientX - startX;
    startX = null;
    if (Math.abs(dx) > 40) { show(i + (dx < 0 ? 1 : -1)); play(); }
  });
  document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });
  play();
});
