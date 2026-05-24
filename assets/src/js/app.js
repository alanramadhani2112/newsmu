document.addEventListener('DOMContentLoaded', () => {
  const toggles = document.querySelectorAll('[data-nm-toggle]');
  const closers = document.querySelectorAll('[data-nm-close]');
  const copyButtons = document.querySelectorAll('[data-nm-copy-url]');
  const carousels = document.querySelectorAll('[data-nm-carousel]');
  const readingProgress = document.querySelector('[data-nm-reading-progress]');
  const readingContent = document.querySelector('[data-nm-reading-content]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  const getTarget = (id) => (id ? document.getElementById(id) : null);
  const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
  const scrollLockTargetIds = ['nm-mobile-drawer', 'nm-subscribe-modal'];
  const animatedTargetIds = ['nm-header-search', 'nm-mobile-drawer', 'nm-subscribe-modal'];
  const previousFocusByTarget = new Map();
  const transitionTimers = new Map();
  const syncScrollLock = () => {
    const hasOpenLockTarget = scrollLockTargetIds.some((id) => {
      const target = getTarget(id);

      return target && !target.hasAttribute('hidden') && target.classList.contains('is-open');
    });

    document.body.classList.toggle('nm-scroll-lock', hasOpenLockTarget);
  };
  const setScrolledState = () => {
    document.body.classList.toggle('nm-has-scrolled', window.scrollY > 12);
  };

  setScrolledState();
  window.addEventListener('scroll', setScrolledState, { passive: true });

  if (readingProgress && readingContent) {
    const updateReadingProgress = () => {
      const rect = readingContent.getBoundingClientRect();
      const start = window.scrollY + rect.top;
      const end = start + Math.max(1, readingContent.offsetHeight - window.innerHeight);
      const current = Math.min(Math.max((window.scrollY - start) / Math.max(1, end - start), 0), 1);

      readingProgress.style.setProperty('--nm-reading-progress', `${Math.round(current * 100)}%`);
    };

    updateReadingProgress();
    window.addEventListener('scroll', updateReadingProgress, { passive: true });
    window.addEventListener('resize', updateReadingProgress);
  }

  if (!reduceMotion.matches) {
    const revealTargets = document.querySelectorAll(
      '.nm-home-hero, .nm-news-ticker, .nm-section-heading, .nm-card, .nm-widget, .nm-ad-slot, .nm-archive-header, .nm-search-brief, .nm-article-toc, .nm-google-news, .nm-author-box, .nm-related-posts'
        + ', .nm-archive-discovery'
    );

    document.body.classList.add('nm-enhance-motion');

    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            return;
          }

          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

      revealTargets.forEach((target) => {
        if (target.closest('.entry-content')) {
          return;
        }

        target.classList.add('nm-animate-in');
        revealObserver.observe(target);
      });
    } else {
      revealTargets.forEach((target) => {
        target.classList.add('is-visible');
      });
    }
  }

  const focusInside = (target) => {
    const preferredFocus = target.querySelector('[data-nm-autofocus], input[type="email"], input[type="search"]');
    const focusTarget = preferredFocus || target.querySelector(focusableSelector);

    if (focusTarget) {
      focusTarget.focus({ preventScroll: true });
    }
  };

  const restoreFocus = (targetId) => {
    const previousFocus = previousFocusByTarget.get(targetId);

    if (previousFocus && typeof previousFocus.focus === 'function' && document.contains(previousFocus)) {
      previousFocus.focus({ preventScroll: true });
    }

    previousFocusByTarget.delete(targetId);
  };

  const setExpanded = (targetId, expanded) => {
    const target = getTarget(targetId);
    if (!target) {
      return;
    }

    const isAnimatedTarget = animatedTargetIds.includes(targetId);
    const existingTimer = transitionTimers.get(targetId);

    if (existingTimer) {
      window.clearTimeout(existingTimer);
      transitionTimers.delete(targetId);
    }

    document.querySelectorAll(`[data-nm-toggle="${targetId}"]`).forEach((toggle) => {
      toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });

    if (!isAnimatedTarget) {
      target.toggleAttribute('hidden', !expanded);
      syncScrollLock();

      if (expanded) {
        previousFocusByTarget.set(targetId, document.activeElement);
        focusInside(target);
      } else {
        restoreFocus(targetId);
      }

      return;
    }

    if (expanded) {
      previousFocusByTarget.set(targetId, document.activeElement);
      target.hidden = false;
      target.classList.remove('is-closing');
      target.offsetHeight;
      target.classList.add('is-open');
      syncScrollLock();
      window.setTimeout(() => focusInside(target), reduceMotion.matches ? 0 : 80);
      return;
    }

    target.classList.remove('is-open');
    target.classList.add('is-closing');
    syncScrollLock();
    restoreFocus(targetId);

    const timer = window.setTimeout(() => {
      target.hidden = true;
      target.classList.remove('is-closing');
      transitionTimers.delete(targetId);
    }, reduceMotion.matches ? 0 : 260);

    transitionTimers.set(targetId, timer);
  };

  const updateCarouselControls = (carousel) => {
    const viewport = carousel.querySelector('[data-nm-carousel-viewport]');
    const controls = carousel.querySelectorAll('[data-nm-carousel-control]');

    if (!viewport || !controls.length) {
      return;
    }

    const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
    const canScroll = maxScroll > 2;

    carousel.classList.toggle('nm-news-ticker--static', !canScroll);

    controls.forEach((control) => {
      const direction = control.getAttribute('data-nm-carousel-control');
      const disabled = !canScroll
        || ('prev' === direction && viewport.scrollLeft <= 2)
        || ('next' === direction && viewport.scrollLeft >= maxScroll - 2);

      control.disabled = disabled;
      control.setAttribute('aria-disabled', disabled ? 'true' : 'false');
    });
  };

  carousels.forEach((carousel) => {
    const viewport = carousel.querySelector('[data-nm-carousel-viewport]');

    if (!viewport) {
      return;
    }

    carousel.querySelectorAll('[data-nm-carousel-control]').forEach((control) => {
      control.addEventListener('click', () => {
        const direction = control.getAttribute('data-nm-carousel-control') === 'prev' ? -1 : 1;
        const distance = Math.max(180, Math.round(viewport.clientWidth * 0.82));

        viewport.scrollBy({
          left: direction * distance,
          behavior: reduceMotion.matches ? 'auto' : 'smooth',
        });
      });
    });

    viewport.addEventListener('scroll', () => updateCarouselControls(carousel), { passive: true });
    updateCarouselControls(carousel);
  });

  window.addEventListener('resize', () => {
    carousels.forEach(updateCarouselControls);
  });

  toggles.forEach((toggle) => {
    const targetId = toggle.getAttribute('data-nm-toggle');

    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      setExpanded(targetId, !expanded);
    });
  });

  closers.forEach((closer) => {
    closer.addEventListener('click', () => {
      setExpanded(closer.getAttribute('data-nm-close'), false);
    });
  });

  const drawer = getTarget('nm-mobile-drawer');

  if (drawer) {
    drawer.addEventListener('click', (event) => {
      if (event.target === drawer) {
        setExpanded('nm-mobile-drawer', false);
      }
    });
  }

  if (window.location.hash === '#newsmu-newsletter-modal') {
    setExpanded('nm-subscribe-modal', true);
  }

  const visibleFocusable = (target) => Array.from(target.querySelectorAll(focusableSelector)).filter((element) => {
    const style = window.getComputedStyle(element);

    return style.visibility !== 'hidden' && style.display !== 'none';
  });

  const openFocusLockTarget = () => scrollLockTargetIds.map(getTarget).find((target) => target && !target.hasAttribute('hidden'));

  const fallbackCopy = (text) => {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.top = '-1000px';
    document.body.appendChild(textarea);
    textarea.select();

    try {
      document.execCommand('copy');
    } finally {
      textarea.remove();
    }
  };

  copyButtons.forEach((button) => {
    const url = button.getAttribute('data-nm-copy-url');
    const label = button.getAttribute('data-nm-copy-label') || '';
    const success = button.getAttribute('data-nm-copy-success') || label;
    const textNode = button.querySelector('span');

    if (!url) {
      return;
    }

    button.addEventListener('click', async () => {
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(url);
        } else {
          fallbackCopy(url);
        }

        button.classList.add('is-copied');

        if (textNode) {
          textNode.textContent = success;
        }

        window.setTimeout(() => {
          button.classList.remove('is-copied');

          if (textNode) {
            textNode.textContent = label;
          }
        }, 1800);
      } catch (error) {
        if (textNode) {
          textNode.textContent = label;
        }
      }
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Tab') {
      const target = openFocusLockTarget();

      if (!target) {
        return;
      }

      const focusable = visibleFocusable(target);

      if (!focusable.length) {
        event.preventDefault();
        return;
      }

      const first = focusable[0];
      const last = focusable[focusable.length - 1];

      if (!target.contains(document.activeElement)) {
        event.preventDefault();
        first.focus({ preventScroll: true });
        return;
      }

      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus({ preventScroll: true });
        return;
      }

      if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus({ preventScroll: true });
      }

      return;
    }

    if (event.key !== 'Escape') {
      return;
    }

    toggles.forEach((toggle) => {
      setExpanded(toggle.getAttribute('data-nm-toggle'), false);
    });
  });
});
