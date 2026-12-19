(() => {
	const poner = (caja, id, url) => {
		caja.querySelector('input[type="hidden"]').value = id;
		caja.classList.toggle('tiene-foto', Boolean(id));
		const vista = caja.querySelector('.ist-foto__vista');
		if (!url) return vista.replaceChildren();
		const img = document.createElement('img');
		img.src = url;
		img.alt = '';
		vista.replaceChildren(img);
	};

	let nuevos = 0;

	document.addEventListener('click', (e) => {
		const b = e.target.closest('[data-ist-agregar], [data-ist-mover], [data-ist-quitar], [data-ist-elegir], [data-ist-quitar-foto]');
		if (!b) return;

		if (b.matches('[data-ist-quitar]')) {
			b.closest('.ist-faq__fila').remove();
		} else if (b.matches('[data-ist-agregar]')) {
			const faq = b.closest('.ist-faq');
			const filas = faq.querySelector(':scope > .ist-faq__filas');
			const html = faq.querySelector(':scope > template').innerHTML.replaceAll(b.dataset.istAgregar || '__i__', `n${Date.now()}${nuevos++}`);
			filas.insertAdjacentHTML('beforeend', html);
			filas.lastElementChild.querySelector('input[type="text"]').focus();
		} else if (b.matches('[data-ist-mover]')) {
			const fila = b.closest('.ist-faq__fila');
			if (b.dataset.istMover === '1') fila.nextElementSibling?.after(fila);
			else fila.previousElementSibling?.before(fila);
			b.focus();
		} else if (b.matches('[data-ist-quitar-foto]')) {
			poner(b.closest('.ist-foto'), '', '');
		} else {
			const caja = b.closest('.ist-foto');
			const frame = wp.media({ title: 'Elegir foto', button: { text: 'Usar esta foto' }, multiple: false, library: { type: 'image' } });
			frame.on('open', () => {
				const id = caja.querySelector('input[type="hidden"]').value;
				if (id) frame.state().get('selection').add(wp.media.attachment(id));
			});
			frame.on('select', () => {
				const foto = frame.state().get('selection').first().toJSON();
				poner(caja, foto.id, foto.sizes?.thumbnail?.url || foto.url);
			});
			frame.open();
		}
	});

	const ficha = document.querySelector('[data-ist-ficha]');
	if (!ficha) return;

	const tabs = [...ficha.querySelectorAll('[role="tab"]')];
	const recuerdo = `ist-pestana-${ficha.dataset.istFicha}`;
	const abrir = (tab) => {
		tabs.forEach((t) => {
			const activa = t === tab;
			t.setAttribute('aria-selected', String(activa));
			t.tabIndex = activa ? 0 : -1;
			document.getElementById(t.getAttribute('aria-controls')).hidden = !activa;
		});
		sessionStorage.setItem(recuerdo, tab.id);
	};
	tabs.forEach((tab, i) => {
		tab.addEventListener('click', () => abrir(tab));
		tab.addEventListener('keydown', (e) => {
			const paso = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
			if (!paso) return;
			e.preventDefault();
			const otra = tabs[(i + paso + tabs.length) % tabs.length];
			abrir(otra);
			otra.focus();
		});
	});
	const guardada = tabs.find((t) => t.id === sessionStorage.getItem(recuerdo));
	if (guardada) abrir(guardada);

	const padre = document.getElementById('parent_id');
	const soloPrincipal = ficha.querySelectorAll('[data-ist-solo-principal]');
	padre?.addEventListener('change', () => {
		soloPrincipal.forEach((c) => { c.hidden = Boolean(padre.value); });
	});
})();
