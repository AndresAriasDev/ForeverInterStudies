/* Landing temporal: carrusel de razones y tabs de programas. Vanilla, sin librerías. */

(function () {
	var sinMovimiento = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	var pista = document.querySelector( '.razones__lista' );
	var viewport = document.querySelector( '.razones__viewport' );
	if ( pista && viewport ) {
		var tarjetasReales = Array.prototype.slice.call( pista.children );
		var total = tarjetasReales.length;

		if ( total > 1 ) {
			/* Carrusel de pista real: todas las tarjetas existen siempre en el DOM y se desliza
			   el conjunto completo con transform, igual que un carrusel de verdad (no se reescribe texto). */
			var MAX_VISIBLES = 3;

			var clonar = function ( tarjeta ) {
				var clon = tarjeta.cloneNode( true );
				clon.setAttribute( 'aria-hidden', 'true' );
				clon.querySelectorAll( 'a, button' ).forEach( function ( el ) { el.setAttribute( 'tabindex', '-1' ); } );
				return clon;
			};

			tarjetasReales.slice( -MAX_VISIBLES ).reverse().forEach( function ( tarjeta ) {
				pista.insertBefore( clonar( tarjeta ), pista.firstChild );
			} );
			tarjetasReales.slice( 0, MAX_VISIBLES ).forEach( function ( tarjeta ) {
				pista.appendChild( clonar( tarjeta ) );
			} );

			var puntos = document.querySelectorAll( '.razones__punto' );
			var indice = MAX_VISIBLES;
			var arrastreX = 0;
			var animando = false;

			var medirPaso = function () {
				var estilos = window.getComputedStyle( pista );
				var ancho = pista.children[ 0 ].getBoundingClientRect().width;
				var gap = parseFloat( estilos.columnGap || estilos.gap || '0' ) || 0;
				return ancho + gap;
			};

			var aplicarTransform = function ( animar ) {
				var x = arrastreX - ( indice * medirPaso() );
				pista.classList.toggle( 'is-arrastrando', ! animar );
				pista.style.transform = 'translateX(' + x + 'px)';
			};

			var actualizarPuntos = function () {
				var activa = ( ( indice - MAX_VISIBLES ) % total + total ) % total;
				puntos.forEach( function ( punto, i ) {
					punto.classList.toggle( 'is-activo', i === activa );
				} );
			};

			var corregirBorde = function () {
				if ( indice >= total + MAX_VISIBLES ) {
					indice -= total;
					aplicarTransform( false );
				} else if ( indice < MAX_VISIBLES ) {
					indice += total;
					aplicarTransform( false );
				}
				animando = false;
			};

			pista.addEventListener( 'transitionend', function ( evento ) {
				if ( evento.target === pista && evento.propertyName === 'transform' ) corregirBorde();
			} );

			var moverA = function ( nuevoIndice ) {
				if ( animando ) return;
				var cambiaIndice = nuevoIndice !== indice;
				var haboArrastre = arrastreX !== 0;
				if ( ! cambiaIndice && ! haboArrastre ) return; /* toque sin desplazamiento: nada que animar */
				animando = true;
				indice = nuevoIndice;
				arrastreX = 0;
				aplicarTransform( ! sinMovimiento );
				actualizarPuntos();
				if ( sinMovimiento ) corregirBorde();
			};

			var avanzar = function () { moverA( indice + 1 ); };
			var retroceder = function () { moverA( indice - 1 ); };
			var irARazon = function ( destinoReal ) { moverA( MAX_VISIBLES + destinoReal ); };

			var prev = document.querySelector( '.razones__flecha--prev' );
			var next = document.querySelector( '.razones__flecha--next' );
			if ( prev ) prev.addEventListener( 'click', function () { retroceder(); reiniciarAutoplay(); } );
			if ( next ) next.addEventListener( 'click', function () { avanzar(); reiniciarAutoplay(); } );

			puntos.forEach( function ( punto, i ) {
				punto.addEventListener( 'click', function () {
					irARazon( i );
					reiniciarAutoplay();
				} );
			} );

			/* Reproducción automática: avanza sola salvo que el usuario interactúe o prefiera menos movimiento. */
			var carrusel = document.querySelector( '.razones__carrusel' );
			var INTERVALO_AUTOPLAY = 6000;
			var temporizadorAutoplay = null;

			var detenerAutoplay = function () {
				if ( temporizadorAutoplay ) {
					window.clearInterval( temporizadorAutoplay );
					temporizadorAutoplay = null;
				}
			};
			var iniciarAutoplay = function () {
				if ( sinMovimiento || document.hidden ) return;
				detenerAutoplay();
				temporizadorAutoplay = window.setInterval( avanzar, INTERVALO_AUTOPLAY );
			};
			var reiniciarAutoplay = function () {
				detenerAutoplay();
				iniciarAutoplay();
			};

			if ( carrusel ) {
				carrusel.addEventListener( 'mouseenter', detenerAutoplay );
				carrusel.addEventListener( 'mouseleave', iniciarAutoplay );
				carrusel.addEventListener( 'focusin', detenerAutoplay );
				carrusel.addEventListener( 'focusout', iniciarAutoplay );
				document.addEventListener( 'visibilitychange', function () {
					if ( document.hidden ) {
						detenerAutoplay();
					} else {
						iniciarAutoplay();
					}
				} );

				/* Arrastrar en móvil: la pista sigue el dedo en tiempo real, igual que un carrusel real. */
				var arrastre = { activo: false, inicioX: 0, inicioY: 0, deltaX: 0, vertical: false };

				carrusel.addEventListener( 'touchstart', function ( evento ) {
					if ( animando || evento.touches.length !== 1 ) return;
					arrastre.activo = true;
					arrastre.vertical = false;
					arrastre.inicioX = evento.touches[ 0 ].clientX;
					arrastre.inicioY = evento.touches[ 0 ].clientY;
					arrastre.deltaX = 0;
					detenerAutoplay();
				}, { passive: true } );

				carrusel.addEventListener( 'touchmove', function ( evento ) {
					if ( ! arrastre.activo ) return;
					var toque = evento.touches[ 0 ];
					var deltaX = toque.clientX - arrastre.inicioX;
					var deltaY = toque.clientY - arrastre.inicioY;

					if ( ! arrastre.vertical && Math.abs( deltaY ) > Math.abs( deltaX ) && Math.abs( deltaY ) > 10 ) {
						arrastre.vertical = true;
					}
					if ( arrastre.vertical ) return;

					if ( evento.cancelable ) evento.preventDefault();
					arrastre.deltaX = deltaX;
					arrastreX = deltaX;
					aplicarTransform( false );
				}, { passive: false } );

				carrusel.addEventListener( 'touchend', function () {
					if ( ! arrastre.activo ) return;
					arrastre.activo = false;

					if ( arrastre.vertical ) {
						arrastreX = 0;
						aplicarTransform( false );
						return;
					}

					var paso = medirPaso();
					var umbral = paso * 0.2;
					var destino = indice;
					if ( arrastre.deltaX < -umbral ) destino = indice + 1;
					else if ( arrastre.deltaX > umbral ) destino = indice - 1;

					moverA( destino );
					reiniciarAutoplay();
				} );
			}

			var recolocar = null;
			window.addEventListener( 'resize', function () {
				if ( recolocar ) return;
				recolocar = window.requestAnimationFrame( function () {
					aplicarTransform( false );
					recolocar = null;
				} );
			} );

			aplicarTransform( false );
			actualizarPuntos();
			iniciarAutoplay();
		}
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
