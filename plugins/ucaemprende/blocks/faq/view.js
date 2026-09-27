/**
 * Preguntas frecuentes: una abierta a la vez.
 * <details name> ya lo hace en navegadores modernos; esto cubre los que no lo soportan.
 */
( function () {
	if ( 'name' in document.createElement( 'details' ) ) {
		return;
	}
	document.querySelectorAll( '[data-mwm-faq]' ).forEach( function ( section ) {
		var items = section.querySelectorAll( 'details.mwm-faq__item' );
		items.forEach( function ( item ) {
			item.addEventListener( 'toggle', function () {
				if ( ! item.open ) {
					return;
				}
				items.forEach( function ( other ) {
					if ( other !== item && other.open ) {
						other.open = false;
					}
				} );
			} );
		} );
	} );
} )();
