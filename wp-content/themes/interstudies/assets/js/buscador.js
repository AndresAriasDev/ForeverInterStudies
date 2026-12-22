(() => {
	document.querySelectorAll('[data-buscador]').forEach((form) => {
		const { ist_programa: programa, ist_destino: destino } = form.elements;
		const todas = new Map([programa, destino].map((lista) => [lista, [...lista.options].slice(1)]));
		const van = (p, d) => p.dataset.destinos.split(' ').includes(d.value);
		let primera = null;

		// La primera lista usada se queda completa; la otra muestra solo lo que existe con lo elegido.
		const ajustar = () => {
			if (!primera?.value) primera = [programa, destino].find((lista) => lista.value);
			todas.forEach((opciones, lista) => {
				const elegida = lista.value;
				const guia = primera && lista !== primera ? primera.selectedOptions[0] : null;
				const quedan = opciones.filter((o) => !guia || (lista === destino ? van(guia, o) : van(o, guia)));
				lista.replaceChildren(lista.options[0], ...quedan);
				lista.value = quedan.some((o) => o.value === elegida) ? elegida : '';
			});
		};
		form.addEventListener('change', ajustar);
		addEventListener('pageshow', ajustar);
	});
})();
