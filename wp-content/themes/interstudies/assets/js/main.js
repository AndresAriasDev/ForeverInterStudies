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
