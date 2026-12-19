document.querySelectorAll('[data-pildoras]').forEach((caja) => {
	const texto = caja.querySelector('[data-pildoras-texto]');
	const boton = caja.querySelector('.btn');
	const ayuda = texto.textContent;
	const enlace = boton.href;
	const lista = new Intl.ListFormat('es', { type: 'conjunction' });

	caja.addEventListener('change', () => {
		const elegidas = lista.format([...caja.querySelectorAll(':checked')].map((c) => c.value));
		texto.textContent = elegidas ? `Te interesa: ${elegidas}` : ayuda;
		boton.href = elegidas ? `${enlace.split('?')[0]}?text=${encodeURIComponent(`${caja.dataset.pildoras}${elegidas}.`)}` : enlace;
	});
});
