(() => {
	const header = document.querySelector('.site-header');
	if (!header) return;

	const nav = header.querySelector('.site-nav');
	const burger = header.querySelector('.site-header__hamburguesa');
	const toggles = [...header.querySelectorAll('.menu__enlace--panel')];
	const desktop = matchMedia('(min-width: 1001px)');
	const hover = matchMedia('(hover: hover)');

	const open = (target) => {
		toggles.forEach((t) => t.setAttribute('aria-expanded', String(t === target)));
	};
	const setMenu = (value) => {
		nav.classList.toggle('is-abierto', value);
		burger.setAttribute('aria-expanded', String(value));
		document.documentElement.classList.toggle('menu-abierto', value);
		if (!value) open(null);
	};

	toggles.forEach((t) => {
		t.addEventListener('click', () => {
			const expanded = t.getAttribute('aria-expanded') === 'true';
			open(expanded && !(desktop.matches && hover.matches) ? null : t);
		});
		t.parentElement.addEventListener('pointerenter', () => {
			if (desktop.matches && hover.matches) open(t);
		});
		t.parentElement.addEventListener('pointerleave', () => {
			if (desktop.matches && hover.matches) open(null);
		});
	});

	burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
	nav.addEventListener('click', (e) => {
		if (e.target.closest('a')) setMenu(false);
	});
	desktop.addEventListener('change', () => setMenu(false));
	document.addEventListener('click', (e) => {
		if (!header.contains(e.target)) open(null);
	});
	header.addEventListener('focusout', (e) => {
		if (desktop.matches && e.relatedTarget && !e.target.closest('.menu__item')?.contains(e.relatedTarget)) open(null);
	});
	document.addEventListener('keydown', (e) => {
		if (e.key !== 'Escape') return;
		open(null);
		setMenu(false);
	});

	let last = scrollY;
	addEventListener('scroll', () => {
		const y = Math.max(scrollY, 0);
		const delta = y - last;
		if (Math.abs(delta) < 6 && y > 0) return;
		const busy = nav.classList.contains('is-abierto') || header.querySelector(':focus-visible');
		const hide = delta > 0 && y > 160 && !busy;
		header.classList.toggle('is-oculto', hide);
		if (hide) open(null);
		last = y;
	}, { passive: true });
})();

// Entrada del contenido al bajar: aparece y sube 16 px, una sola vez. Lo que ya se ve al abrir la página no se oculta ni se mueve.
(() => {
	if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	const rejillas = '.opciones, .entradas, .destinos, .boletos, .cifras, .rumbos, .equipo, .testimonios, .mosaico, .info, .proposito, .pasos, .pasos > ol, .acordeon__columna';
	// En escritorio, las postales ya se reparten solas (postales.js).
	const aparte = matchMedia('(min-width: 1241px)').matches ? ', .postales' : '';
	const bloques = new Set();
	document.querySelectorAll(`:is(.section > .wrap, ${rejillas}) > :not(${rejillas}, .acordeon${aparte}), .section > .paises, .invitacion`).forEach((el) => {
		const pista = el.parentElement;
		// Un carrusel entra completo: sus tarjetas ya se mueven de lado.
		bloques.add(pista.matches('.carrusel') && getComputedStyle(pista).overflowX !== 'visible' ? pista : el);
	});

	const ojo = new IntersectionObserver((vistas) => {
		const turnos = new Map();
		vistas.forEach(({ target: el, isIntersecting, boundingClientRect: caja }) => {
			if (!el.classList.contains('por-entrar')) {
				if (!isIntersecting && caja.top >= innerHeight) el.classList.add('por-entrar');
				else ojo.unobserve(el);
				return;
			}
			if (!isIntersecting) return;
			ojo.unobserve(el);
			el.classList.remove('por-entrar');
			// Lo que quedó arriba tras un salto se muestra sin movimiento.
			if (caja.top < 0) return;
			const turno = turnos.get(el.parentElement) ?? 0;
			turnos.set(el.parentElement, turno + 1);
			el.animate(
				{ opacity: [0, 1], translate: ['0 16px', '0 0'] },
				{ duration: 500, delay: Math.min(turno, 5) * 60, easing: 'cubic-bezier(.23, 1, .32, 1)', fill: 'backwards' },
			);
		});
	}, { rootMargin: '99999px 9999px -5%' });

	const dentroDeOtro = (el) => {
		for (let caja = el.parentElement; caja; caja = caja.parentElement) if (bloques.has(caja)) return true;
		return false;
	};
	bloques.forEach((el) => dentroDeOtro(el) || ojo.observe(el));
})();
