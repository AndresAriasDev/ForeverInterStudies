(() => {
	document.querySelectorAll('[data-buscador]').forEach((form) => {
		const { ist_programa: programa, ist_destino: destino } = form.elements;
		const destinos = (opcion) => opcion.dataset.destinos.split(' ');
		// Cada lista deja elegir solo lo que existe con lo ya elegido en la otra.
		const ajustar = () => {
			const elegido = programa.value ? destinos(programa.selectedOptions[0]) : null;
			[...destino.options].slice(1).forEach((o) => { o.disabled = Boolean(elegido) && !elegido.includes(o.value); });
			[...programa.options].slice(1).forEach((o) => { o.disabled = destino.value !== '' && !destinos(o).includes(destino.value); });
		};
		form.addEventListener('change', ajustar);
		addEventListener('pageshow', ajustar);
	});
})();
