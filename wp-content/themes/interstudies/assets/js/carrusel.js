(() => {
	const suave = matchMedia('(prefers-reduced-motion: no-preference)');

	document.querySelectorAll('[data-carrusel]').forEach((pista) => {
		const items = [...pista.children];
		const nav = document.createElement('div');
		const cuenta = document.createElement('span');
		const crear = (nombre, paso) => {
			const b = document.createElement('button');
			b.type = 'button';
			b.setAttribute('aria-label', nombre);
			b.addEventListener('click', () => ir(actual + paso));
			return b;
		};
		const anterior = crear('Anterior', -1);
		const siguiente = crear('Siguiente', 1);
		let actual = 0;
		let espera = 0;

		const distancia = (i) => items[i].offsetLeft - items[0].offsetLeft;
		const ir = (i) => {
			const destino = Math.min(Math.max(i, 0), items.length - 1);
			pista.scrollTo({ left: distancia(destino), behavior: suave.matches ? 'smooth' : 'auto' });
		};
		const pintar = () => {
			espera = 0;
			const tope = pista.scrollWidth - pista.clientWidth;
			const x = pista.scrollLeft;
			actual = x >= tope - 2
				? items.length - 1
				: items.reduce((cerca, _, i) => (Math.abs(distancia(i) - x) < Math.abs(distancia(cerca) - x) ? i : cerca), 0);
			nav.classList.toggle('es-visible', tope > 2);
			cuenta.textContent = `${actual + 1} de ${items.length}`;
			anterior.disabled = actual === 0;
			siguiente.disabled = actual === items.length - 1;
		};
		const pedir = () => { espera ||= requestAnimationFrame(pintar); };

		nav.className = 'carrusel__nav';
		nav.append(anterior, cuenta, siguiente);
		pista.after(nav);
		pista.addEventListener('scroll', pedir, { passive: true });
		new ResizeObserver(pedir).observe(pista);
	});
})();
