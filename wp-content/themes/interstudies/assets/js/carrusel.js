(() => {
	const quieto = matchMedia('(prefers-reduced-motion: reduce)');
	const raton = matchMedia('(hover: hover)');

	document.querySelectorAll('[data-carrusel]').forEach((pista) => {
		const items = [...pista.children];
		const segundos = items.length > 2 ? Number(pista.dataset.carrusel) : 0;
		const nav = document.createElement('div');
		let actual = items[0];
		let cuadro = 0;
		let pausa = 0;
		let turno = 0;
		let toca = false;
		let visible = false;

		const centro = (el) => { const r = el.getBoundingClientRect(); return r.left + r.width / 2; };
		const lejos = (item) => centro(item) - centro(pista);
		const desliza = () => getComputedStyle(pista).overflowX !== 'visible' && pista.scrollWidth - pista.clientWidth > 2;
		const ir = (item, behavior) => pista.scrollTo({ left: pista.scrollLeft + lejos(item), behavior });
		const pasar = (item) => ir(item, quieto.matches ? 'instant' : 'smooth');

		const puntos = items.map((item) => {
			const punto = document.createElement('button');
			punto.type = 'button';
			punto.addEventListener('click', () => pasar(item));
			return punto;
		});
		const pintar = () => {
			cuadro = 0;
			const vistos = items.filter((item) => !item.hidden);
			actual = vistos.reduce((cerca, item) => (Math.abs(lejos(item)) < Math.abs(lejos(cerca)) ? item : cerca));
			nav.classList.toggle('es-visible', desliza());
			puntos.forEach((punto, i) => {
				punto.hidden = items[i].hidden;
				punto.setAttribute('aria-current', items[i] === actual);
				punto.setAttribute('aria-label', `Ir a ${vistos.indexOf(items[i]) + 1} de ${vistos.length}`);
			});
		};

		// Sin fin: con la pista quieta, el elemento del extremo pasa al otro lado. No se clona nada.
		const acomodar = () => {
			if (toca) return;
			if (!desliza()) {
				if (pista.firstElementChild !== items[0]) pista.append(...items);
				return;
			}
			if (actual === pista.firstElementChild) pista.prepend(pista.lastElementChild);
			else if (actual === pista.lastElementChild) pista.append(pista.firstElementChild);
			else return;
			ir(actual, 'instant');
		};
		const esperar = () => {
			clearTimeout(turno);
			turno = setTimeout(() => {
				const ocupado = toca || !visible || document.hidden || quieto.matches || !desliza()
					|| (raton.matches && pista.matches(':hover')) || pista.querySelector(':focus-visible')
					|| actual.querySelector('[aria-expanded="true"]');
				if (!ocupado) pasar(actual.nextElementSibling);
				esperar();
			}, segundos * 1000);
		};
		const mover = () => {
			cuadro ||= requestAnimationFrame(pintar);
			if (!segundos) return;
			clearTimeout(pausa);
			pausa = setTimeout(acomodar, 150);
			esperar();
		};

		nav.className = 'carrusel__nav';
		nav.append(...puntos);
		pista.after(nav);
		pista.addEventListener('scroll', mover, { passive: true });
		new ResizeObserver(mover).observe(pista);
		if (!segundos) return;
		pista.addEventListener('touchstart', () => { toca = true; }, { passive: true });
		['touchend', 'touchcancel'].forEach((fin) => pista.addEventListener(fin, () => { toca = false; mover(); }, { passive: true }));
		new IntersectionObserver(([vista]) => { visible = vista.isIntersecting; }, { threshold: .5 }).observe(pista);
	});
})();
