// Аккордеон FAQ: раскрытие одного вопроса за раз.
export function initializeFaqAccordion() {
	document.querySelectorAll('.faq-item').forEach((faqItem) => {
		const question = faqItem.querySelector('.faq-q');
		const answer = faqItem.querySelector('.faq-a');

		question.addEventListener('click', () => {
			const isOpen = faqItem.classList.contains('open');

			document.querySelectorAll('.faq-item.open').forEach((openItem) => {
				if (openItem !== faqItem) {
					openItem.classList.remove('open');
					openItem.querySelector('.faq-a').style.maxHeight = null;
				}
			});

			if (isOpen) {
				faqItem.classList.remove('open');
				answer.style.maxHeight = null;
			} else {
				faqItem.classList.add('open');
				answer.style.maxHeight = answer.scrollHeight + 'px';
			}
		});
	});
}
