// Лёгкая пульсация плавающей CTA-кнопки в углу экрана.
export function initializeFloatingCta() {
	gsap.to('.float-cta', { y: -6, duration: 1.4, repeat: -1, yoyo: true, ease: 'sine.inOut' });
}
