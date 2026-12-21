(() => {
	const quieto = matchMedia('(prefers-reduced-motion: reduce)');

	document.querySelectorAll('[data-banner]').forEach((fondo) => {
		const fotos = [fondo.querySelector('img'), ...fondo.querySelector('template').content.querySelectorAll('img')];
		const espera = Number(fondo.dataset.banner) * 1000;
		let actual = 0;
		let visible = true;

		const esperar = () => setTimeout(cambiar, espera);
		const cambiar = async () => {
			if (!visible || document.hidden || quieto.matches) return esperar();
			const antes = fotos[actual];
			actual = (actual + 1) % fotos.length;
			const foto = fotos[actual];
			foto.decoding = 'sync';
			foto.style.opacity = 0;
			fondo.append(foto);
			try {
				// La foto se descarga aquí, no al abrir la página, y solo entra cuando ya se puede ver.
				await foto.decode();
				await foto.animate({ opacity: [0, 1] }, { duration: 1400, easing: 'ease-in-out' }).finished;
				foto.style.opacity = '';
				antes.remove();
			} catch {
				foto.remove();
				fotos.splice(actual, 1);
				actual = fotos.indexOf(antes);
			}
			if (fotos.length > 1) esperar();
		};

		new IntersectionObserver(([vista]) => { visible = vista.isIntersecting; }).observe(fondo);
		if (document.readyState === 'complete') esperar();
		else addEventListener('load', esperar, { once: true });
	});
})();
