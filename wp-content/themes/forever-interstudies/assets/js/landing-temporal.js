/* Landing temporal: carrusel de razones y tabs de programas. Vanilla, sin librerías. */

(function () {
	var sinMovimiento = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	var lista = document.querySelector( '.razones__lista' );
	if ( lista ) {
		var datos = [];
		try {
			datos = JSON.parse( lista.dataset.razones || '[]' );
		} catch ( error ) {
			datos = [];
		}
		var total = datos.length;
		var tarjetas = lista.querySelectorAll( '.razon' );
		var puntos = document.querySelectorAll( '.razones__punto' );
		var inicio = 0;

		var pintarAhora = function () {
			tarjetas.forEach( function ( tarjeta, i ) {
				var k = ( inicio + i ) % total;
				var dato = datos[ k ];
				if ( ! dato ) return;
				tarjeta.querySelector( '.razon__num' ).textContent = String( k + 1 ).padStart( 2, '0' ) + ' / ' + String( total ).padStart( 2, '0' );
				tarjeta.querySelector( '.razon__icono path' ).setAttribute( 'd', dato.icono );
				tarjeta.querySelector( '.razon__cuerpo h3' ).textContent = dato.titulo;
				tarjeta.querySelector( '.razon__cuerpo p' ).textContent = dato.texto;
			} );

			var activa = ( inicio + 1 ) % total;
			puntos.forEach( function ( punto, i ) {
				punto.classList.toggle( 'is-activo', i === activa );
			} );
		};

		var pintar = function ( direccion ) {
			if ( sinMovimiento || ! direccion ) {
				pintarAhora();
				return;
			}
			var distancia = 72;
			var signo = direccion === 'siguiente' ? -1 : 1;

			lista.style.transform = 'translateX(' + ( signo * distancia ) + 'px)';

			window.setTimeout( function () {
				pintarAhora();
				lista.style.transition = 'none';
				lista.style.transform = 'translateX(' + ( -signo * distancia ) + 'px)';
				void lista.offsetWidth;
				lista.style.transition = '';
				lista.style.transform = 'translateX(0)';
			}, 320 );
		};

		var prev = document.querySelector( '.razones__flecha--prev' );
		var next = document.querySelector( '.razones__flecha--next' );
		if ( prev ) prev.addEventListener( 'click', function () { inicio = ( inicio - 1 + total ) % total; pintar( 'anterior' ); } );
		if ( next ) next.addEventListener( 'click', function () { inicio = ( inicio + 1 ) % total; pintar( 'siguiente' ); } );

		puntos.forEach( function ( punto, i ) {
			punto.addEventListener( 'click', function () {
				var destino = ( i - 1 + total ) % total;
				var direccion = destino === ( inicio + 1 ) % total ? null : ( destino > inicio ? 'siguiente' : 'anterior' );
				inicio = destino;
				pintar( direccion );
			} );
		} );

		pintarAhora();
	}

	var galeria = document.querySelector( '.galeria__fotos' );
	var modal = document.querySelector( '.galeria-modal' );
	if ( galeria && modal && typeof modal.showModal === 'function' ) {
		var fotos = [];
		try {
			fotos = JSON.parse( galeria.dataset.fotos || '[]' );
		} catch ( error ) {
			fotos = [];
		}
		var modalImg = modal.querySelector( '.galeria-modal__img' );
		var modalContador = modal.querySelector( '.galeria-modal__contador' );
		var indiceActual = 0;

		var mostrar = function ( indice ) {
			if ( ! fotos.length ) return;
			indiceActual = ( indice + fotos.length ) % fotos.length;

			var actualizar = function () {
				modalImg.src = fotos[ indiceActual ];
				modalImg.alt = 'Foto ' + ( indiceActual + 1 ) + ' de ' + fotos.length + ' de la galería';
				modalContador.textContent = ( indiceActual + 1 ) + ' / ' + fotos.length;
			};

			if ( sinMovimiento ) {
				actualizar();
				return;
			}
			modalImg.style.opacity = '0';
			window.setTimeout( function () {
				actualizar();
				modalImg.style.opacity = '1';
			}, 140 );
		};

		galeria.querySelectorAll( '.galeria__foto' ).forEach( function ( enlace ) {
			enlace.addEventListener( 'click', function ( evento ) {
				evento.preventDefault();
				mostrar( parseInt( enlace.dataset.indice, 10 ) || 0 );
				modal.showModal();
			} );
		} );

		modal.querySelector( '.galeria-modal__cerrar' ).addEventListener( 'click', function () { modal.close(); } );
		modal.querySelector( '.galeria-modal__flecha--prev' ).addEventListener( 'click', function () { mostrar( indiceActual - 1 ); } );
		modal.querySelector( '.galeria-modal__flecha--next' ).addEventListener( 'click', function () { mostrar( indiceActual + 1 ); } );

		modal.addEventListener( 'click', function ( evento ) {
			if ( evento.target === modal ) modal.close();
		} );
		modal.addEventListener( 'keydown', function ( evento ) {
			if ( evento.key === 'ArrowLeft' ) mostrar( indiceActual - 1 );
			if ( evento.key === 'ArrowRight' ) mostrar( indiceActual + 1 );
		} );
	}

	var asesoriaForm = document.getElementById( 'fis-asesoria-form' );
	var asesoriaModal = document.getElementById( 'fis-asesoria-modal' );
	if ( asesoriaForm ) {
		var limpiarErrores = function () {
			asesoriaForm.querySelectorAll( '.campo.is-invalid' ).forEach( function ( campo ) {
				campo.classList.remove( 'is-invalid' );
			} );
			asesoriaForm.querySelectorAll( '.campo__error' ).forEach( function ( error ) {
				error.textContent = '';
			} );
			var general = document.getElementById( 'fis_general_error' );
			if ( general ) {
				general.textContent = '';
				general.classList.remove( 'is-visible' );
			}
		};

		var mostrarError = function ( nombre, mensaje ) {
			var campo = document.getElementById( nombre );
			var error = document.getElementById( nombre + '_error' );
			if ( ! campo || ! error ) return;
			var contenedor = campo.closest( '.campo' );
			if ( contenedor ) contenedor.classList.add( 'is-invalid' );
			error.textContent = mensaje;
		};

		var mostrarErrorGeneral = function ( mensaje ) {
			var general = document.getElementById( 'fis_general_error' );
			if ( ! general ) return;
			general.textContent = mensaje;
			general.classList.add( 'is-visible' );
		};

		var validarAsesoria = function ( datos ) {
			var errores = {};
			if ( ! ( datos.get( 'fis_nombres' ) || '' ).trim() ) errores.fis_nombres = 'Escribe tu nombre.';
			if ( ! ( datos.get( 'fis_apellidos' ) || '' ).trim() ) errores.fis_apellidos = 'Escribe tus apellidos.';
			if ( ! ( datos.get( 'fis_celular' ) || '' ).trim() ) errores.fis_celular = 'Escribe tu celular o WhatsApp.';
			var correo = ( datos.get( 'fis_correo' ) || '' ).trim();
			if ( ! correo ) {
				errores.fis_correo = 'Escribe tu correo electrónico.';
			} else if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( correo ) ) {
				errores.fis_correo = 'Escribe un correo válido.';
			}
			if ( ! ( datos.get( 'fis_programa' ) || '' ).trim() ) errores.fis_programa = 'Elige un programa.';
			if ( ! datos.get( 'fis_acepta' ) ) errores.fis_acepta = 'Debes aceptar para continuar.';
			return errores;
		};

		asesoriaForm.addEventListener( 'submit', function ( evento ) {
			evento.preventDefault();
			limpiarErrores();

			var datos = new FormData( asesoriaForm );
			var errores = validarAsesoria( datos );
			var camposConError = Object.keys( errores );
			if ( camposConError.length ) {
				camposConError.forEach( function ( nombre ) { mostrarError( nombre, errores[ nombre ] ); } );
				document.getElementById( camposConError[ 0 ] ).focus();
				return;
			}

			var boton = asesoriaForm.querySelector( 'button[type="submit"]' );
			boton.disabled = true;

			fetch( asesoriaForm.dataset.ajaxUrl, {
				method: 'POST',
				body: datos,
				credentials: 'same-origin',
			} )
				.then( function ( respuesta ) { return respuesta.json(); } )
				.then( function ( json ) {
					boton.disabled = false;
					if ( json && json.success ) {
						asesoriaForm.reset();
						if ( asesoriaModal && typeof asesoriaModal.showModal === 'function' ) {
							asesoriaModal.showModal();
						}
						return;
					}
					var datosError = ( json && json.data ) || {};
					if ( datosError.errores ) {
						Object.keys( datosError.errores ).forEach( function ( nombre ) {
							mostrarError( nombre, datosError.errores[ nombre ] );
						} );
					} else {
						mostrarErrorGeneral( datosError.mensaje || 'No pudimos enviar el formulario. Inténtalo de nuevo.' );
					}
				} )
				.catch( function () {
					boton.disabled = false;
					mostrarErrorGeneral( 'No pudimos enviar el formulario. Revisa tu conexión e inténtalo de nuevo.' );
				} );
		} );

		if ( asesoriaModal ) {
			var cerrarAsesoriaModal = function () { asesoriaModal.close(); };
			var asesoriaModalCerrar = asesoriaModal.querySelector( '.asesoria-modal__cerrar' );
			var asesoriaModalBoton = asesoriaModal.querySelector( '.asesoria-modal__boton' );
			if ( asesoriaModalCerrar ) asesoriaModalCerrar.addEventListener( 'click', cerrarAsesoriaModal );
			if ( asesoriaModalBoton ) asesoriaModalBoton.addEventListener( 'click', cerrarAsesoriaModal );
			asesoriaModal.addEventListener( 'click', function ( evento ) {
				if ( evento.target === asesoriaModal ) cerrarAsesoriaModal();
			} );
		}
	}

	var tabs = document.querySelectorAll( '.programas__tab' );
	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			tabs.forEach( function ( otro ) {
				otro.classList.remove( 'is-active' );
				otro.setAttribute( 'aria-selected', 'false' );
			} );
			tab.classList.add( 'is-active' );
			tab.setAttribute( 'aria-selected', 'true' );

			document.querySelectorAll( '.programas__panel' ).forEach( function ( panel ) {
				panel.hidden = true;
				panel.classList.remove( 'is-active' );
			} );
			var panel = document.getElementById( 'panel-' + tab.dataset.panel );
			if ( panel ) {
				if ( ! sinMovimiento ) {
					panel.classList.add( 'fis-entrando' );
				}
				panel.hidden = false;
				panel.classList.add( 'is-active' );
				if ( ! sinMovimiento ) {
					requestAnimationFrame( function () {
						requestAnimationFrame( function () { panel.classList.remove( 'fis-entrando' ); } );
					} );
				}

				if ( window.innerWidth <= 760 ) {
					var ficha = panel.querySelector( '.programas__ficha' );
					if ( ficha ) {
						var margen = 20;
						var destino = ficha.getBoundingClientRect().top + window.pageYOffset - margen;
						window.scrollTo( { top: destino, behavior: 'smooth' } );
					}
				}
			}
		} );
	} );

	if ( ! sinMovimiento && 'IntersectionObserver' in window ) {
		var simples = document.querySelectorAll(
			'.razones__intro, .razones__carrusel, .programas h2, .programas__tabs, ' +
			'.proceso__intro, .galeria__fotos, .galeria__lema, .faq__intro, .faq__cta, ' +
			'.asesoria__texto, .asesoria__form'
		);
		var grupos = document.querySelectorAll( '.proceso__pasos, .faq__lista' );

		simples.forEach( function ( el ) { el.classList.add( 'fis-reveal' ); } );
		grupos.forEach( function ( el ) { el.classList.add( 'fis-reveal-grupo' ); } );

		var revelar = function ( entradas, observador ) {
			entradas.forEach( function ( entrada ) {
				if ( ! entrada.isIntersecting ) return;
				entrada.target.classList.add( 'is-visible' );
				observador.unobserve( entrada.target );
			} );
		};
		var observador = new IntersectionObserver( revelar, { threshold: .15, rootMargin: '0px 0px -60px 0px' } );
		simples.forEach( function ( el ) { observador.observe( el ); } );
		grupos.forEach( function ( el ) { observador.observe( el ); } );
	}
})();
