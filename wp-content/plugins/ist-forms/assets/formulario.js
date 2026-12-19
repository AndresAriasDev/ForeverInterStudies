(() => {
	const mensajes = {
		nombre: 'Escribe tu nombre.',
		apellidos: 'Escribe tus apellidos.',
		whatsapp: 'Escribe un número válido.',
		correo: 'Escribe un correo válido.',
		programa: 'Elige un programa.',
		acepta: 'Marca la casilla para que podamos contactarte.',
	};

	document.querySelectorAll('.ist-form form').forEach((form) => {
		const aviso = form.querySelector('.ist-form__aviso');
		const boton = form.querySelector('[type="submit"]');
		const exito = form.parentElement.querySelector('.ist-form__exito');
		const campos = [...form.querySelectorAll('[data-campo]')];
		const control = (campo) => campo.querySelector('input, select');

		const marcar = (campo, texto) => {
			campo.classList.toggle('tiene-error', Boolean(texto));
			campo.querySelector('.ist-form__error').textContent = texto;
			control(campo).setAttribute('aria-invalid', String(Boolean(texto)));
		};
		const revisar = (campo) => {
			const c = control(campo);
			const digitos = c.value.replace(/\D/g, '').length;
			const bien = c.checkValidity()
				&& !(c.required && !c.value.trim())
				&& !(c.type === 'tel' && (digitos < 7 || digitos > 15));
			marcar(campo, bien ? '' : mensajes[campo.dataset.campo] || 'Revisa este campo.');
			return bien;
		};
		const enfocarError = () => campos.map(control).find((c) => c.getAttribute('aria-invalid') === 'true')?.focus();

		const enviar = async (reintento = false) => {
			const datos = new FormData(form);
			datos.append('ist_json', '1');
			const respuesta = await fetch(form.getAttribute('action'), { method: 'POST', body: datos, credentials: 'same-origin' });
			const r = await respuesta.json();
			if (r.nonce && !reintento) {
				form.elements.ist_nonce.value = r.nonce;
				return enviar(true);
			}
			return r;
		};

		form.noValidate = true;
		form.addEventListener('input', (e) => {
			const campo = e.target.closest('.tiene-error');
			if (campo) revisar(campo);
		});
		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (boton.getAttribute('aria-disabled') === 'true') return;
			aviso.hidden = true;
			if (campos.map(revisar).includes(false)) {
				enfocarError();
				return;
			}

			const texto = boton.textContent;
			boton.setAttribute('aria-disabled', 'true');
			boton.textContent = 'Enviando…';
			try {
				const r = await enviar();
				if (r.ok && r.url) {
					location.href = r.url;
					return;
				}
				if (r.ok) {
					form.hidden = true;
					exito.hidden = false;
					exito.focus();
					return;
				}
				if (r.errores) {
					campos.forEach((campo) => marcar(campo, r.errores[campo.dataset.campo] || ''));
					enfocarError();
				} else {
					aviso.hidden = false;
				}
			} catch {
				aviso.hidden = false;
			}
			boton.removeAttribute('aria-disabled');
			boton.textContent = texto;
		});
	});
})();
