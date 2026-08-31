/** Efeitos premium: smooth scroll, contadores, botões magnéticos, tilt e barra de progresso. */
import Lenis from 'lenis';

const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Smooth scroll suave (Lenis) com suporte a âncoras. */
export function initSmoothScroll() {
  if (reduce()) return null;

  const lenis = new Lenis({
    duration: 1.1,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    touchMultiplier: 1.6,
  });

  const raf = (time) => {
    lenis.raf(time);
    requestAnimationFrame(raf);
  };
  requestAnimationFrame(raf);

  // Âncoras internas respeitam a altura real do header fixo.
  const headerOffset = () => {
    const v = getComputedStyle(document.documentElement).getPropertyValue('--uro-header-h');
    return (parseInt(v, 10) || 150) + 28;
  };
  document.querySelectorAll('a[href^="#"]').forEach((a) => {
    const id = a.getAttribute('href');
    if (!id || id === '#') return;
    a.addEventListener('click', (e) => {
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      lenis.scrollTo(target, { offset: -headerOffset() });
    });
  });

  // Pausa o smooth scroll quando o mega-menu está aberto.
  const root = document.documentElement;
  new MutationObserver(() => {
    root.classList.contains('uro-menu-open') ? lenis.stop() : lenis.start();
  }).observe(root, { attributes: true, attributeFilter: ['class'] });

  return lenis;
}

/** Contadores animados: <span data-uro-count="120" data-suffix="+">. */
export function initCounters() {
  const els = document.querySelectorAll('[data-uro-count]');
  if (!els.length) return;

  const run = (el) => {
    const target = parseFloat(el.getAttribute('data-uro-count')) || 0;
    const suffix = el.getAttribute('data-suffix') || '';
    if (reduce()) {
      el.textContent = target + suffix;
      return;
    }
    const dur = 1400;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min(1, (now - start) / dur);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          run(e.target);
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.5 }
  );
  els.forEach((el) => io.observe(el));
}

/** Botões magnéticos: leve atração ao cursor. */
export function initMagnetic() {
  if (reduce() || window.matchMedia('(pointer: coarse)').matches) return;
  document.querySelectorAll('[data-uro-magnetic]').forEach((el) => {
    const strength = 0.28;
    el.addEventListener('pointermove', (e) => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - (r.left + r.width / 2)) * strength;
      const y = (e.clientY - (r.top + r.height / 2)) * strength;
      el.style.transform = `translate3d(${x}px, ${y}px, 0)`;
    });
    el.addEventListener('pointerleave', () => {
      el.style.transform = '';
    });
  });
}

/** Barra de progresso de leitura no topo. */
export function initProgress() {
  const bar = document.querySelector('[data-uro-progress]');
  if (!bar) return;
  const update = () => {
    const h = document.documentElement.scrollHeight - window.innerHeight;
    const p = h > 0 ? (window.scrollY / h) * 100 : 0;
    bar.style.width = `${p}%`;
  };
  update();
  window.addEventListener('scroll', update, { passive: true });
}
