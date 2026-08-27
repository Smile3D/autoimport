import { initializeNavigationScroll } from './modules/nav.js';
import { initializeHeroAnimation } from './modules/hero.js';
import { initializeMarquee } from './modules/marquee.js';
import { initializeScrollReveal } from './modules/reveal.js';
import { initializeProcessProgress } from './modules/process.js';
import { initializeFaqAccordion } from './modules/faq.js';
import { initializeFloatingCta } from './modules/float-cta.js';

gsap.registerPlugin(ScrollTrigger);
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

initializeNavigationScroll();
initializeHeroAnimation();
initializeMarquee();
initializeScrollReveal();
initializeProcessProgress();
initializeFaqAccordion();
initializeFloatingCta();

if (prefersReducedMotion) {
	gsap.globalTimeline.timeScale(50);
	document.querySelectorAll('.reveal').forEach((revealElement) => {
		revealElement.style.opacity = 1;
		revealElement.style.transform = 'none';
	});
}
