/**
 * Ficha · compartir nativo: muestra el botón solo si el navegador admite Web Share.
 */
( function () {
	function init() {
		if ( ! navigator.share ) {
			return;
		}
		document.querySelectorAll( '[data-mwm-post-tags-share]' ).forEach( function ( btn ) {
			btn.hidden = false;
			btn.addEventListener( 'click', function () {
				navigator.share( {
					title: btn.getAttribute( 'data-title' ) || document.title,
					url: btn.getAttribute( 'data-url' ) || window.location.href,
				} ).catch( function () {} );
			} );
		} );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
