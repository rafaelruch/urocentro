import './css/main.css';

import { initHeader, syncHeaderHeight } from './js/header.js';
import { initReveal, initTextReveal } from './js/reveal.js';
import { initHeroParallax, initHeroSlideshow } from './js/hero.js';
import { initCarousels } from './js/carousel.js';
import { initSmoothScroll, initCounters, initMagnetic, initProgress } from './js/effects.js';
import {
  initStickyNav,
  initParallax,
  initClipReveal,
  initTimeline,
  initStickyCta,
} from './js/scroll.js';

const boot = () => {
  syncHeaderHeight();
  initHeader();
  initReveal();
  initTextReveal();
  initHeroParallax();
  initHeroSlideshow();
  initCarousels();
  initSmoothScroll();
  initCounters();
  initMagnetic();
  initProgress();
  initStickyNav();
  initParallax();
  initClipReveal();
  initTimeline();
  initStickyCta();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
