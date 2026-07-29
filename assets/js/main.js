/* =================================================================
   High Pressure Cables Factory — interactions
   ================================================================= */
(function () {
  'use strict';

  const $  = (s, c) => (c || document).querySelector(s);
  const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));

  /* ---------- Mobile navigation ---------- */
  const nav     = $('#nav');
  const toggle  = $('#navToggle');
  const closeBt = $('#navClose');
  const overlay = $('#navOverlay');

  function openNav() {
    nav.classList.add('is-open');
    overlay.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeNav() {
    nav.classList.remove('is-open');
    overlay.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  toggle  && toggle.addEventListener('click', openNav);
  closeBt && closeBt.addEventListener('click', closeNav);
  overlay && overlay.addEventListener('click', closeNav);
  $$('.nav__link, .nav__cta', nav).forEach(a => a.addEventListener('click', closeNav));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeNav(); });

  /* ---------- Sticky header shadow ---------- */
  const header = $('#header');
  const onScroll = () => {
    const y = window.scrollY || window.pageYOffset;
    header && header.classList.toggle('is-scrolled', y > 8);
    document.body.classList.toggle('at-top', y < 24);
    const toTop = $('#toTop');
    toTop && toTop.classList.toggle('is-on', y > 480);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Back to top ---------- */
  const toTop = $('#toTop');
  toTop && toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- Cinematic intro: scroll-zoom "enter the cable" ---------- */
  const intro = $('#intro');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (intro && !reduceMotion) {
    const img     = $('.intro__img', intro);
    const content = $('.intro__content', intro);
    const cue     = $('.intro__cue', intro);
    intro.classList.add('intro--zoom');

    let ticking = false;
    function renderIntro() {
      ticking = false;
      const track = intro.offsetHeight - window.innerHeight;
      if (track <= 0) return;
      const p = Math.min(Math.max(-intro.getBoundingClientRect().top / track, 0), 1);
      const scale = 1.04 + p * 1.9;                 // zoom from 1.04x → ~2.94x
      img.style.transform = 'scale(' + scale.toFixed(4) + ')';
      if (content) {
        content.style.opacity   = Math.max(0, 1 - p * 1.55).toFixed(3);
        content.style.transform = 'translateY(' + (p * -46).toFixed(1) + 'px) scale(' + (1 + p * 0.2).toFixed(3) + ')';
      }
      if (cue) cue.style.opacity = Math.max(0, 1 - p * 4).toFixed(3);
    }
    function onIntroScroll() { if (!ticking) { ticking = true; requestAnimationFrame(renderIntro); } }
    window.addEventListener('scroll', onIntroScroll, { passive: true });
    window.addEventListener('resize', renderIntro);
    renderIntro();
  }

  /* ---------- Scroll reveal ---------- */
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window && reveals.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          en.target.classList.add('is-in');
          io.unobserve(en.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(el => io.observe(el));
  } else {
    reveals.forEach(el => el.classList.add('is-in'));
  }

  /* ---------- Animated counters ---------- */
  function animateCounter(el) {
    const raw = el.dataset.count;
    const num = parseFloat(raw);
    if (isNaN(num)) { return; }
    const suffix = el.dataset.suffix || '';
    const dur = 1400;
    const start = performance.now();
    function tick(now) {
      const p = Math.min((now - start) / dur, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(num * eased) + suffix;
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = num + suffix;
    }
    requestAnimationFrame(tick);
  }
  const counters = $$('[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    const cio = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) { animateCounter(en.target); cio.unobserve(en.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(el => cio.observe(el));
  }

  /* ---------- Smooth-scroll for in-page anchors (with header offset) ---------- */
  $$('a[href*="#"]').forEach(link => {
    const url = link.getAttribute('href');
    const hash = url.slice(url.indexOf('#'));
    if (hash.length < 2) return;
    // only handle same-page anchors
    const samePage = url.startsWith('#') ||
      url.startsWith(location.pathname + '#') ||
      url.startsWith('index.php#') && location.pathname.endsWith('index.php') ||
      (location.pathname.endsWith('/') && url.startsWith('index.php#'));
    if (!samePage) return;
    const target = document.getElementById(hash.slice(1));
    if (!target) return;
    link.addEventListener('click', e => {
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - 92;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });

  /* ---------- Contact form: inline validation feedback ---------- */
  const form = $('#contactForm');
  if (form) {
    form.addEventListener('submit', e => {
      let ok = true;
      $$('[required]', form).forEach(f => {
        const valid = f.value.trim() !== '' && !(f.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value));
        f.style.borderColor = valid ? '' : '#e05a5a';
        if (!valid) ok = false;
      });
      if (!ok) { e.preventDefault(); form.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
      else {
        const btn = $('button[type="submit"]', form);
        if (btn) { btn.disabled = true; btn.style.opacity = '.7'; }
      }
    });
  }

  /* ---------- Footer year (in case of static caching) ---------- */
  $$('[data-year]').forEach(el => { el.textContent = new Date().getFullYear(); });
})();
