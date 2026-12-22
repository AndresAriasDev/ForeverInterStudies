(() => {
	const copiar = document.querySelector('[data-copiar]');
	if (copiar && navigator.clipboard) {
		const rotulo = copiar.textContent;
		copiar.hidden = false;
		copiar.setAttribute('aria-live', 'polite');
		copiar.addEventListener('click', async () => {
			try {
				await navigator.clipboard.writeText(copiar.dataset.copiar);
				copiar.textContent = 'Enlace copiado';
				setTimeout(() => { copiar.textContent = rotulo; }, 2000);
			} catch { copiar.hidden = true; }
		});
	}
})();
