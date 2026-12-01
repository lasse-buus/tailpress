(() => {
  document.documentElement.classList.add('js');
  const html = document.documentElement;
  const themeToggle = document.querySelector('[data-theme-toggle]');
  const themeKey = 'tailpress-theme';

  function getPreferredTheme() {
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      return 'dark';
    }

    return 'light';
  }

  function applyTheme(theme) {
    const resolvedTheme = theme === 'dark' ? 'dark' : 'light';
    html.classList.toggle('dark', resolvedTheme === 'dark');

    if (themeToggle) {
      themeToggle.setAttribute('aria-pressed', resolvedTheme === 'dark' ? 'true' : 'false');
      themeToggle.setAttribute(
        'aria-label',
        resolvedTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
      );
    }
  }

  function setTheme(theme) {
    applyTheme(theme);
    try {
      window.localStorage.setItem(themeKey, theme);
    } catch (error) {
      // Ignore storage errors from private browsing restrictions.
    }
  }

  let initialTheme = getPreferredTheme();
  try {
    const storedTheme = window.localStorage.getItem(themeKey);
    if (storedTheme === 'dark' || storedTheme === 'light') {
      initialTheme = storedTheme;
    }
  } catch (error) {
    // Ignore storage errors from private browsing restrictions.
  }

  applyTheme(initialTheme);

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const nextTheme = html.classList.contains('dark') ? 'light' : 'dark';
      setTheme(nextTheme);
    });
  }

  function initCarousel(root) {
    const track = root.querySelector('[data-carousel-track]');
    const prev = root.querySelector('[data-carousel-prev]');
    const next = root.querySelector('[data-carousel-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let frame = 0;

    if (!track || !prev || !next) {
      return;
    }

    function update() {
      frame = 0;
      const max = track.scrollWidth - track.clientWidth;
      prev.disabled = track.scrollLeft <= 1;
      next.disabled = track.scrollLeft >= max - 1;
    }

    function requestUpdate() {
      if (!frame) {
        frame = window.requestAnimationFrame(update);
      }
    }

    function go(direction) {
      const slide = track.firstElementChild;
      if (!slide) {
        return;
      }

      const gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
      track.scrollBy({
        left: direction * (slide.offsetWidth + gap),
        behavior: reducedMotion.matches ? 'instant' : 'smooth',
      });
    }

    prev.addEventListener('click', () => go(-1));
    next.addEventListener('click', () => go(1));
    track.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
    track.addEventListener('keydown', (event) => {
      if (event.target !== track || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
        return;
      }

      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        go(-1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        go(1);
      }
    });

    update();
  }

  document.querySelectorAll('[data-carousel]').forEach(initCarousel);

  function initTabs(root) {
    const tabs = Array.from(root.querySelectorAll('[role="tab"]'));
    const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));

    if (tabs.length < 2 || panels.some((panel) => !panel)) {
      return;
    }

    function select(index, focus) {
      tabs.forEach((tab, i) => {
        const active = i === index;
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.tabIndex = active ? 0 : -1;
        panels[i].hidden = !active;
      });

      if (focus) {
        tabs[index].focus();
      }
    }

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => select(index, false));
      tab.addEventListener('keydown', (event) => {
        if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
          return;
        }

        if (event.key === 'ArrowRight') {
          event.preventDefault();
          select((index + 1) % tabs.length, true);
        } else if (event.key === 'ArrowLeft') {
          event.preventDefault();
          select((index - 1 + tabs.length) % tabs.length, true);
        }
      });
    });

    const initial = tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true');
    select(initial < 0 ? 0 : initial, false);
  }

  document.querySelectorAll('[data-tabs]').forEach(initTabs);

  document.querySelectorAll('[data-copy]').forEach((button) => {
    const idleLabel = button.textContent;
    const copiedLabel = button.getAttribute('data-copied-label') || 'Copied';
    let timer = 0;

    button.addEventListener('click', () => {
      const pre = document.getElementById(button.getAttribute('data-copy-target'));
      if (!pre || !navigator.clipboard) {
        return;
      }

      navigator.clipboard.writeText(pre.textContent).then(() => {
        button.textContent = copiedLabel;
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
          button.textContent = idleLabel;
        }, 2000);
      }).catch(() => {});
    });
  });

  const siteMenu = document.getElementById('site-menu');
  const menuToggle = document.querySelector('.menu-toggle');
  const menuClose = document.querySelector('.menu-close');
  const menuBackdrop = document.querySelector('[data-menu-backdrop]');
  const submenuToggles = Array.from(document.querySelectorAll('.submenu-toggle'));
  const submenuItems = Array.from(document.querySelectorAll('.menu-item-has-children'));
  const desktopMedia = window.matchMedia('(min-width: 1024px)');
  let previousFocus = null;
  let suppressFocusOpen = false;

  if (!siteMenu || !menuToggle || !menuClose) {
    return;
  }

  const focusableSelector =
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  function isDesktop() {
    return desktopMedia.matches;
  }

  function isMenuOpen() {
    return siteMenu.getAttribute('data-menu-open') === 'true';
  }

  function setSubmenuState(toggle, expanded) {
    const submenuId = toggle.getAttribute('aria-controls');
    const submenu = submenuId ? document.getElementById(submenuId) : null;

    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    if (submenu) {
      submenu.hidden = !expanded;
    }
  }

  function closeAllSubmenus() {
    submenuToggles.forEach((toggle) => setSubmenuState(toggle, false));
  }

  function setMenuState(open) {
    siteMenu.setAttribute('data-menu-open', open ? 'true' : 'false');
    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuClose.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('menu-open', open);

    if (menuBackdrop) {
      menuBackdrop.hidden = !(open && !isDesktop());
    }

    if (open && !isDesktop()) {
      siteMenu.setAttribute('role', 'dialog');
      siteMenu.setAttribute('aria-modal', 'true');
    } else {
      siteMenu.removeAttribute('role');
      siteMenu.removeAttribute('aria-modal');
    }

    if (!open) {
      closeAllSubmenus();
    }
  }

  function getFocusableElements() {
    return Array.from(siteMenu.querySelectorAll(focusableSelector)).filter((el) => {
      return el.offsetParent !== null || el === document.activeElement;
    });
  }

  function openMenu() {
    previousFocus = document.activeElement;
    setMenuState(true);

    const focusables = getFocusableElements();
    if (focusables.length > 0) {
      focusables[0].focus();
    }
  }

  function closeMenu({ restoreFocus = true } = {}) {
    setMenuState(false);
    if (restoreFocus && previousFocus instanceof HTMLElement) {
      previousFocus.focus();
    }
    previousFocus = null;
  }

  function onMenuKeyDown(event) {
    if (event.key === 'Escape') {
      const expandedToggle = submenuToggles.find((toggle) => toggle.getAttribute('aria-expanded') === 'true');

      if (expandedToggle) {
        setSubmenuState(expandedToggle, false);
        // Returning focus to the toggle must not let focusin reopen it on desktop.
        suppressFocusOpen = true;
        expandedToggle.focus();
        suppressFocusOpen = false;
        return;
      }

      if (!isDesktop() && isMenuOpen()) {
        closeMenu();
      }
      return;
    }

    if (event.key !== 'Tab' || isDesktop() || !isMenuOpen()) {
      return;
    }

    const focusables = getFocusableElements();
    if (!focusables.length) {
      return;
    }

    const first = focusables[0];
    const last = focusables[focusables.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
      return;
    }

    if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }

  function onResizeChange(event) {
    if (!event.matches || !isMenuOpen()) {
      return;
    }

    setMenuState(false);
    previousFocus = null;

    // The sheet header, close button and CTA are display:none at lg (and browsers may already
    // have dropped focus to <body>); move focus to a visible nav link instead of losing it.
    const active = document.activeElement;
    const focusLost = !active || active === document.body;
    const focusHidden = active instanceof HTMLElement && siteMenu.contains(active) && active.offsetParent === null;
    if (focusLost || focusHidden) {
      const firstLink = siteMenu.querySelector('.site-menu-list a[href]');
      if (firstLink instanceof HTMLElement) {
        firstLink.focus();
      }
    }
  }

  menuToggle.addEventListener('click', () => {
    if (isMenuOpen()) {
      closeMenu();
      return;
    }

    openMenu();
  });

  menuClose.addEventListener('click', () => closeMenu());

  if (menuBackdrop) {
    menuBackdrop.addEventListener('click', () => closeMenu());
  }

  submenuToggles.forEach((toggle) => {
    toggle.addEventListener('click', (event) => {
      event.preventDefault();
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      setSubmenuState(toggle, !expanded);
    });

    toggle.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') {
        return;
      }

      event.preventDefault();
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      setSubmenuState(toggle, !expanded);
    });
  });

  submenuItems.forEach((item) => {
    const toggle = item.querySelector(':scope > .submenu-toggle');
    if (!toggle) {
      return;
    }

    item.addEventListener('mouseenter', () => {
      if (isDesktop()) {
        setSubmenuState(toggle, true);
      }
    });

    item.addEventListener('mouseleave', () => {
      if (isDesktop()) {
        setSubmenuState(toggle, false);
      }
    });

    item.addEventListener('focusin', () => {
      if (isDesktop() && !suppressFocusOpen) {
        setSubmenuState(toggle, true);
      }
    });

    item.addEventListener('focusout', (event) => {
      if (!isDesktop()) {
        return;
      }

      const next = event.relatedTarget;
      if (next instanceof Node && item.contains(next)) {
        return;
      }

      setSubmenuState(toggle, false);
    });
  });

  siteMenu.addEventListener('keydown', onMenuKeyDown);
  desktopMedia.addEventListener('change', onResizeChange);

  setMenuState(false);
})();
