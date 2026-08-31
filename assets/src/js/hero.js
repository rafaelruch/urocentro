/** Hero: parallax da mídia + slideshow com crossfade. */
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initHeroParallax() {
  if (reduce()) return;
  const hero = document.querySelector('.uro-hero');
  const media = document.querySelector('.uro-hero__slides');
  if (!hero || !media) return;

  let ticking = false;
  const update = () => {
    const top = hero.getBoundingClientRect().top;
    if (top < window.innerHeight && top > -hero.offsetHeight) {
      const y = Math.max(0, -top) * 0.08;
      media.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0)`;
    }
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

export function initHeroSlideshow() {
  const slides = document.querySelectorAll('.uro-hero__slide');
  if (slides.length < 2 || reduce()) return;

  let i = 0;
  setInterval(() => {
    if (document.hidden) return;
    slides[i].classList.remove('is-active');
    i = (i + 1) % slides.length;
    slides[i].classList.add('is-active');
  }, 5500);
}
