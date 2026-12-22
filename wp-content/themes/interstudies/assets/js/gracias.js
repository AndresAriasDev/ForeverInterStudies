// Avisa a Tag Manager y al Pixel una sola vez por envío: ist-forms deja la marca al enviar el formulario.
// Abrir la página a mano o recargarla no cuenta. No lleva datos personales.
(() => {
	let marca = null;
	try {
		marca = JSON.parse(sessionStorage.getItem('ist_solicitud'));
		sessionStorage.removeItem('ist_solicitud');
	} catch {
		return;
	}
	if (!marca) return;

	const { programa = '', destino = '', pagina = '' } = marca;
	window.dataLayer = window.dataLayer || [];
	window.dataLayer.push({ event: 'solicitud_asesoria', programa, destino, pagina });
	window.fbq?.('track', 'Lead', { content_name: programa || destino || 'Asesoría general' });
})();
