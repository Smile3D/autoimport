// Состояние шапки при скролле: затемнение при прокрутке.
export function initializeNavigationScroll() {
	const siteNavigation = document.getElementById('siteNav');

	ScrollTrigger.create({
		start: 40,
		end: 99999,
		onUpdate: (self) => {
			siteNavigation.classList.toggle('scrolled', self.scroll() > 40);
		},
	});
}
