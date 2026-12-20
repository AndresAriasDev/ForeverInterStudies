(() => {
	document.querySelectorAll('[data-postales]').forEach((mesa) => {
		const postales = [...mesa.children];
		const partes = (postal) => [postal.querySelector('.postal__frente'), postal.querySelector('.postal__dorso')];
		const girar = (postal, abrir, enfocar = false) => {
			const [frente, dorso] = partes(postal);
			postal.classList.toggle('es-girada', abrir);
			frente.setAttribute('aria-expanded', abrir);
			frente.inert = abrir;
			dorso.inert = !abrir;
			if (enfocar) (abrir ? dorso.querySelector('a') : frente).focus({ preventScroll: true });
		};
		const cerrar = (enfocar) => postales.forEach((p) => p.classList.contains('es-girada') && girar(p, false, enfocar));

		postales.forEach((postal) => {
			const [frente, dorso] = partes(postal);
			girar(postal, false);
			frente.addEventListener('click', () => {
				cerrar();
				girar(postal, true, true);
			});
			dorso.addEventListener('click', (e) => e.target.closest('a') || girar(postal, false, true));
		});
		mesa.addEventListener('keydown', (e) => e.key === 'Escape' && cerrar(true));

		mesa.classList.add('por-repartir');
		new IntersectionObserver((vistas, ojo) => {
			if (!vistas.some((v) => v.isIntersecting)) return;
			ojo.disconnect();
			mesa.classList.remove('por-repartir');
			setTimeout(() => getComputedStyle(mesa).overflowX !== 'visible' || mesa.querySelector('.es-girada') || girar(postales[0], true), 1100);
		}, { threshold: .35 }).observe(mesa);
	});
})();
