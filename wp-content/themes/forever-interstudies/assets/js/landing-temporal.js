/* Landing temporal: carrusel de razones y tabs de programas. Vanilla, sin librerías. */

(function () {
	var lista = document.querySelector( '.razones__lista' );
	if ( lista ) {
		var prev = document.querySelector( '.razones__flecha--prev' );
		var next = document.querySelector( '.razones__flecha--next' );
		var desplazar = function ( signo ) {
			var tarjeta = lista.querySelector( '.razon' );
			var paso = tarjeta ? tarjeta.getBoundingClientRect().width + 20 : lista.clientWidth;
			lista.scrollBy( { left: signo * paso, behavior: 'smooth' } );
		};
		if ( prev ) prev.addEventListener( 'click', function () { desplazar( -1 ); } );
		if ( next ) next.addEventListener( 'click', function () { desplazar( 1 ); } );

		var actualizarFlechas = function () {
			var maximo = lista.scrollWidth - lista.clientWidth - 1;
			if ( prev ) prev.disabled = lista.scrollLeft <= 0;
			if ( next ) next.disabled = lista.scrollLeft >= maximo;
		};
		lista.addEventListener( 'scroll', actualizarFlechas );
		window.addEventListener( 'resize', actualizarFlechas );
		actualizarFlechas();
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
