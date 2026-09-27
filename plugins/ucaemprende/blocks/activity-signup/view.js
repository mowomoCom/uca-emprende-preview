/**
 * Ficha de actividad · botón «Compartir»: Web Share nativo si existe; si no, copia el enlace.
 */
( function () {
	function copy( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve ) {
			var ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.setAttribute( 'readonly', '' );
			ta.style.position = 'absolute';
			ta.style.left = '-9999px';
			document.body.appendChild( ta );
			ta.select();
			try { document.execCommand( 'copy' ); } catch ( e ) {}
			document.body.removeChild( ta );
			resolve();
		} );
	}

	function init() {
		document.querySelectorAll( '[data-mwm-activity-signup-share]' ).forEach( function ( btn ) {
			var label = btn.querySelector( 'span' );
			var original = label ? label.textContent : '';
			btn.addEventListener( 'click', function () {
				var url = btn.getAttribute( 'data-url' ) || window.location.href;
				var title = btn.getAttribute( 'data-title' ) || document.title;
				if ( navigator.share ) {
					navigator.share( { title: title, url: url } ).catch( function () {} );
					return;
				}
				copy( url ).then( function () {
					if ( ! label ) {
						return;
					}
					label.textContent = btn.getAttribute( 'data-copied' ) || original;
					btn.setAttribute( 'aria-live', 'polite' );
					setTimeout( function () { label.textContent = original; }, 2400 );
				} );
			} );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
