/**
 * Olvane Studio — Luxury Motion Engine (Vanilla JS, Zero Dependencies)
 *
 * Powers:
 * 1. Ultra-fast editorial preloader curtain (dismisses cleanly on load)
 * 2. Global scroll progress hairline + floating back-to-top SVG ring
 * 3. Desktop magnetic cursor ring with contextual labels ("View", "Drag")
 * 4. Magnetic button pull micro-interaction
 * 5. Architectural clip-path reveals for project cards & section entrances
 * 6. Interactive Before / After comparison slider (mouse, touch & keyboard)
 */
(() => {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const inElementorEditor = document.body.classList.contains('elementor-editor-active');

  /* 1. Editorial Preloader Curtain (max ~680ms)
     ---------------------------------------------------------------------- */
  const preloader = document.getElementById('olvane-preloader');
  if (preloader) {
    if (prefersReducedMotion || inElementorEditor) {
      preloader.remove();
    } else {
      const dismissPreloader = () => {
        if (preloader.classList.contains('is-done')) return;
        preloader.classList.add('is-done');
        window.setTimeout(() => preloader.remove(), 750);
      };

      window.setTimeout(dismissPreloader, 560);
      window.addEventListener('load', () => window.setTimeout(dismissPreloader, 220), { once: true });
    }
  }

  /* 2. Global Scroll Progress Bar & Floating Back-to-Top Ring
     ---------------------------------------------------------------------- */
  const progressBar = document.getElementById('olvane-global-progress-bar');
  const topBtn = document.getElementById('olvane-top-btn');
  const topArc = topBtn ? topBtn.querySelector('.olvane-top-btn__arc') : null;
  const arcCircumference = 2 * Math.PI * 24;

  if (topArc) {
    topArc.style.strokeDasharray = `${arcCircumference}`;
    topArc.style.strokeDashoffset = `${arcCircumference}`;
  }

  let ticking = false;
  const updateScroll = () => {
    const scrollY = window.scrollY || window.pageYOffset;
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = maxScroll > 0 ? Math.min(Math.max(scrollY / maxScroll, 0), 1) : 0;

    if (progressBar) {
      progressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
    }

    if (topBtn) {
      topBtn.classList.toggle('is-shown', scrollY > 360);
      if (topArc) {
        topArc.style.strokeDashoffset = `${(arcCircumference * (1 - ratio)).toFixed(2)}`;
      }
    }

    ticking = false;
  };

  window.addEventListener(
    'scroll',
    () => {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateScroll);
      }
    },
    { passive: true }
  );
  updateScroll();

  if (topBtn) {
    topBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
  }

  /* 3. Desktop Custom Cursor Ring with Contextual Labels
     ---------------------------------------------------------------------- */
  if (isFinePointer && !prefersReducedMotion && !inElementorEditor) {
    const cursor = document.createElement('div');
    cursor.className = 'olvane-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);

    let cx = -100;
    let cy = -100;
    let tx = -100;
    let ty = -100;

    document.addEventListener(
      'mousemove',
      (e) => {
        tx = e.clientX;
        ty = e.clientY;
        cursor.classList.add('is-active');

        const target = e.target;
        if (!target || !target.closest) return;

        if (target.closest('.cc-viewport')) {
          cursor.textContent = 'Drag';
          cursor.classList.add('is-labeled');
          cursor.classList.remove('is-link');
        } else if (target.closest('.compare-frame')) {
          cursor.textContent = 'Slide';
          cursor.classList.add('is-labeled');
          cursor.classList.remove('is-link');
        } else if (target.closest('.project-card__media')) {
          cursor.textContent = 'View';
          cursor.classList.add('is-labeled');
          cursor.classList.remove('is-link');
        } else if (target.closest('a, button, .filter-btn, .accordion-trigger, .material-card')) {
          cursor.textContent = '';
          cursor.classList.remove('is-labeled');
          cursor.classList.add('is-link');
        } else {
          cursor.textContent = '';
          cursor.classList.remove('is-labeled', 'is-link');
        }
      },
      { passive: true }
    );

    document.addEventListener('mouseleave', () => {
      cursor.classList.remove('is-active');
    });

    const animateCursor = () => {
      cx += (tx - cx) * 0.18;
      cy += (ty - cy) * 0.18;
      cursor.style.transform = `translate3d(${cx.toFixed(1)}px, ${cy.toFixed(1)}px, 0) translate(-50%, -50%)`;
      window.requestAnimationFrame(animateCursor);
    };
    window.requestAnimationFrame(animateCursor);
  }

  /* 4. Magnetic Button Pull Micro-Interaction
     ---------------------------------------------------------------------- */
  if (isFinePointer && !prefersReducedMotion && !inElementorEditor) {
    document.querySelectorAll('.btn, .cc-control-btn').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const relX = (e.clientX - rect.left - rect.width / 2) * 0.16;
        const relY = (e.clientY - rect.top - rect.height / 2) * 0.22;
        btn.style.transform = `translate3d(${relX.toFixed(1)}px, ${relY.toFixed(1)}px, 0)`;
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
      });
    });
  }

  /* 5. Clip-Path Architectural Reveals on Project Cards
     ---------------------------------------------------------------------- */
  const observeCards = () => {
    const cards = document.querySelectorAll('.project-card');
    if (cards.length === 0) return;

    if (prefersReducedMotion || inElementorEditor || !('IntersectionObserver' in window)) {
      cards.forEach((c) => c.classList.add('is-visible'));
      return;
    }

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    cards.forEach((c) => io.observe(c));
  };
  observeCards();

  /* 6. Interactive Before / After Renovation Slider
     ---------------------------------------------------------------------- */
  const initCompare = () => {
    document.querySelectorAll('[data-compare]').forEach((frame) => {
      const range = frame.querySelector('.compare-range');
      if (!range) return;

      const updatePos = (value) => {
        const clamped = Math.max(2, Math.min(98, Number(value) || 50));
        frame.style.setProperty('--compare-pos', `${clamped}%`);
      };

      updatePos(range.value || 50);
      range.addEventListener('input', (e) => updatePos(e.target.value));
    });
  };
  initCompare();

  /* 7. Expanding 5-Card Team Filmstrip (Hover, Click & Keyboard)
     ---------------------------------------------------------------------- */
  const teamStrip = document.querySelector('[data-team-strip]');
  if (teamStrip) {
    const teamCards = Array.from(teamStrip.querySelectorAll('[data-team-card]'));

    const setActiveMember = (activeCard) => {
      teamCards.forEach((card) => {
        const isActive = card === activeCard;
        card.classList.toggle('is-active', isActive);
        card.setAttribute('aria-expanded', isActive ? 'true' : 'false');
      });
    };

    teamCards.forEach((card) => {
      card.addEventListener('click', () => setActiveMember(card));
      card.addEventListener('mouseenter', () => {
        if (isFinePointer) setActiveMember(card);
      });
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          setActiveMember(card);
        }
      });
    });
  }
})();
