(function () {
  // Get important elements from the header
  const toggle = document.getElementById('primary-menu-toggle'); // hamburger button
  const nav = document.getElementById('primary-navigation'); // mobile nav container
  const overlay = document.getElementById('menu-overlay'); // dark background layer
  const iconOpen = document.getElementById('icon-menu-open');
  const iconClose = document.getElementById('icon-menu-close');

  // Scroll animations
  (function initScrollAnimations() {
    const items = document.querySelectorAll('[data-animate]');
    if (!items.length) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      items.forEach((el) => el.classList.add('is-inview'));
      return;
    }
    items.forEach((el) => {
      el.style.transition = 'opacity 700ms ease-out, transform 700ms ease-out';
      el.style.opacity = '0';
      el.style.transform = 'translateY(1.5rem)';
      el.style.willChange = 'opacity, transform';
    });
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        entry.target.classList.toggle('is-inview', entry.isIntersecting);
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        } else {
          entry.target.style.opacity = '0';
          entry.target.style.transform = 'translateY(1.5rem)';
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });
    items.forEach((el) => observer.observe(el));
  })();

  if (!toggle || !nav) return;

  const labels = typeof nicoPazNav === 'object' && nicoPazNav !== null ? nicoPazNav : { openLabel: 'Open menu', closeLabel: 'Close menu' };
  const openClassMobile = 'max-lg:translate-x-0';
  const closedClassMobile = 'max-lg:translate-x-full';

  // 📐 Breakpoint updated to 1024px for tablets
  function isDesktop() { return window.matchMedia('(min-width: 1024px)').matches; }

  function collapseForBreakpoint() {
    nav.classList.remove(openClassMobile);
    nav.classList.add(closedClassMobile);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', labels.openLabel);
    if (overlay) {
      overlay.classList.add('opacity-0', 'pointer-events-none');
      overlay.classList.remove('hidden', 'opacity-100'); // Ensure it's not hidden if using opacity transitions
      setTimeout(() => { if (!toggle.getAttribute('aria-expanded') === 'true') overlay.classList.add('hidden'); }, 500);
      overlay.setAttribute('aria-hidden', 'true');
    }
    document.body.classList.remove('overflow-hidden');
    if (iconOpen && iconClose) {
      iconOpen.classList.remove('opacity-0', 'translate-y-4');
      iconClose.classList.add('opacity-0', 'translate-y-4');
    }
  }

  function setOpen(open) {
    if (isDesktop()) { collapseForBreakpoint(); return; }
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? labels.closeLabel : labels.openLabel);
    
    // 🍔 HAMBURGER VS ❌ CROSS TOGGLE
    if (iconOpen && iconClose) {
      iconOpen.classList.toggle('opacity-0', open);
      iconOpen.classList.toggle('translate-y-4', open);
      iconClose.classList.toggle('opacity-0', !open);
      iconClose.classList.toggle('translate-y-4', !open);
    }

    if (open) {
      nav.classList.remove(closedClassMobile);
      nav.classList.add(openClassMobile);
      if (overlay) {
        overlay.classList.remove('hidden', 'pointer-events-none');
        // Small delay to allow display block to apply before opacity transition
        requestAnimationFrame(() => overlay.classList.replace('opacity-0', 'opacity-100'));
      }
      document.body.classList.add('overflow-hidden');
    } else {
      nav.classList.remove(openClassMobile);
      nav.classList.add(closedClassMobile);
      if (overlay) {
        overlay.classList.replace('opacity-100', 'opacity-0');
        overlay.classList.add('pointer-events-none');
        setTimeout(() => overlay.classList.add('hidden'), 500);
      }
      document.body.classList.remove('overflow-hidden');
    }
  }

  toggle.addEventListener('click', function () {
    const expanded = toggle.getAttribute('aria-expanded') === 'true';
    setOpen(!expanded);
  });

  if (overlay) overlay.addEventListener('click', () => setOpen(false));
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => { if (!isDesktop()) setOpen(false); }));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { setOpen(false); toggle.focus(); } });
  window.addEventListener('resize', collapseForBreakpoint, { passive: true });
})();