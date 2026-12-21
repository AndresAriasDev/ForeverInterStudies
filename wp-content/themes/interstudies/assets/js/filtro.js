(() => {
	const grupo = document.querySelector('.filtro');
	if (!grupo) return;
	const tarjetas = [...document.querySelectorAll('[data-filtros]')];
	const pista = tarjetas[0].parentElement;
	grupo.addEventListener('click', (e) => {
		const boton = e.target.closest('button');
		if (!boton) return;
		const f = boton.dataset.filtro;
		grupo.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', String(b === boton)));
		tarjetas.forEach((t) => { t.hidden = f !== '' && !t.dataset.filtros.split(' ').includes(f); });
		grupo.scrollTo({ left: boton.offsetLeft - (grupo.clientWidth - boton.offsetWidth) / 2, behavior: 'smooth' });
		// El carrusel de móvil vuelve al inicio y actualiza sus puntos.
		pista.scrollTo({ left: 0, behavior: 'instant' });
		pista.dispatchEvent(new Event('scroll'));
	});
})();
