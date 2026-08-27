// Прогресс-линия и маркер вдоль секции "маршрут авто" + подсветка
// активного этапа при скролле.
export function initializeProcessProgress() {
	const processWrapper = document.getElementById('processWrap');
	if (!processWrapper) return;

	const routeProgress = document.getElementById('routeProgress');
	const routeMarker = document.getElementById('routeMarker');

	ScrollTrigger.create({
		trigger: processWrapper,
		start: 'top 60%',
		end: 'bottom 70%',
		scrub: .6,
		onUpdate: (self) => {
			const progressPercent = self.progress * 100;
			routeProgress.style.height = progressPercent + '%';
			routeMarker.style.top = (14 + (processWrapper.offsetHeight - 28) * self.progress) + 'px';
		},
	});

	document.querySelectorAll('[data-stage]').forEach((stageElement) => {
		ScrollTrigger.create({
			trigger: stageElement,
			start: 'top 60%',
			end: 'bottom 40%',
			onEnter: () => stageElement.classList.add('active'),
			onEnterBack: () => stageElement.classList.add('active'),
		});
	});
}
