/** Reveal on scroll (progressive enhancement) + reveal de texto por palavras. */
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initReveal() {
  const els = document.querySelectorAll('.uro-reveal');
  if (!els.length) return;

  if (reduce() || !('IntersectionObserver' in window)) {
    els.forEach((el) => el.classList.add('is-in'));
    return;
  }

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('is-in');
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
  );
  els.forEach((el) => io.observe(el));
}

/** Divide o texto em palavras animáveis: <span class="uro-word"> */
export function initTextReveal() {
  const targets = document.querySelectorAll('[data-uro-splittext]');
  if (!targets.length || reduce()) return;

  targets.forEach((el) => {
    const words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words
      .map((w, i) => `<span class="uro-wordwrap"><span class="uro-word" style="--i:${i}">${w}</span></span>`)
      .join(' ');
  });

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('is-in');
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.2 }
  );
  targets.forEach((el) => io.observe(el));
}
