/** Header: estado sólido no scroll + mega-menu (abrir/fechar/trocar categoria). */
/** Mede a altura real do header e expõe em --uro-header-h (usado por âncoras e sticky). */
export function syncHeaderHeight() {
  const wrap = document.querySelector('[data-uro-header]');
  if (!wrap) return;
  const set = () => {
    const h = Math.round(wrap.getBoundingClientRect().height);
    document.documentElement.style.setProperty('--uro-header-h', `${h}px`);
  };
  set();
  window.addEventListener('resize', set, { passive: true });
  if ('ResizeObserver' in window) new ResizeObserver(set).observe(wrap);
}

export function initHeader() {
  const wrap = document.querySelector('[data-uro-header]');
  if (wrap) {
    const onScroll = () => {
      wrap.classList.toggle('is-solid', window.scrollY > 30);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  const overlay = document.querySelector('[data-uro-overlay]');
  const openBtn = document.querySelector('[data-uro-menu-open]');
  const closeBtn = document.querySelector('[data-uro-menu-close]');
  const root = document.documentElement;

  const openMenu = () => {
    root.classList.add('uro-menu-open');
    overlay?.setAttribute('aria-hidden', 'false');
    openBtn?.setAttribute('aria-expanded', 'true');
    closeBtn?.focus();
  };
  const closeMenu = () => {
    root.classList.remove('uro-menu-open');
    overlay?.setAttribute('aria-hidden', 'true');
    openBtn?.setAttribute('aria-expanded', 'false');
    openBtn?.focus();
  };

  openBtn?.addEventListener('click', openMenu);
  closeBtn?.addEventListener('click', closeMenu);

  if (overlay) {
    overlay.querySelectorAll('[data-close]').forEach((a) => a.addEventListener('click', closeMenu));

    const cats = overlay.querySelectorAll('.uro-mega__cat[data-cat]');
    const panels = overlay.querySelectorAll('.uro-mega__panel');
    const activate = (c) => {
      cats.forEach((x) => x.classList.remove('is-active'));
      panels.forEach((p) => p.classList.remove('is-active'));
      c.classList.add('is-active');
      overlay
        .querySelector(`.uro-mega__panel[data-panel="${c.getAttribute('data-cat')}"]`)
        ?.classList.add('is-active');
    };
    cats.forEach((c) => {
      c.addEventListener('click', () => activate(c));
      c.addEventListener('mouseenter', () => {
        if (window.innerWidth >= 900) activate(c);
      });
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && root.classList.contains('uro-menu-open')) closeMenu();
  });
}
