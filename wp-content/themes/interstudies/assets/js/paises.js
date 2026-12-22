(() => {
	const quieto = matchMedia('(prefers-reduced-motion: reduce)');
	const raton = matchMedia('(hover: hover)');
	const crear = (etiqueta, clase, padre) => {
		const el = document.createElement(etiqueta);
		el.className = clase;
		padre.append(el);
		return el;
	};

	document.querySelectorAll('[data-paises]').forEach((pista) => {
		const tarjetas = [...pista.children];
		const n = tarjetas.length;
		const nombres = tarjetas.map((t) => t.querySelector('h3').textContent);
		const lugares = [];
		let actual = 0;
		let turno = 0;
		let toque = null;
		let arrastro = false;
		let visible = false;
		let elegido = false;

		// Distancia al centro por el lado más corto: así el carrusel no tiene fin.
		const corta = (d) => { const r = ((d % n) + n) % n; return r > n / 2 ? r - n : r; };
		const poner = (i, d) => tarjetas[i].style.setProperty('--ist-d', d);

		const mostrar = (i, mano = true) => {
			const paso = corta(i - actual);
			const enfocada = tarjetas[actual].contains(document.activeElement);
			actual = ((i % n) + n) % n;
			elegido ||= mano;
			tarjetas.forEach((t, j) => {
				const d = corta(j - actual);
				// La que da la vuelta cambia de lado sin cruzar la pantalla.
				t.classList.toggle('es-salto', lugares[j] !== undefined && Math.abs(lugares[j] - paso - d) > 1);
				t.classList.toggle('es-activa', j === actual);
				lugares[j] = d;
				poner(j, d);
				puntos[j].setAttribute('aria-current', j === actual);
			});
			if (enfocada) tarjetas[actual].querySelector('a').focus({ preventScroll: true });
			if (mano) aviso.textContent = `${nombres[actual]}, ${actual + 1} de ${n}`;
			esperar();
		};
		// Avanza solo hasta que la persona elige un país.
		const esperar = () => {
			clearTimeout(turno);
			if (elegido || n < 3) return;
			turno = setTimeout(() => {
				const ocupado = toque || !visible || document.hidden || quieto.matches
					|| (raton.matches && pista.matches(':hover')) || caja.querySelector(':focus-visible');
				if (ocupado) esperar();
				else mostrar(actual + 1, false);
			}, Number(pista.dataset.paises) * 1000);
		};

		const caja = document.createElement('div');
		caja.setAttribute('role', 'group');
		caja.setAttribute('aria-label', 'Destinos');
		pista.before(caja);
		caja.append(pista);
		const nav = crear('div', 'paises__nav', caja);
		const flecha = (nombre, trazo, paso) => {
			const boton = crear('button', 'paises__flecha', nav);
			boton.type = 'button';
			boton.setAttribute('aria-label', nombre);
			boton.innerHTML = `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${trazo}"/></svg>`;
			boton.addEventListener('click', () => mostrar(actual + paso));
		};
		flecha('Destino anterior', 'M15 5l-7 7 7 7', -1);
		const lista = crear('div', 'carrusel__nav', nav);
		flecha('Destino siguiente', 'M9 5l7 7-7 7', 1);
		const puntos = nombres.map((nombre, i) => {
			const punto = crear('button', '', lista);
			punto.type = 'button';
			punto.setAttribute('aria-label', `Ver ${nombre}`);
			punto.addEventListener('click', () => mostrar(i));
			return punto;
		});
		const aviso = crear('p', 'solo-lector', caja);
		aviso.setAttribute('aria-live', 'polite');
		nav.hidden = n < 2;
		pista.classList.add('es-carrusel');
		mostrar(0, false);

		caja.addEventListener('keydown', (e) => {
			const paso = { ArrowLeft: -1, ArrowRight: 1 }[e.key];
			if (!paso || n < 2) return;
			e.preventDefault();
			mostrar(actual + paso);
		});
		pista.addEventListener('click', (e) => {
			if (arrastro) {
				e.preventDefault();
				return;
			}
			const i = tarjetas.indexOf(e.target.closest('.pais'));
			if (i >= 0 && i !== actual) mostrar(i);
		}, true);

		pista.addEventListener('pointerdown', (e) => {
			arrastro = false;
			if (toque || e.button || n < 2) return;
			toque = { id: e.pointerId, x: e.clientX, hora: e.timeStamp, d: 0 };
		});
		addEventListener('pointermove', (e) => {
			if (e.pointerId !== toque?.id) return;
			const x = e.clientX - toque.x;
			if (!arrastro) {
				if (Math.abs(x) < 8) return;
				arrastro = true;
				pista.setPointerCapture(e.pointerId);
				pista.classList.add('es-arrastrando');
			}
			toque.d = Math.max(-1, Math.min(1, x / (tarjetas[actual].offsetWidth * .9)));
			tarjetas.forEach((t, j) => poner(j, lugares[j] + toque.d));
		});
		const soltar = (e) => {
			if (e.pointerId !== toque?.id) return;
			const { d, hora, x } = toque;
			const rapido = Math.abs(e.clientX - x) / (e.timeStamp - hora) > .35;
			toque = null;
			if (!arrastro) return;
			setTimeout(() => { arrastro = false; }); // Después del clic que llega al soltar.
			pista.classList.remove('es-arrastrando');
			mostrar(actual - (e.type === 'pointerup' && (rapido || Math.abs(d) > .3) ? Math.sign(d) : 0));
		};
		addEventListener('pointerup', soltar);
		addEventListener('pointercancel', soltar);
		new IntersectionObserver(([vista]) => { visible = vista.isIntersecting; }, { threshold: .5 }).observe(pista);
	});
})();
