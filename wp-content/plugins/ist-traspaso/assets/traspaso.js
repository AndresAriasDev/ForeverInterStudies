( () => {
	const form = document.getElementById( 'ist-tr-importar' );
	if ( ! form ) {
		return;
	}
	const barra = form.querySelector( 'progress' );
	const estado = form.querySelector( '[role="status"]' );
	const boton = form.querySelector( 'button' );
	let trabajando = false;

	const parrafo = ( texto ) => {
		const p = document.createElement( 'p' );
		p.textContent = texto;
		return p;
	};
	const decir = ( ...textos ) => estado.replaceChildren( ...textos.map( parrafo ) );

	const enviar = async ( accion, campos ) => {
		const datos = new FormData();
		datos.append( 'action', accion );
		datos.append( '_ajax_nonce', istTraspaso.nonce );
		Object.entries( campos ).forEach( ( [ clave, valor ] ) => datos.append( clave, valor ) );
		let error;
		// Un corte de red o un servidor ocupado se reintentan; un error explicado, no.
		for ( let intento = 0; intento < 3; intento++ ) {
			if ( intento ) {
				await new Promise( ( seguir ) => setTimeout( seguir, 2000 * intento ) );
			}
			try {
				const respuesta = await fetch( istTraspaso.url, { method: 'POST', body: datos, credentials: 'same-origin' } );
				const json = await respuesta.json();
				if ( json && json.success ) {
					return json.data || {};
				}
				error = new Error( json && typeof json.data === 'string' ? json.data : 'Tu sesión caducó. Recarga la página y vuelve a importar.' );
				break;
			} catch ( e ) {
				error = new Error( 'El servidor no respondió. Vuelve a pulsar Importar: sigue donde se quedó.' );
			}
		}
		throw error;
	};

	const importar = async ( archivo, actualizar ) => {
		const trozo = Number( istTraspaso.trozo );
		for ( let desde = 0; desde < archivo.size; desde += trozo ) {
			decir( `Subiendo el paquete: ${ Math.round( ( desde / archivo.size ) * 100 ) } %` );
			await enviar( 'ist_tr_subir', { desde, actualizar: actualizar ? 1 : '', trozo: archivo.slice( desde, desde + trozo ) } );
			barra.value = ( desde / archivo.size ) * 30;
		}
		const revision = await enviar( 'ist_tr_paso', { paso: 'revisar' } );
		if ( revision.problemas.length ) {
			decir( 'No se importó nada. Antes hay que resolver esto:', ...revision.problemas );
			return;
		}
		const pasos = [
			[ 'medios', revision.medios, 'Fotos' ],
			[ 'terminos', 1, 'Categorías' ],
			[ 'crear', revision.entradas, 'Páginas' ],
			[ 'llenar', revision.entradas, 'Contenido' ],
			[ 'ajustes', 1, 'Ajustes' ],
		];
		const total = pasos.reduce( ( suma, paso ) => suma + paso[ 1 ], 0 );
		let hechos = 0;
		for ( const [ paso, cuantos, nombre ] of pasos ) {
			for ( let indice = 0; indice < cuantos; indice++ ) {
				decir( cuantos > 1 ? `${ nombre }: ${ indice + 1 } de ${ cuantos }` : `${ nombre }…` );
				await enviar( 'ist_tr_paso', { paso, indice } );
				barra.value = 30 + ( ++hechos / total ) * 70;
			}
		}
		const fin = await enviar( 'ist_tr_paso', { paso: 'terminar' } );
		decir( 'Contenido importado. La landing sigue igual.', ...fin.avisos );
		const p = document.createElement( 'p' );
		const enlace = document.createElement( 'a' );
		enlace.href = fin.inicio;
		enlace.textContent = 'Ver el inicio nuevo';
		p.append( enlace );
		estado.append( p );
	};

	form.addEventListener( 'submit', async ( evento ) => {
		evento.preventDefault();
		boton.disabled = trabajando = true;
		barra.hidden = false;
		barra.value = 0;
		try {
			await importar( form.elements.paquete.files[ 0 ], form.elements.actualizar?.checked );
		} catch ( error ) {
			decir( error.message );
		}
		boton.disabled = trabajando = false;
	} );

	window.addEventListener( 'beforeunload', ( evento ) => {
		if ( trabajando ) {
			evento.preventDefault();
		}
	} );
} )();
