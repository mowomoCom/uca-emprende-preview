/**
 * Consentimiento de cookies de UCA Emprende (ver includes/class-cookies.php).
 *
 * API: window.mwmUcaCookies.open() · .get() · .allows( 'analytics' ) · .acceptAll() · .rejectAll()
 * Cualquier elemento [data-mwm-cookies-open] abre el panel (p. ej. «Personalizar cookies» del pie).
 * Al guardar se emite el evento `mwm-uca:consent` en document (detail = consentimiento).
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-mwm-cookies]' );
	if ( ! root ) {
		return;
	}

	var config = {};
	try {
		config = JSON.parse( root.getAttribute( 'data-mwm-cookies' ) || '{}' );
	} catch ( e ) {}
	var COOKIE = config.cookie || 'mwm_uca_consent';
	var VERSION = config.version || 1;
	var MAX_AGE = config.maxAge || 15552000;

	var banner = root.querySelector( '[data-mwm-cookies-banner]' );
	var dialog = root.querySelector( '[data-mwm-cookies-dialog]' );
	var overlay = root.querySelector( '[data-mwm-cookies-overlay]' );
	var live = root.querySelector( '[data-mwm-cookies-status]' );
	var analyticsInput = dialog.querySelector( '[data-mwm-cookies-category="analytics"]' );
	var lastFocus = null;
	var activated = false;

	// El banner va al principio del <body> (tras el enlace «Saltar al contenido») para que sea
	// de lo primero al tabular.
	var skip = document.getElementById( 'wp-skip-link' );
	if ( skip && skip.parentNode === document.body ) {
		document.body.insertBefore( root, skip.nextSibling );
	} else {
		document.body.insertBefore( root, document.body.firstChild );
	}

	/* ---------- Cookie ---------- */

	function read() {
		var match = document.cookie.match( new RegExp( '(?:^|;\\s*)' + COOKIE + '=([^;]*)' ) );
		if ( ! match ) {
			return null;
		}
		try {
			var data = JSON.parse( decodeURIComponent( match[ 1 ] ) );
			if ( ! data || data.v !== VERSION ) {
				return null;
			}
			return { v: VERSION, analytics: !! data.analytics, ts: data.ts || 0 };
		} catch ( e ) {
			return null;
		}
	}

	function write( consent ) {
		var value = encodeURIComponent( JSON.stringify( consent ) );
		var cookie = COOKIE + '=' + value + '; Max-Age=' + MAX_AGE + '; Path=/; SameSite=Lax';
		if ( 'https:' === location.protocol ) {
			cookie += '; Secure';
		}
		document.cookie = cookie;
	}

	/** Borra cookies analíticas habituales al retirar el consentimiento. */
	function purgeAnalytics() {
		var host = location.hostname;
		var domains = [ '', host, '.' + host ];
		var parts = host.split( '.' );
		if ( parts.length > 2 ) {
			domains.push( '.' + parts.slice( -2 ).join( '.' ) );
			domains.push( '.' + parts.slice( -3 ).join( '.' ) );
		}
		document.cookie.split( ';' ).forEach( function ( pair ) {
			var name = pair.split( '=' )[ 0 ].trim();
			if ( /^(_ga|_gid|_gat|_gcl|_clck|_clsk|_hj|_pk_|_fbp)/.test( name ) ) {
				domains.forEach( function ( domain ) {
					document.cookie = name + '=; Max-Age=0; Path=/' + ( domain ? '; Domain=' + domain : '' );
				} );
			}
		} );
	}

	/* ---------- Scripts condicionados ---------- */

	function activate( consent ) {
		document.querySelectorAll( 'script[type="text/plain"][data-mwm-consent]' ).forEach( function ( placeholder ) {
			var category = placeholder.getAttribute( 'data-mwm-consent' );
			if ( ! consent[ category ] ) {
				return;
			}
			var script = document.createElement( 'script' );
			Array.prototype.forEach.call( placeholder.attributes, function ( attr ) {
				if ( 'type' !== attr.name && 'data-src' !== attr.name ) {
					script.setAttribute( attr.name, attr.value );
				}
			} );
			var src = placeholder.getAttribute( 'data-src' );
			if ( src ) {
				// Los scripts creados por JS son async por defecto: se respeta el orden salvo que pidan async.
				script.async = placeholder.hasAttribute( 'async' );
				script.src = src;
			} else {
				script.text = placeholder.text;
			}
			placeholder.parentNode.replaceChild( script, placeholder );
			activated = true;
		} );
	}

	/* ---------- Estado ---------- */

	function save( analytics ) {
		var previous = read();
		var consent = { v: VERSION, analytics: !! analytics, ts: Math.floor( Date.now() / 1000 ) };
		write( consent );
		hideBanner();
		closeDialog();
		live.textContent = consent.analytics
			? 'Preferencias guardadas: cookies analíticas aceptadas.'
			: 'Preferencias guardadas: solo cookies necesarias.';

		try {
			document.dispatchEvent( new CustomEvent( 'mwm-uca:consent', { detail: consent } ) );
		} catch ( e ) {}

		if ( consent.analytics ) {
			activate( consent );
		} else if ( previous && previous.analytics ) {
			purgeAnalytics();
			// Los scripts ya cargados no se pueden «descargar»: se recarga para que dejen de ejecutarse.
			if ( activated ) {
				window.location.reload();
			}
		}
		return consent;
	}

	function showBanner() {
		banner.hidden = false;
		root.classList.add( 'has-banner' );
	}

	function hideBanner() {
		var hadFocus = banner.contains( document.activeElement );
		banner.hidden = true;
		// Si el foco estaba en el banner (Aceptar/Rechazar), no se pierde en <body>: va al contenido.
		if ( hadFocus ) {
			var main = document.querySelector( 'main' );
			if ( main ) {
				if ( ! main.hasAttribute( 'tabindex' ) ) {
					main.setAttribute( 'tabindex', '-1' );
				}
				main.focus( { preventScroll: true } );
			}
		}
		root.classList.remove( 'has-banner' );
	}

	/* ---------- Panel (diálogo modal) ---------- */

	function focusables() {
		return Array.prototype.filter.call(
			dialog.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])' ),
			function ( el ) {
				return el.offsetParent !== null || el === document.activeElement;
			}
		);
	}

	function onKeydown( event ) {
		if ( 'Escape' === event.key || 'Esc' === event.key ) {
			event.preventDefault();
			closeDialog();
			return;
		}
		if ( 'Tab' !== event.key ) {
			return;
		}
		var items = focusables();
		if ( ! items.length ) {
			event.preventDefault();
			return;
		}
		var first = items[ 0 ];
		var last = items[ items.length - 1 ];
		if ( event.shiftKey && ( document.activeElement === first || document.activeElement === dialog ) ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	function onFocusIn( event ) {
		// Si el foco se escapa (clic fuera, lector de pantalla…), vuelve al panel.
		if ( ! dialog.hidden && ! dialog.contains( event.target ) ) {
			var items = focusables();
			( items[ 0 ] || dialog ).focus();
		}
	}

	function openDialog( opener ) {
		if ( ! dialog.hidden ) {
			return;
		}
		lastFocus = opener && opener.focus ? opener : document.activeElement;
		var consent = read();
		analyticsInput.checked = !! ( consent && consent.analytics );
		overlay.hidden = false;
		dialog.hidden = false;
		document.documentElement.classList.add( 'mwm-cookies-open' );
		document.addEventListener( 'keydown', onKeydown, true );
		document.addEventListener( 'focusin', onFocusIn );
		dialog.focus();
	}

	function closeDialog() {
		if ( dialog.hidden ) {
			return;
		}
		dialog.hidden = true;
		overlay.hidden = true;
		document.documentElement.classList.remove( 'mwm-cookies-open' );
		document.removeEventListener( 'keydown', onKeydown, true );
		document.removeEventListener( 'focusin', onFocusIn );
		var target = lastFocus;
		lastFocus = null;
		if ( ! target || ! document.contains( target ) || ( target.closest && target.closest( '[hidden]' ) ) ) {
			// El botón que lo abrió ya no está (p. ej. «Configurar» del banner tras guardar).
			target = ! banner.hidden ? banner.querySelector( '[data-mwm-cookies-settings]' ) : null;
			// Sin banner (ya se ha elegido): el foco va al inicio del contenido, no se pierde en <body>.
			if ( ! target ) {
				target = document.querySelector( 'main' ) || document.getElementById( 'wp-skip-link' );
				if ( target && ! target.hasAttribute( 'tabindex' ) ) {
					target.setAttribute( 'tabindex', '-1' );
				}
			}
		}
		if ( target && target.focus ) {
			target.focus();
		}
	}

	/* ---------- Eventos ---------- */

	document.addEventListener( 'click', function ( event ) {
		var el = event.target.closest ? event.target.closest( '[data-mwm-cookies-open], [data-mwm-cookies-settings], [data-mwm-cookies-accept], [data-mwm-cookies-reject], [data-mwm-cookies-save], [data-mwm-cookies-close], [data-mwm-cookies-overlay]' ) : null;
		if ( ! el ) {
			return;
		}
		if ( el.hasAttribute( 'data-mwm-cookies-open' ) || el.hasAttribute( 'data-mwm-cookies-settings' ) ) {
			event.preventDefault();
			openDialog( el );
		} else if ( el.hasAttribute( 'data-mwm-cookies-accept' ) ) {
			save( true );
		} else if ( el.hasAttribute( 'data-mwm-cookies-reject' ) ) {
			save( false );
		} else if ( el.hasAttribute( 'data-mwm-cookies-save' ) ) {
			save( analyticsInput.checked );
		} else {
			closeDialog();
		}
	} );

	/* ---------- Arranque ---------- */

	var current = read();
	if ( current ) {
		activate( current );
	} else {
		showBanner();
	}

	window.mwmUcaCookies = {
		open: function () {
			openDialog( document.activeElement );
		},
		close: closeDialog,
		get: read,
		allows: function ( category ) {
			if ( 'necessary' === category ) {
				return true;
			}
			var consent = read();
			return !! ( consent && consent[ category ] );
		},
		acceptAll: function () {
			return save( true );
		},
		rejectAll: function () {
			return save( false );
		},
	};
} )();
