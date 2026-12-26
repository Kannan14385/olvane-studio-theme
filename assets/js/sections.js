/**
 * Olvane Studio — 3D Circular Carousel & Metrics Count-Up
 *
 * Works seamlessly on both the live frontend AND inside Elementor's live
 * Desktop / Tablet / Mobile preview via frontend/element_ready hooks.
 */
(() => {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /**
   * Initialize one CircularCarousel viewport.
   */
  const initCarousel = (viewport) => {
    if (!viewport || viewport.dataset.ccInitialized === 'true') return;
    viewport.dataset.ccInitialized = 'true';

    const stage = viewport.querySelector('.cc-stage');
    const ring = viewport.querySelector('.cc-ring');
    const cards = Array.from(viewport.querySelectorAll('.cc-card'));
    const wrapper = viewport.closest('.olvane-carousel-band') || document;
    const prevBtn = wrapper.querySelector('[data-cc-prev]');
    const nextBtn = wrapper.querySelector('[data-cc-next]');
    const toggleBtn = wrapper.querySelector('[data-cc-toggle]');

    if (!stage || !ring || cards.length === 0) return;

    const baseCardWidth = Math.max(150, Number(viewport.dataset.cardWidth || 300));
    const aspectRatio = Math.max(0.6, Number(viewport.dataset.aspectRatio || 1.55));
    const curve = Math.min(1, Math.max(0.05, Number(viewport.dataset.curve || 0.5)));
    const speedDegPerSec = Number(viewport.dataset.speed || 12);
    const pauseOnHover = viewport.dataset.pauseHover !== 'false';
    const parallaxFactor = Math.max(0, Math.min(1, Number(viewport.dataset.parallax || 0.35)));
    const count = cards.length;
    const stepDeg = 360 / count;

    let currentAngle = 0;
    let isHovered = false;
    let isPaused = prefersReducedMotion;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartAngle = 0;
    let lastTime = performance.now();
    let rafId = null;

    // Responsive sizing so Tablet & Mobile never overflow horizontally
    const layoutRing = () => {
      const vw = viewport.clientWidth || window.innerWidth;
      const responsiveWidth =
        vw < 520
          ? Math.min(baseCardWidth, Math.round(vw * 0.68))
          : vw < 900
            ? Math.min(baseCardWidth, Math.round(vw * 0.44))
            : baseCardWidth;

      const cardHeight = Math.round(responsiveWidth / aspectRatio);
      const minRadius = ((responsiveWidth + 28) / (2 * Math.tan(Math.PI / Math.max(count, 3))));
      // curve controls how tightly cylindrical the ring bends
      const radius = Math.round(minRadius * (0.85 + (1 - curve) * 1.15));

      viewport.style.setProperty('--cc-card-w', `${responsiveWidth}px`);
      viewport.style.setProperty('--cc-card-h', `${cardHeight}px`);
      viewport.style.setProperty('--cc-stage-height', `${Math.round(cardHeight + 48)}px`);

      cards.forEach((card, i) => {
        const cardAngle = i * stepDeg;
        card.style.transform = `rotateY(${cardAngle}deg) translateZ(${radius}px)`;
        card.style.setProperty('--cc-delay', `${Math.min(i * 55, 440)}ms`);
      });
    };

    const renderAngle = () => {
      ring.style.transform = `rotateY(${currentAngle.toFixed(3)}deg)`;
      // Depth-aware atmospheric dimming so front cards pop and back cards recede
      cards.forEach((card, i) => {
        const theta = ((i * stepDeg + currentAngle) * Math.PI) / 180;
        const depth = (Math.cos(theta) + 1) / 2; // 1 = front, 0 = back
        card.style.opacity = (0.34 + depth * 0.66).toFixed(3);
      });
    };

    const tick = (now) => {
      const dt = Math.min((now - lastTime) / 1000, 0.08);
      lastTime = now;

      if (!isPaused && !isHovered && !isDragging) {
        currentAngle -= speedDegPerSec * dt;
        renderAngle();
      }

      rafId = window.requestAnimationFrame(tick);
    };

    const updateParallax = () => {
      if (prefersReducedMotion || parallaxFactor <= 0) return;
      const rect = viewport.getBoundingClientRect();
      const mid = rect.top + rect.height / 2 - window.innerHeight / 2;
      const offset = Math.max(-44, Math.min(44, mid * parallaxFactor * -0.18));
      stage.style.setProperty('--cc-parallax-y', `${offset.toFixed(1)}px`);
    };

    // Hover pause
    if (pauseOnHover) {
      viewport.addEventListener('mouseenter', () => {
        isHovered = true;
      });
      viewport.addEventListener('mouseleave', () => {
        isHovered = false;
      });
    }

    // Pointer drag / mobile swipe scrubbing
    viewport.addEventListener('pointerdown', (e) => {
      if (e.target.closest('button')) return;
      isDragging = true;
      dragStartX = e.clientX;
      dragStartAngle = currentAngle;
      viewport.classList.add('is-dragging');
      viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      const dx = e.clientX - dragStartX;
      currentAngle = dragStartAngle + dx * 0.18;
      renderAngle();
    });

    const endDrag = () => {
      if (!isDragging) return;
      isDragging = false;
      viewport.classList.remove('is-dragging');
    };
    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);

    // Accessible step controls
    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        currentAngle += stepDeg;
        renderAngle();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        currentAngle -= stepDeg;
        renderAngle();
      });
    }

    if (toggleBtn) {
      toggleBtn.textContent = isPaused ? 'Play' : 'Pause';
      toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
      toggleBtn.addEventListener('click', () => {
        isPaused = !isPaused;
        toggleBtn.textContent = isPaused ? 'Play' : 'Pause';
        toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
      });
    }

    // Rise intro on view
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      viewport.classList.add('is-ready');
    } else {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              viewport.classList.add('is-ready');
              io.unobserve(viewport);
            }
          });
        },
        { threshold: 0.15 }
      );
      io.observe(viewport);
    }

    layoutRing();
    renderAngle();
    updateParallax();

    window.addEventListener('resize', layoutRing, { passive: true });
    window.addEventListener('scroll', updateParallax, { passive: true });

    // Start loop
    lastTime = performance.now();
    rafId = window.requestAnimationFrame(tick);

    // Clean up if Elementor replaces DOM node
    viewport.dataset.ccRaf = String(rafId);
  };

  /**
   * Subtle count-up animation for Studio Metrics numbers.
   */
  const initMetrics = (root = document) => {
    const counters = Array.from(root.querySelectorAll('[data-count-target]'));
    if (counters.length === 0) return;

    const animateCounter = (el) => {
      if (el.dataset.counted === 'true') return;
      el.dataset.counted = 'true';

      const target = Number(el.dataset.countTarget || 0);
      const suffix = el.dataset.countSuffix || '';
      const prefix = el.dataset.countPrefix || '';

      if (prefersReducedMotion || !Number.isFinite(target) || target === 0) {
        el.textContent = `${prefix}${el.dataset.countTarget}${suffix}`;
        return;
      }

      const duration = 780;
      const start = performance.now();

      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(target * eased);
        el.textContent = `${prefix}${current}${suffix}`;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.textContent = `${prefix}${target}${suffix}`;
        }
      };

      window.requestAnimationFrame(step);
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
      return;
    }

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counters.forEach((el) => io.observe(el));
  };

  const boot = () => {
    document.querySelectorAll('.cc-viewport').forEach(initCarousel);
    initMetrics(document);
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  // Live Elementor Editor re-initialization when editing settings or changing views
  window.addEventListener('elementor/frontend/init', () => {
    if (!window.elementorFrontend || !window.elementorFrontend.hooks) return;

    window.elementorFrontend.hooks.addAction(
      'frontend/element_ready/olvane_circular_carousel.default',
      ($scope) => {
        const el = $scope && $scope[0] ? $scope[0].querySelector('.cc-viewport') : null;
        if (el) {
          el.dataset.ccInitialized = 'false';
          el.classList.add('is-ready');
          initCarousel(el);
        }
      }
    );

    window.elementorFrontend.hooks.addAction(
      'frontend/element_ready/olvane_metrics_band.default',
      ($scope) => {
        if ($scope && $scope[0]) initMetrics($scope[0]);
      }
    );
  });
})();
