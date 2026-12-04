/* Landing temporal: carrusel de razones y tabs de programas. Vanilla, sin librerías. */

(function () {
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
		var inicio = 0;

		var pintar = function () {
			tarjetas.forEach( function ( tarjeta, i ) {
				var k = ( inicio + i ) % total;
				var dato = datos[ k ];
				if ( ! dato ) return;
				tarjeta.querySelector( '.razon__num' ).textContent = String( k + 1 ).padStart( 2, '0' ) + ' / ' + String( total ).padStart( 2, '0' );
				tarjeta.querySelector( '.razon__icono path' ).setAttribute( 'd', dato.icono );
				tarjeta.querySelector( '.razon__cuerpo h3' ).textContent = dato.titulo;
				tarjeta.querySelector( '.razon__cuerpo p' ).textContent = dato.texto;
			} );
		};

		var prev = document.querySelector( '.razones__flecha--prev' );
		var next = document.querySelector( '.razones__flecha--next' );
		if ( prev ) prev.addEventListener( 'click', function () { inicio = ( inicio - 1 + total ) % total; pintar(); } );
		if ( next ) next.addEventListener( 'click', function () { inicio = ( inicio + 1 ) % total; pintar(); } );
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
			modalImg.src = fotos[ indiceActual ];
			modalImg.alt = 'Foto ' + ( indiceActual + 1 ) + ' de ' + fotos.length + ' de la galería';
			modalContador.textContent = ( indiceActual + 1 ) + ' / ' + fotos.length;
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
				panel.hidden = false;
				panel.classList.add( 'is-active' );
			}
		} );
	} );
})();
