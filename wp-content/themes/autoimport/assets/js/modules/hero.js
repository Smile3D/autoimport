export function initializeHeroAnimation() {
	document.querySelectorAll('.hero h1 .line span').forEach((headlineLineSpan) => {
		headlineLineSpan.style.display = 'inline-block';
	});

	const heroTimeline = gsap.timeline({ defaults: { ease: 'power3.out' } });
	heroTimeline
		.from('.hero-eyebrow', { opacity: 0, y: 16, duration: .6 })
		.from('.hero h1 .line span', { yPercent: 110, duration: .85, stagger: .1 }, '-=.3')
		.from('.hero p.lead', { opacity: 0, y: 16, duration: .6 }, '-=.4')
		.from('.hero-ctas a', { opacity: 0, y: 14, duration: .5, stagger: .1 }, '-=.3')
		.from('.hero-chip', { opacity: 0, y: 10, duration: .4, stagger: .08 }, '-=.2')
		.from('.cost-preview-plate', { opacity: 0, scale: .92, duration: .8 }, '-=.9');

	gsap.to('.cost-preview-plate', {
		boxShadow: '0 0 60px rgba(227,30,43,.25)',
		repeat: -1,
		yoyo: true,
		duration: 2.2,
		ease: 'sine.inOut',
	});

	const prefersReducedMotionForCostPreview = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('[data-count]').forEach((countElement) => {
		const targetValue = parseFloat(countElement.dataset.count) || 0;

		if (prefersReducedMotionForCostPreview) {
			countElement.textContent = '$' + targetValue.toLocaleString('en-US');
			return;
		}

		const counter = { value: 0 };
		gsap.to(counter, {
			value: targetValue,
			duration: 1.3,
			ease: 'power2.out',
			onUpdate: () => {
				countElement.textContent = '$' + Math.round(counter.value).toLocaleString('en-US');
			},
		});
	});

	document.querySelectorAll('[data-label]').forEach((labelElement) => {
		labelElement.textContent = labelElement.dataset.label;
	});
}
