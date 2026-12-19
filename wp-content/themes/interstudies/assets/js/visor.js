(() => {
	const suave = matchMedia('(prefers-reduced-motion: no-preference)');
	let visor;

	const crearVisor = () => {
		const dialogo = document.createElement('dialog');
		const pista = document.createElement('div');
		const cuenta = document.createElement('p');
		let actual = 0;
		let espera = 0;

		const total = () => pista.children.length;
		const pintar = (i) => {
			actual = i;
			cuenta.textContent = `${i + 1} de ${total()}`;
			[i - 1, i, i + 1].forEach((n) => {
				const img = pista.children[n]?.firstElementChild;
				if (img) img.loading = 'eager';
			});
		};
		const ir = (i, animar) => {
			const destino = (i + total()) % total();
			const vecina = Math.abs(destino - actual) === 1;
			pintar(destino);
			pista.scrollTo({ left: destino * pista.clientWidth, behavior: animar && vecina && suave.matches ? 'smooth' : 'instant' });
		};
		const boton = (clase, nombre, accion) => {
			const b = document.createElement('button');
			b.type = 'button';
			b.className = `visor__boton visor__${clase}`;
			b.setAttribute('aria-label', nombre);
			b.addEventListener('click', accion);
			return b;
		};

		dialogo.className = 'visor';
		dialogo.setAttribute('aria-label', 'Galería de fotos');
		pista.className = 'visor__pista';
		pista.tabIndex = -1;
		cuenta.className = 'visor__cuenta';
		cuenta.setAttribute('aria-live', 'polite');
		dialogo.append(
			pista,
			boton('cerrar', 'Cerrar', () => dialogo.close()),
			boton('anterior', 'Foto anterior', () => ir(actual - 1, true)),
			boton('siguiente', 'Foto siguiente', () => ir(actual + 1, true)),
			cuenta
		);
		document.body.append(dialogo);

		pista.addEventListener('scroll', () => {
			clearTimeout(espera);
			espera = setTimeout(() => {
				const i = Math.round(pista.scrollLeft / pista.clientWidth);
				if (dialogo.open && i !== actual) pintar(i);
			}, 100);
		}, { passive: true });
		pista.addEventListener('click', (e) => {
			if (e.target.tagName !== 'IMG') dialogo.close();
		});
		dialogo.addEventListener('keydown', (e) => {
			const paso = { ArrowLeft: -1, ArrowRight: 1 }[e.key];
			if (paso) {
				e.preventDefault();
				ir(actual + paso, false);
			}
		});

		return (fotos, i) => {
			pista.replaceChildren(...fotos.map((foto) => {
				const lamina = document.createElement('div');
				const img = foto.querySelector('img').cloneNode();
				img.sizes = '100vw';
				img.loading = 'lazy';
				lamina.className = 'visor__lamina';
				lamina.append(img);
				return lamina;
			}));
			dialogo.classList.toggle('visor--una', fotos.length < 2);
			dialogo.showModal();
			ir(i, false);
		};
	};

	document.querySelectorAll('[data-galeria]').forEach((galeria) => {
		const fotos = [...galeria.children];
		fotos.forEach((foto, i) => foto.addEventListener('click', (e) => {
			if (e.ctrlKey || e.metaKey || e.shiftKey) return;
			e.preventDefault();
			visor ||= crearVisor();
			visor(fotos, i);
		}));
	});
})();
