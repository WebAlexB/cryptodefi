(function () {
  var doc = document;
  var toggle = doc.querySelector('.nav-toggle');
  var nav = doc.getElementById('site-nav');

  function setNav(open) {
    if (!toggle || !nav) return;
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    nav.classList.toggle('is-open', !!open);
    doc.documentElement.classList.toggle('nav-open', !!open);
  }

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') !== 'true';
      setNav(open);
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setNav(false);
    });
  }

  var slider = doc.querySelector('[data-slider]');
  if (!slider) return;

  var track = slider.querySelector('[data-slider-track]');
  var prev = slider.querySelector('[data-slider-prev]');
  var next = slider.querySelector('[data-slider-next]');
  var dotsWrap = slider.querySelector('[data-slider-dots]');
  var slides = slider.querySelectorAll('.slider__slide');

  if (!track || !slides.length) return;

  var index = 0;
  var timer = null;
  var total = slides.length;

  function renderDots() {
    if (!dotsWrap) return;
    dotsWrap.innerHTML = '';
    for (var i = 0; i < total; i++) {
      var b = doc.createElement('button');
      b.type = 'button';
      b.className = 'dot' + (i === index ? ' is-active' : '');
      b.setAttribute('aria-label', 'Slide ' + (i + 1));
      (function (n) {
        b.addEventListener('click', function () { go(n); });
      })(i);
      dotsWrap.appendChild(b);
    }
  }

  function go(n) {
    index = (n + total) % total;
    track.style.transform = 'translateX(' + (-index * 100) + '%)';
    renderDots();
    restart();
  }

  function restart() {
    if (timer) clearInterval(timer);
    timer = setInterval(function () { go(index + 1); }, 5500);
  }

  if (prev) prev.addEventListener('click', function () { go(index - 1); });
  if (next) next.addEventListener('click', function () { go(index + 1); });

  renderDots();
  restart();
})();