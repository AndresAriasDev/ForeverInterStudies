(() => {
	const lista = document.querySelector('[data-campos]');
	const plantilla = document.querySelector('[data-plantilla]');
	if (!lista) return;
	let n = lista.children.length;

	document.querySelector('[data-agregar]').addEventListener('click', () => {
		lista.insertAdjacentHTML('beforeend', plantilla.innerHTML.replaceAll('__i__', String(n++)));
		lista.lastElementChild.querySelector('[data-etiqueta]').focus();
	});
	lista.addEventListener('change', (e) => {
		if (e.target.matches('[data-tipo-campo]')) e.target.closest('li').dataset.tipo = e.target.value;
	});
	lista.addEventListener('click', (e) => {
		const boton = e.target.closest('button');
		if (!boton) return;
		const fila = boton.closest('li');
		if (boton.matches('[data-quitar]')) {
			const nombre = fila.querySelector('[data-etiqueta]').value;
			if (!nombre || confirm(`¿Quitar el campo "${nombre}"?`)) fila.remove();
		} else if (boton.dataset.mover === '-1') {
			fila.previousElementSibling?.before(fila);
			boton.focus();
		} else if (boton.dataset.mover === '1') {
			fila.nextElementSibling?.after(fila);
			boton.focus();
		}
	});
})();
