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

	const indice = document.querySelector('.indice details');
	if (!indice) return;
	// En móvil la lista empieza cerrada para no empujar el artículo.
	if (matchMedia('(max-width: 1000px)').matches) indice.open = false;
	const enlaces = new Map([...indice.querySelectorAll('a')].map((a) => [a.hash.slice(1), a]));
	const titulos = [...enlaces.keys()].map((id) => document.getElementById(decodeURIComponent(id))).filter(Boolean);
	const marcar = () => {
		const actual = titulos.filter((t) => t.getBoundingClientRect().top < innerHeight * .35).pop();
		enlaces.forEach((a, id) => {
			if (actual && decodeURIComponent(id) === actual.id) a.setAttribute('aria-current', 'location');
			else a.removeAttribute('aria-current');
		});
	};
	let espera = 0;
	addEventListener('scroll', () => { espera ||= requestAnimationFrame(() => { espera = 0; marcar(); }); }, { passive: true });
	marcar();
})();
