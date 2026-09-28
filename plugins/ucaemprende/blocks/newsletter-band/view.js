/**
 * Banda de boletín: envío por AJAX al plugin Newsletter (/?na=ajaxsub), validación accesible
 * y confirmación en la región aria-live. Sin este script el formulario funciona igual
 * (POST normal a /?na=s).
 */
( function () {
	'use strict';

	function normalize( text ) {
		return String( text || '' ).replace( /\s+/g, ' ' ).trim();
	}

	/** HTML de respuesta del plugin → texto plano (nunca se inyecta como HTML). */
	function toText( html ) {
		var doc = new DOMParser().parseFromString( String( html || '' ), 'text/html' );
		return normalize( doc.body ? doc.body.textContent : '' );
	}

	function isEmail( value ) {
		return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( value );
	}

	function init( form ) {
		var config;
		try {
			config = JSON.parse( form.getAttribute( 'data-mwm-newsletter' ) || '{}' );
		} catch ( e ) {
			return;
		}
		var messages = config.messages || {};
		var email = form.querySelector( 'input[name="ne"]' );
		var consent = form.querySelector( 'input[name="ny"]' );
		var button = form.querySelector( 'button[type="submit"]' );
		var status = form.querySelector( '[data-mwm-nl-status]' );
		var errors = {
			email: form.querySelector( '[data-mwm-nl-error="email"]' ),
			privacy: form.querySelector( '[data-mwm-nl-error="privacy"]' ),
		};
		var fields = { email: email, privacy: consent };
		var busy = false;

		function setError( key, message ) {
			var field = fields[ key ];
			var box = errors[ key ];
			if ( ! field || ! box ) {
				return;
			}
			if ( message ) {
				box.textContent = message;
				box.hidden = false;
				field.setAttribute( 'aria-invalid', 'true' );
				field.setAttribute( 'aria-describedby', box.id );
			} else {
				box.textContent = '';
				box.hidden = true;
				field.removeAttribute( 'aria-invalid' );
				field.removeAttribute( 'aria-describedby' );
			}
		}

		function setStatus( type, message ) {
			status.className = 'mwm-newsletter-band__status' + ( type ? ' is-' + type : '' );
			status.textContent = message || '';
		}

		function setBusy( on ) {
			busy = on;
			form.classList.toggle( 'is-loading', on );
			form.setAttribute( 'aria-busy', on ? 'true' : 'false' );
			button.setAttribute( 'aria-disabled', on ? 'true' : 'false' );
		}

		function validate() {
			var first = null;
			var value = normalize( email.value );
			if ( ! isEmail( value ) ) {
				setError( 'email', messages.email );
				first = first || email;
			} else {
				setError( 'email', '' );
			}
			if ( ! consent.checked ) {
				setError( 'privacy', messages.privacy );
				first = first || consent;
			} else {
				setError( 'privacy', '' );
			}
			return first;
		}

		// Al corregir, se limpia el error de ese campo.
		email.addEventListener( 'input', function () {
			if ( email.getAttribute( 'aria-invalid' ) && isEmail( normalize( email.value ) ) ) {
				setError( 'email', '' );
			}
		} );
		consent.addEventListener( 'change', function () {
			if ( consent.checked ) {
				setError( 'privacy', '' );
			}
		} );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			if ( busy ) {
				return;
			}
			setStatus( '', '' );
			var first = validate();
			if ( first ) {
				first.focus();
				return;
			}

			var data = new FormData( form );
			data.set( 'ne', normalize( email.value ) );
			setBusy( true );
			setStatus( 'loading', messages.sending );

			fetch( config.ajaxUrl, {
				method: 'POST',
				body: data,
				credentials: 'same-origin',
				headers: { Accept: 'application/json, text/html' },
			} )
				.then( function ( response ) {
					var type = response.headers.get( 'content-type' ) || '';
					var body = type.indexOf( 'json' ) !== -1 ? response.json() : response.text();
					return body.then( function ( payload ) {
						return { ok: response.ok, payload: payload };
					} );
				} )
				.then( function ( result ) {
					var payload = result.payload;
					// Rechazo de nuestra validación de servidor (JSON).
					if ( payload && 'object' === typeof payload ) {
						if ( payload.field ) {
							setStatus( '', '' );
							setError( payload.field, payload.message );
							fields[ payload.field ].focus();
						} else {
							setStatus( 'error', payload.message || messages.failed );
							status.focus();
						}
						return;
					}
					if ( ! result.ok ) {
						// El plugin responde 400 con una página HTML (antiflood, lista negra…).
						setStatus( 'error', messages.failed );
						status.focus();
						return;
					}
					var text = toText( payload );
					var confirmed = ! text || ( config.confirmed && text === normalize( config.confirmed ) );
					if ( config.exists && text === normalize( config.exists ) ) {
						// El texto del plugin para «ya existe» es genérico («Suscriptor no encontrado…»): mensaje propio.
						setStatus( 'info', messages.exists || text );
					} else if ( confirmed ) {
						// Alta confirmada (opt-in simple): mensaje de éxito editable del bloque.
						setStatus( 'success', config.success || text );
						form.reset();
					} else {
						// Doble opt-in u otra respuesta del plugin (puede llevar {name} ya sustituido):
						// se muestra su texto tal cual para no anunciar un éxito que aún no lo es.
						setStatus( 'info', text );
						form.reset();
					}
					status.focus();
				} )
				.catch( function () {
					setStatus( 'error', messages.network );
					status.focus();
				} )
				.then( function () {
					setBusy( false );
				} );
		} );
	}

	document.querySelectorAll( 'form[data-mwm-newsletter]' ).forEach( init );
} )();
