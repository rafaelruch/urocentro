/** Efeitos de scroll das páginas internas. */
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Índice lateral fixo: destaca a seção visível e rola suave até ela. */
export function initStickyNav() {
  const nav = document.querySelector('[data-uro-secnav]');
  if (!nav) return;
  const links = [...nav.querySelectorAll('a[href^="#"]')];
  const sections = links
    .map((a) => document.querySelector(a.getAttribute('href')))
    .filter(Boolean);
  if (!sections.length) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        links.forEach((l) => l.classList.remove('is-active'));
        const active = links.find((l) => l.getAttribute('href') === `#${e.target.id}`);
        active?.classList.add('is-active');
      });
    },
    { rootMargin: '-30% 0px -60% 0px', threshold: 0 }
  );
  sections.forEach((s) => io.observe(s));
}

/** Parallax genérico: [data-uro-parallax="0.15"]. */
export function initParallax() {
  if (reduce()) return;
  const els = [...document.querySelectorAll('[data-uro-parallax]')];
  if (!els.length) return;

  let ticking = false;
  const update = () => {
    const vh = window.innerHeight;
    els.forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      const speed = parseFloat(el.getAttribute('data-uro-parallax')) || 0.12;
      const offset = (r.top + r.height / 2 - vh / 2) * -speed;
      el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
    });
    ticking = false;
  };
  window.addEventListener(
    'scroll',
    () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    },
    { passive: true }
  );
  update();
}

/** Revelação de imagem por clip-path ao entrar na viewport. */
export function initClipReveal() {
  const els = document.querySelectorAll('[data-uro-clip]');
  if (!els.length) return;
  if (reduce()) {
    els.forEach((el) => el.classList.add('is-in'));
    return;
  }
  // Observa o elemento-pai: o clip-path que esconde o alvo zera a área visível
  // que o IntersectionObserver mede, e o alvo nunca dispararia a própria
  // revelação (o efeito impediria o gatilho do efeito).
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.querySelectorAll('[data-uro-clip]').forEach((t) => t.classList.add('is-in'));
        io.unobserve(e.target);
      });
    },
    { threshold: 0.25 }
  );
  els.forEach((el) => io.observe(el.parentElement || el));
}

/** Timeline de etapas: preenche a linha conforme o scroll. */
export function initTimeline() {
  const lines = document.querySelectorAll('[data-uro-timeline]');
  if (!lines.length) return;
  if (reduce()) {
    lines.forEach((l) => l.style.setProperty('--fill', '100%'));
    return;
  }
  let ticking = false;
  const update = () => {
    lines.forEach((l) => {
      const r = l.getBoundingClientRect();
      const vh = window.innerHeight;
      const p = Math.min(1, Math.max(0, (vh * 0.75 - r.top) / (r.height || 1)));
      l.style.setProperty('--fill', `${(p * 100).toFixed(1)}%`);
    });
    ticking = false;
  };
  window.addEventListener(
    'scroll',
    () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    },
    { passive: true }
  );
  update();
}

/** Barra de CTA que aparece ao rolar (mobile e desktop). */
export function initStickyCta() {
  const bar = document.querySelector('[data-uro-stickycta]');
  if (!bar) return;
  const onScroll = () => {
    bar.classList.toggle('is-in', window.scrollY > window.innerHeight * 0.8);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}
