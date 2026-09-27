/**
 * Cabecera: menú móvil y buscador desplegable.
 */
( function () {
	document.querySelectorAll( '[data-mwm-header]' ).forEach( function ( header ) {
		var burger = header.querySelector( '[data-mwm-burger]' );
		var mobile = burger ? document.getElementById( burger.getAttribute( 'aria-controls' ) ) : null;
		var searchBtn = header.querySelector( '[data-mwm-search-toggle]' );
		var search = searchBtn ? document.getElementById( searchBtn.getAttribute( 'aria-controls' ) ) : null;

		function setMenu( open ) {
			if ( ! burger || ! mobile ) {
				return;
			}
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			burger.setAttribute( 'aria-label', burger.getAttribute( open ? 'data-label-close' : 'data-label-open' ) );
			mobile.hidden = ! open;
			header.classList.toggle( 'is-menu-open', open );
		}

		function setSearch( open ) {
			if ( ! searchBtn || ! search ) {
				return;
			}
			searchBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			search.hidden = ! open;
			if ( open ) {
				var input = search.querySelector( 'input[type="search"]' );
				if ( input ) {
					input.focus();
				}
			}
		}

		if ( burger ) {
			burger.addEventListener( 'click', function () {
				setMenu( 'true' !== burger.getAttribute( 'aria-expanded' ) );
			} );
		}
		if ( searchBtn ) {
			searchBtn.addEventListener( 'click', function () {
				setSearch( 'true' !== searchBtn.getAttribute( 'aria-expanded' ) );
			} );
		}

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' !== e.key ) {
				return;
			}
			// Cierra lo que esté abierto y devuelve el foco a su botón.
			if ( burger && 'true' === burger.getAttribute( 'aria-expanded' ) ) {
				setMenu( false );
				burger.focus();
			}
			if ( searchBtn && 'true' === searchBtn.getAttribute( 'aria-expanded' ) ) {
				setSearch( false );
				searchBtn.focus();
			}
		} );

		// Al pasar a escritorio se cierra el menú móvil.
		var mq = window.matchMedia( '(min-width: 1081px)' );
		var onChange = function () {
			if ( mq.matches ) {
				setMenu( false );
			}
		};
		if ( mq.addEventListener ) {
			mq.addEventListener( 'change', onChange );
		}
	} );
} )();
