/* =================================================================
   High Pressure Cables Factory — interactions
   ================================================================= */
(function () {
  'use strict';

  const $  = (s, c) => (c || document).querySelector(s);
  const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));

  const header   = $('#header');
  const drop     = $('#drop');
  const scrim    = $('#navScrim');
  const sheet    = $('#navSheet');
  const burger   = $('#navToggle');
  const triggers = $$('.nav__trigger');
  const panes    = $$('.drop__pane');

  const isDesktop = () => window.matchMedia('(min-width:901px)').matches;
  // a touchscreen laptop is "desktop" width but must not open menus on hover,
  // or the tap that follows would immediately toggle them shut again
  const canHover = () => window.matchMedia('(hover:hover) and (pointer:fine)').matches;

  /* ---------- Header drop-down panels ----------------------------
     One shared sheet under the bar. Only one pane is visible at a time and
     the sheet animates its own height between them, so switching from one
     menu to another morphs instead of collapsing and re-opening.          */
  let openKey = null;
  let hoverTimer = null;

  const paneFor = key => panes.filter(p => p.dataset.pane === key)[0];

  function openPanel(key) {
    const pane = paneFor(key);
    if (!pane || !drop) return;
    openKey = key;
    panes.forEach(p => p.classList.toggle('is-active', p === pane));
    triggers.forEach(t => {
      const on = t.dataset.panel === key;
      t.classList.toggle('is-on', on);
      t.setAttribute('aria-expanded', on ? 'true' : 'false');
    });
    drop.classList.add('is-open');
    header.classList.add('is-open');
    scrim && scrim.classList.add('is-on');
    drop.style.height = pane.offsetHeight + 'px';
  }

  function closePanel() {
    if (openKey === null || !drop) return;
    openKey = null;
    drop.style.height = '0px';
    drop.classList.remove('is-open');
    header.classList.remove('is-open');
    scrim && scrim.classList.remove('is-on');
    panes.forEach(p => p.classList.remove('is-active'));
    triggers.forEach(t => {
      t.classList.remove('is-on');
      t.setAttribute('aria-expanded', 'false');
    });
  }

  if (drop && header) {
    triggers.forEach(t => {
      const key = t.dataset.panel;
      t.addEventListener('click', () => {
        if (!isDesktop()) return;
        openKey === key ? closePanel() : openPanel(key);
      });
      // hover intent: a short delay before the first panel, instant when
      // moving between items while a panel is already open
      t.addEventListener('mouseenter', () => {
        if (!isDesktop() || !canHover()) return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(() => openPanel(key), openKey ? 0 : 110);
      });
      // :focus-visible → keyboard focus only, so a tap doesn't open-then-toggle
      t.addEventListener('focus', () => {
        if (isDesktop() && t.matches(':focus-visible')) openPanel(key);
      });
    });

    // hovering a plain nav item dismisses whatever is open
    $$('.nav__link').forEach(a => {
      if (a.classList.contains('nav__trigger')) return;
      a.addEventListener('mouseenter', () => {
        if (isDesktop() && canHover() && openKey) { clearTimeout(hoverTimer); closePanel(); }
      });
    });

    header.addEventListener('mouseenter', () => clearTimeout(hoverTimer));
    header.addEventListener('mouseleave', () => {
      clearTimeout(hoverTimer);
      hoverTimer = setTimeout(closePanel, 180);
    });
    header.addEventListener('focusout', e => {
      if (openKey && !header.contains(e.relatedTarget)) closePanel();
    });
    $$('a', drop).forEach(a => a.addEventListener('click', closePanel));
  }

  /* ---------- Mobile sheet ---------- */
  function openSheet() {
    if (!sheet) return;
    // sit exactly under the bar, wherever it currently is
    sheet.style.top = Math.max(0, header.getBoundingClientRect().bottom) + 'px';
    sheet.classList.add('is-open');
    sheet.setAttribute('aria-hidden', 'false');
    burger.classList.add('is-on');
    burger.setAttribute('aria-expanded', 'true');
    scrim && scrim.classList.add('is-on');
    document.body.style.overflow = 'hidden';
  }

  function closeSheet() {
    if (!sheet || !sheet.classList.contains('is-open')) return;
    sheet.classList.remove('is-open');
    sheet.setAttribute('aria-hidden', 'true');
    burger.classList.remove('is-on');
    burger.setAttribute('aria-expanded', 'false');
    scrim && scrim.classList.remove('is-on');
    document.body.style.overflow = '';
  }

  burger && burger.addEventListener('click', () => {
    sheet.classList.contains('is-open') ? closeSheet() : openSheet();
  });
  sheet && $$('a', sheet).forEach(a => a.addEventListener('click', closeSheet));

  scrim && scrim.addEventListener('click', () => { closePanel(); closeSheet(); });

  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    if (openKey) {
      const back = $('#trigger-' + openKey);
      closePanel();
      back && back.focus();
    }
    closeSheet();
  });

  window.addEventListener('resize', () => {
    if (!isDesktop()) {
      closePanel();
      if (sheet && sheet.classList.contains('is-open')) {
        sheet.style.top = Math.max(0, header.getBoundingClientRect().bottom) + 'px';
      }
      return;
    }
    closeSheet();
    if (openKey) {
      const pane = paneFor(openKey);
      if (pane) drop.style.height = pane.offsetHeight + 'px';
    }
  });

  /* ---------- Sticky header state ---------- */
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
      const offset = (header ? header.offsetHeight : 78) + 16;
      const top = target.getBoundingClientRect().top + window.scrollY - offset;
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
