/**
 * Hero interior · variante buscador.
 *
 * El input emite `mwm:activity-search` en document ({ detail: { q, source: 'hero' } }) a cada tecla,
 * y el explorador de actividades (mwm/activities-explorer) filtra en vivo y sincroniza ?q= en la URL.
 * Las sugerencias rellenan el input. Si en la página no hay explorador, el formulario se envía
 * a la página de actividades con ?q= (comportamiento nativo del <form>).
 * Escucha también `mwm:activity-search` con source 'explorer' (p. ej. al quitar el chip de búsqueda)
 * para mantener el input sincronizado.
 */
( function () {
	var forms = document.querySelectorAll( '[data-mwm-hero-search]' );
	if ( ! forms.length ) {
		return;
	}

	function explorer() {
		return document.querySelector( '[data-mwm-activities-explorer]' );
	}

	function emit( q ) {
		document.dispatchEvent( new CustomEvent( 'mwm:activity-search', { detail: { q: q, source: 'hero' } } ) );
	}

	forms.forEach( function ( form ) {
		var input = form.querySelector( 'input[type="search"]' );
		if ( ! input ) {
			return;
		}

		// Debounce: el explorador repinta toda la lista en cada búsqueda.
		var timer = null;
		input.addEventListener( 'input', function () {
			if ( ! explorer() ) {
				return;
			}
			clearTimeout( timer );
			timer = setTimeout( function () {
				emit( input.value );
			}, 180 );
		} );

		form.addEventListener( 'submit', function ( e ) {
			var ex = explorer();
			if ( ! ex ) {
				return; // Navega a /actividades/?q=…
			}
			e.preventDefault();
			emit( input.value );
			ex.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		} );

		form.querySelectorAll( '[data-mwm-suggestion]' ).forEach( function ( link ) {
			link.addEventListener( 'click', function ( e ) {
				if ( ! explorer() ) {
					return; // Enlace normal a /actividades/?q=…
				}
				e.preventDefault();
				input.value = link.getAttribute( 'data-mwm-suggestion' );
				emit( input.value );
				input.focus();
			} );
		} );
	} );

	document.addEventListener( 'mwm:activity-search', function ( e ) {
		if ( ! e.detail || 'explorer' !== e.detail.source ) {
			return;
		}
		forms.forEach( function ( form ) {
			var input = form.querySelector( 'input[type="search"]' );
			if ( input && input.value !== e.detail.q ) {
				input.value = e.detail.q || '';
			}
		} );
	} );
} )();
