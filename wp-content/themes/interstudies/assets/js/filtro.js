(() => {
	const grupo = document.querySelector('.filtro');
	if (!grupo) return;
	const tarjetas = [...document.querySelectorAll('.tarjeta--enlace')];
	grupo.addEventListener('click', (e) => {
		const boton = e.target.closest('button');
		if (!boton) return;
		grupo.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', String(b === boton)));
		const f = boton.dataset.filtro;
		tarjetas.forEach((t) => {
			t.hidden = f !== '' && !t.dataset.filtros.split(' ').includes(f);
		});
	});
})();
