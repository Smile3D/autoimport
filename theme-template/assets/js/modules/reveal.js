// Общая scroll-reveal анимация для элементов .reveal + стаггер для карточек
// внутри сеточных секций (pain, advantages, guarantees, testimonials).
const STAGGERED_GRID_SELECTORS = [
	['.pain-grid', '.pain-card'],
	['.adv-grid', '.adv-card'],
	['.guarantee-grid', '.guarantee-card'],
	['.testi-grid', '.testi-card'],
];

export function initializeScrollReveal() {
	gsap.utils.toArray('.reveal').forEach((revealElement) => {
		gsap.to(revealElement, {
			opacity: 1,
			y: 0,
			duration: .8,
			ease: 'power2.out',
			scrollTrigger: { trigger: revealElement, start: 'top 85%' },
		});
	});

	STAGGERED_GRID_SELECTORS.forEach(([parentSelector, childSelector]) => {
		document.querySelectorAll(parentSelector).forEach((parentElement) => {
			const childElements = parentElement.querySelectorAll(childSelector);
			gsap.set(childElements, { opacity: 0, y: 24 });
			gsap.to(childElements, {
				opacity: 1,
				y: 0,
				duration: .65,
				stagger: .1,
				ease: 'power2.out',
				scrollTrigger: { trigger: parentElement, start: 'top 82%' },
			});
		});
	});
}
