// Бесконечная бегущая строка со статистикой под hero.
export function initializeMarquee() {
	const marqueeTrack = document.getElementById('marqueeTrack');
	gsap.to(marqueeTrack, { xPercent: -50, duration: 26, ease: 'none', repeat: -1 });
}
