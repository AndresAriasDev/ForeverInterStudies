(() => {
	const limpiar = (texto) => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
	const coincide = (a, b) => a === b || (Math.min(a.length, b.length) > 4 && (a.startsWith(`${b} `) || b.startsWith(`${a} `)));

	document.querySelectorAll('.ist-form').forEach((caja) => {
		caja.querySelector('[data-ejemplo]')?.addEventListener('submit', (e) => {
			e.preventDefault();
			e.target.querySelector('.ist-form__aviso').hidden = false;
		});
		[caja.dataset.programa, caja.dataset.destino].filter(Boolean).map(limpiar).forEach((buscado) => {
			for (const lista of caja.querySelectorAll('select')) {
				const opciones = [...lista.options].filter((o) => o.value);
				const opcion = opciones.find((o) => limpiar(o.text) === buscado) || opciones.find((o) => coincide(limpiar(o.text), buscado));
				if (!opcion) continue;
				lista.value = opcion.value;
				lista.dispatchEvent(new Event('change', { bubbles: true }));
				break;
			}
		});
	});
})();
