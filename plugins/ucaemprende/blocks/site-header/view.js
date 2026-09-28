/**
 * Cabecera: desplegables del menú principal (disclosure), acordeón del menú móvil,
 * menú hamburguesa y buscador desplegable.
 *
 * El breakpoint de la hamburguesa (1080px, el general de responsive.css) debe coincidir con style.css.
 */
( function () {
	var DESKTOP_MQ = '(min-width: 1081px)';

	document.querySelectorAll( '[data-mwm-header]' ).forEach( function ( header ) {
		var burger = header.querySelector( '[data-mwm-burger]' );
		var mobile = burger ? document.getElementById( burger.getAttribute( 'aria-controls' ) ) : null;
		// El menú móvil sale visible del servidor (sin JS sigue habiendo navegación); con JS se pliega.
		if ( mobile ) {
			mobile.hidden = true;
		}
		var searchBtn = header.querySelector( '[data-mwm-search-toggle]' );
		var search = searchBtn ? document.getElementById( searchBtn.getAttribute( 'aria-controls' ) ) : null;
		var nav = header.querySelector( '[data-mwm-nav]' );
		var mq = window.matchMedia( DESKTOP_MQ );

		/* ---------- Submenús (escritorio y móvil comparten marcado) ---------- */

		function parts( btn ) {
			return {
				btn: btn,
				li: btn.parentElement,
				sub: document.getElementById( btn.getAttribute( 'aria-controls' ) ),
			};
		}

		function setSub( btn, open ) {
			var p = parts( btn );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			p.li.classList.toggle( 'is-open', open );
		}

		function subLinks( btn ) {
			var sub = parts( btn ).sub;
			return sub ? Array.prototype.slice.call( sub.querySelectorAll( 'a' ) ) : [];
		}

		/* Escritorio */
		var desktopBtns = nav ? Array.prototype.slice.call( nav.querySelectorAll( '[data-mwm-sub-toggle]' ) ) : [];
		var closeTimer = null;
		var hoverOpenedAt = 0;

		function closeAll( except ) {
			desktopBtns.forEach( function ( b ) {
				if ( b !== except ) {
					setSub( b, false );
				}
			} );
		}

		function openDesktop( btn ) {
			closeAll( btn );
			setSub( btn, true );
		}

		if ( nav ) {
			nav.classList.add( 'is-js' );
		}

		desktopBtns.forEach( function ( btn ) {
			var li = btn.parentElement;
			var link = li.querySelector( ':scope > a' );

			btn.addEventListener( 'click', function () {
				if ( 'true' === btn.getAttribute( 'aria-expanded' ) && Date.now() - hoverOpenedAt > 500 ) {
					setSub( btn, false );
				} else {
					openDesktop( btn );
				}
			} );

			// Hover solo con ratón (en táctil manda el clic en el chevron).
			li.addEventListener( 'pointerenter', function ( e ) {
				if ( 'mouse' !== e.pointerType ) {
					return;
				}
				clearTimeout( closeTimer );
				if ( 'true' !== btn.getAttribute( 'aria-expanded' ) ) {
					hoverOpenedAt = Date.now();
				}
				openDesktop( btn );
			} );
			li.addEventListener( 'pointerleave', function ( e ) {
				if ( 'mouse' !== e.pointerType ) {
					return;
				}
				clearTimeout( closeTimer );
				closeTimer = setTimeout( function () {
					if ( ! li.contains( document.activeElement ) ) {
						setSub( btn, false );
					}
				}, 180 );
			} );

			// El foco sale del ítem → se cierra.
			li.addEventListener( 'focusout', function ( e ) {
				if ( ! e.relatedTarget || ! li.contains( e.relatedTarget ) ) {
					setSub( btn, false );
				}
			} );

			// Teclado: flecha abajo entra al submenú; flechas/Inicio/Fin dentro; Escape cierra.
			li.addEventListener( 'keydown', function ( e ) {
				var links = subLinks( btn );
				var idx = links.indexOf( document.activeElement );
				var open = 'true' === btn.getAttribute( 'aria-expanded' );

				if ( 'Escape' === e.key && open ) {
					e.preventDefault();
					e.stopPropagation();
					setSub( btn, false );
					btn.focus();
					return;
				}
				if ( 'ArrowDown' === e.key ) {
					e.preventDefault();
					if ( idx === -1 ) {
						openDesktop( btn );
						if ( links[ 0 ] ) {
							links[ 0 ].focus();
						}
					} else if ( links[ idx + 1 ] ) {
						links[ idx + 1 ].focus();
					}
					return;
				}
				if ( 'ArrowUp' === e.key && idx !== -1 ) {
					e.preventDefault();
					( idx > 0 ? links[ idx - 1 ] : btn ).focus();
					return;
				}
				if ( ( 'Home' === e.key || 'End' === e.key ) && idx !== -1 ) {
					e.preventDefault();
					links[ 'Home' === e.key ? 0 : links.length - 1 ].focus();
				}
			} );

			if ( link ) {
				link.addEventListener( 'focus', function () {
					// Al llegar con Tab a otro ítem se cierran los demás paneles.
					closeAll( btn );
				} );
			}
		} );

		// Clic fuera cierra los paneles de escritorio.
		document.addEventListener( 'click', function ( e ) {
			if ( nav && ! nav.contains( e.target ) ) {
				closeAll();
			}
		} );

		/* Móvil: acordeón (varios pueden estar abiertos); la sección actual empieza abierta. */
		if ( mobile ) {
			mobile.querySelectorAll( '[data-mwm-sub-toggle]' ).forEach( function ( btn ) {
				var li = btn.parentElement;
				if ( li.classList.contains( 'current-menu-ancestor' ) || li.classList.contains( 'current-menu-parent' ) ) {
					setSub( btn, true );
				}
				btn.addEventListener( 'click', function () {
					setSub( btn, 'true' !== btn.getAttribute( 'aria-expanded' ) );
				} );
			} );
		}

		/* ---------- Hamburguesa y buscador ---------- */

		function setMenu( open ) {
			if ( ! burger || ! mobile ) {
				return;
			}
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			burger.setAttribute( 'aria-label', burger.getAttribute( open ? 'data-label-close' : 'data-label-open' ) );
			mobile.hidden = ! open;
			header.classList.toggle( 'is-menu-open', open );
			if ( ! open ) {
				// Al cerrar, los acordeones vuelven a su estado inicial (solo la sección actual abierta).
				mobile.querySelectorAll( '[data-mwm-sub-toggle]' ).forEach( function ( b ) {
					var li = b.parentElement;
					setSub( b, li.classList.contains( 'current-menu-ancestor' ) || li.classList.contains( 'current-menu-parent' ) );
				} );
			}
		}

		// Con el menú móvil abierto, el foco no sale del par hamburguesa + panel (el contenido de
		// detrás queda tapado): Tab en el último elemento vuelve a la hamburguesa y al revés.
		if ( burger && mobile ) {
			header.addEventListener( 'keydown', function ( e ) {
				if ( 'Tab' !== e.key || 'true' !== burger.getAttribute( 'aria-expanded' ) ) {
					return;
				}
				var items = Array.prototype.filter.call(
					mobile.querySelectorAll( 'a[href], button, input, select, textarea' ),
					function ( el ) { return ! el.disabled && el.offsetParent !== null; }
				);
				if ( ! items.length ) {
					return;
				}
				var last = items[ items.length - 1 ];
				if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					burger.focus();
				} else if ( e.shiftKey && document.activeElement === burger ) {
					e.preventDefault();
					last.focus();
				}
			} );
		}

		function setSearch( open ) {
			if ( ! searchBtn || ! search ) {
				return;
			}
			searchBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			search.hidden = ! open;
			if ( open ) {
				closeAll();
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
			closeAll();
		} );

		// Al cambiar entre escritorio y móvil se cierra lo que quede abierto del otro modo.
		var onChange = function () {
			if ( mq.matches ) {
				setMenu( false );
			} else {
				closeAll();
				setSearch( false );
			}
		};
		if ( mq.addEventListener ) {
			mq.addEventListener( 'change', onChange );
		}
	} );
} )();
