/**
 * Olvane Studio — Vanilla JavaScript Interactions
 *
 * Modules:
 * 1. Sticky Header & Scroll Progress Hairline
 * 2. Accessible Full-Screen Mobile Menu (focus trap, Esc, restore focus)
 * 3. Subtle Hero Parallax (transform-only, reduced-motion safe)
 * 4. Scroll Reveal Observer (zero layout shift)
 * 5. Live AJAX Project Category Filter (AbortController + smooth fade/stagger)
 * 6. Accessible Services Accordion (CSS grid-template-rows animation)
 * 7. Hand-Coded Contact Form (inline validation, AJAX submit, focus-first-error)
 */
(() => {
  'use strict';

  const config = window.olvaneConfig || {};
  const strings = config.strings || {};
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------------------------
     1. Sticky Header & Scroll Progress Bar
     ------------------------------------------------------------------------ */
  const header = document.getElementById('site-header');
  const progressBar = document.getElementById('scroll-progress');
  const heroMedia = document.querySelector('[data-parallax="hero"]');

  let scrollTicking = false;

  const updateScrollUI = () => {
    const scrollY = window.scrollY || window.pageYOffset;

    if (header) {
      header.classList.toggle('is-scrolled', scrollY > 40);
    }

    if (progressBar) {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const ratio = docHeight > 0 ? Math.min(Math.max(scrollY / docHeight, 0), 1) : 0;
      progressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
    }

    if (heroMedia && !prefersReducedMotion && scrollY < window.innerHeight * 1.2) {
      heroMedia.style.setProperty('--hero-parallax', `${(scrollY * 0.14).toFixed(1)}px`);
    }

    scrollTicking = false;
  };

  window.addEventListener(
    'scroll',
    () => {
      if (!scrollTicking) {
        scrollTicking = true;
        window.requestAnimationFrame(updateScrollUI);
      }
    },
    { passive: true }
  );
  updateScrollUI();

  /* ------------------------------------------------------------------------
     2. Accessible Full-Screen Mobile Menu
     ------------------------------------------------------------------------ */
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');

  if (menuToggle && mobileMenu) {
    const getFocusable = () =>
      Array.from(
        mobileMenu.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
      );

    let lastFocused = null;

    const closeMenu = () => {
      if (!mobileMenu.classList.contains('is-open')) return;
      mobileMenu.classList.remove('is-open');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.setAttribute('aria-label', 'Open navigation menu');
      document.body.classList.remove('menu-open');

      window.setTimeout(() => {
        if (!mobileMenu.classList.contains('is-open')) {
          mobileMenu.hidden = true;
        }
      }, prefersReducedMotion ? 0 : 380);

      if (lastFocused instanceof HTMLElement) {
        lastFocused.focus();
      }
    };

    const openMenu = () => {
      lastFocused = document.activeElement;
      mobileMenu.hidden = false;
      menuToggle.setAttribute('aria-expanded', 'true');
      menuToggle.setAttribute('aria-label', 'Close navigation menu');
      document.body.classList.add('menu-open');

      window.requestAnimationFrame(() => {
        mobileMenu.classList.add('is-open');
        const firstLink = getFocusable()[0];
        if (firstLink) firstLink.focus();
      });
    };

    menuToggle.addEventListener('click', () => {
      const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
      if (isOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    mobileMenu.addEventListener('click', (event) => {
      if (event.target.closest('a[href]')) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', (event) => {
      if (!mobileMenu.classList.contains('is-open')) return;

      if (event.key === 'Escape') {
        event.preventDefault();
        closeMenu();
        return;
      }

      if (event.key === 'Tab') {
        const focusable = [menuToggle, ...getFocusable()];
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });
  }

  /* ------------------------------------------------------------------------
     3. Scroll Reveals (IntersectionObserver)
     ------------------------------------------------------------------------ */
  const revealItems = document.querySelectorAll('.reveal');
  if (revealItems.length > 0) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      revealItems.forEach((el) => el.classList.add('is-visible'));
    } else {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
      );
      revealItems.forEach((el) => observer.observe(el));
    }
  }

  /* ------------------------------------------------------------------------
     4. Live AJAX Project Category Filter
     ------------------------------------------------------------------------ */
  const filterButtons = Array.from(document.querySelectorAll('.filter-btn'));
  const projectsGrid = document.getElementById('projects-grid');
  const projectsCount = document.getElementById('projects-count');
  let activeController = null;

  const formatProjectCount = (count) => {
    if (count === 1) return strings.projectOne || '1 project shown';
    return (strings.projectMany || '%d projects shown').replace('%d', String(count));
  };

  if (filterButtons.length > 0 && projectsGrid && config.ajaxUrl) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', async () => {
        const category = btn.dataset.category || 'all';
        if (btn.classList.contains('is-active')) return;

        filterButtons.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (activeController) {
          activeController.abort();
        }
        activeController = new AbortController();

        projectsGrid.dataset.loading = 'true';
        if (projectsCount) {
          projectsCount.textContent = strings.filtering || 'Updating projects…';
        }

        const params = new URLSearchParams({
          action: 'olvane_filter_projects',
          nonce: config.filterNonce || '',
          category,
        });

        try {
          const response = await fetch(`${config.ajaxUrl}?${params.toString()}`, {
            method: 'GET',
            headers: { Accept: 'application/json' },
            signal: activeController.signal,
          });

          if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
          }

          const payload = await response.json();
          if (!payload.success) {
            throw new Error('Filter request rejected');
          }

          const { html, count } = payload.data;

          window.setTimeout(() => {
            if (count > 0 && html) {
              projectsGrid.innerHTML = html;
              projectsGrid.querySelectorAll('.project-card').forEach((card) => {
                card.classList.add('is-entering');
              });
            } else {
              projectsGrid.innerHTML = `<p class="projects-empty">${strings.noProjects || 'No projects found in this category yet.'}</p>`;
            }

            if (projectsCount) {
              projectsCount.textContent = formatProjectCount(Number(count) || 0);
            }
            projectsGrid.dataset.loading = 'false';
          }, prefersReducedMotion ? 0 : 180);
        } catch (err) {
          if (err && err.name === 'AbortError') return;
          projectsGrid.dataset.loading = 'false';
          if (projectsCount) {
            projectsCount.textContent = strings.filterError || 'Unable to load projects right now.';
          }
        }
      });
    });

    // Subtle helpful UX: clicking a project card pre-fills the enquiry message.
    projectsGrid.addEventListener('click', (event) => {
      const link = event.target.closest('.project-card__link[data-project-title]');
      if (!link) return;
      const msgField = document.getElementById('enquiry-message');
      if (msgField && msgField.value.trim() === '') {
        msgField.value = `Hi Olvane Studio, I'd love to discuss a renovation inspired by "${link.dataset.projectTitle}". `;
      }
    });
  }

  /* ------------------------------------------------------------------------
     5. Accessible Services Accordion (Single-open, smooth at any height)
     ------------------------------------------------------------------------ */
  const accordion = document.querySelector('[data-accordion]');
  if (accordion) {
    const items = Array.from(accordion.querySelectorAll('.accordion-item'));

    const setItemState = (item, open) => {
      const trigger = item.querySelector('.accordion-trigger');
      const panel = item.querySelector('.accordion-panel');
      item.classList.toggle('is-open', open);
      if (trigger) trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (panel) panel.classList.toggle('is-open', open);
    };

    items.forEach((item) => {
      const trigger = item.querySelector('.accordion-trigger');
      if (!trigger) return;

      trigger.addEventListener('click', () => {
        const shouldOpen = !item.classList.contains('is-open');
        items.forEach((other) => setItemState(other, other === item ? shouldOpen : false));
      });
    });
  }

  /* ------------------------------------------------------------------------
     6. Hand-Coded Contact Form (Inline Validation + AJAX Submit)
     ------------------------------------------------------------------------ */
  const form = document.getElementById('enquiry-form');
  const statusBox = document.getElementById('form-status');
  const submitBtn = document.getElementById('enquiry-submit');

  if (form && statusBox && submitBtn && config.ajaxUrl) {
    const fields = {
      name: document.getElementById('enquiry-name'),
      email: document.getElementById('enquiry-email'),
      message: document.getElementById('enquiry-message'),
    };

    const errorEls = {
      name: document.getElementById('error-name'),
      email: document.getElementById('error-email'),
      message: document.getElementById('error-message'),
    };

    const setFieldError = (key, message) => {
      const input = fields[key];
      const errEl = errorEls[key];
      if (!input || !errEl) return;

      if (message) {
        input.setAttribute('aria-invalid', 'true');
        errEl.textContent = message;
        errEl.hidden = false;
      } else {
        input.setAttribute('aria-invalid', 'false');
        errEl.textContent = '';
        errEl.hidden = true;
      }
    };

    const clearAllErrors = () => {
      Object.keys(fields).forEach((key) => setFieldError(key, ''));
      statusBox.innerHTML = '';
      statusBox.hidden = true;
    };

    const showNotice = (type, text) => {
      const notice = document.createElement('div');
      notice.className = `notice notice--${type}`;
      notice.textContent = text;
      statusBox.innerHTML = '';
      statusBox.appendChild(notice);
      statusBox.hidden = false;
    };

    const validateClient = () => {
      const errors = {};
      const nameVal = (fields.name?.value || '').trim();
      const emailVal = (fields.email?.value || '').trim();
      const messageVal = (fields.message?.value || '').trim();
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (nameVal.length < 2) {
        errors.name = 'Please enter your name (at least 2 characters).';
      }
      if (!emailPattern.test(emailVal)) {
        errors.email = 'Please enter a valid email address.';
      }
      if (messageVal.length < 10) {
        errors.message = 'Please share a brief note about your renovation (at least 10 characters).';
      }
      return errors;
    };

    // Clear individual field error as user corrects it.
    Object.keys(fields).forEach((key) => {
      fields[key]?.addEventListener('input', () => {
        if (fields[key].getAttribute('aria-invalid') === 'true') {
          setFieldError(key, '');
        }
      });
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      clearAllErrors();

      const clientErrors = validateClient();
      const errorKeys = Object.keys(clientErrors);

      if (errorKeys.length > 0) {
        errorKeys.forEach((key) => setFieldError(key, clientErrors[key]));
        showNotice('error', 'Please review the highlighted fields and try again.');
        fields[errorKeys[0]]?.focus();
        return;
      }

      const labelEl = submitBtn.querySelector('.btn__label');
      submitBtn.classList.add('is-loading');
      submitBtn.disabled = true;
      if (labelEl) labelEl.textContent = strings.sending || 'Sending enquiry…';

      const formData = new FormData(form);
      formData.set('action', 'olvane_submit_enquiry');
      formData.set('nonce', config.enquiryNonce || '');

      try {
        const response = await fetch(config.ajaxUrl, {
          method: 'POST',
          body: formData,
          headers: { Accept: 'application/json' },
        });

        const payload = await response.json();

        if (!response.ok || !payload.success) {
          const serverErrors = payload?.data?.errors || {};
          const keys = Object.keys(serverErrors);
          keys.forEach((key) => setFieldError(key, serverErrors[key]));
          showNotice('error', payload?.data?.message || strings.serverError || 'Please try again.');
          if (keys.length > 0) fields[keys[0]]?.focus();
          return;
        }

        form.reset();
        showNotice('success', payload.data?.message || 'Thank you. Your enquiry has been saved.');
      } catch (_err) {
        showNotice('error', strings.serverError || 'Unable to send your enquiry right now.');
      } finally {
        submitBtn.classList.remove('is-loading');
        submitBtn.disabled = false;
        if (labelEl) labelEl.textContent = strings.sendLabel || 'Send Enquiry';
      }
    });
  }
})();
