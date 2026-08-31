/** Carrossel genérico: setas, arrasto/touch nativo (scroll-snap) e autoplay com loop. */
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initCarousels() {
  const carousels = document.querySelectorAll('[data-uro-carousel]');
  if (!carousels.length) return;

  carousels.forEach((c) => {
    const track = c.querySelector('[data-uro-track]');
    const prev = c.querySelector('[data-uro-prev]');
    const next = c.querySelector('[data-uro-next]');
    if (!track) return;

    const step = () => {
      const card = track.firstElementChild;
      if (!card) return track.clientWidth;
      const gap = parseFloat(getComputedStyle(track).gap) || 16;
      return card.getBoundingClientRect().width + gap;
    };

    prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));

    if (reduce()) return;

    const timer = setInterval(() => {
      if (document.hidden) return;
      const max = track.scrollWidth - track.clientWidth - 4;
      if (track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
      else track.scrollBy({ left: step(), behavior: 'smooth' });
    }, 4500);

    ['pointerdown', 'mouseenter', 'focusin'].forEach((ev) =>
      c.addEventListener(ev, () => clearInterval(timer), { once: true })
    );
  });
}
