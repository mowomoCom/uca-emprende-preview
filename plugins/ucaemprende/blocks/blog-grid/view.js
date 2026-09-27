/**
 * Rejilla del blog: filtros y paginación sin recargar la página.
 * Mejora progresiva: los enlaces funcionan igual sin JS (?categoria=slug, ?pag=N).
 */
( function () {
	'use strict';

	if ( ! window.fetch || ! window.DOMParser || ! window.history || ! history.pushState ) {
		return;
	}

	var SELECTOR = '[data-mwm-blog-grid]';

	function indexOf( block ) {
		return Array.prototype.indexOf.call( document.querySelectorAll( SELECTOR ), block );
	}

	function load( url, index, push ) {
		var current = document.querySelectorAll( SELECTOR )[ index ];
		if ( ! current ) {
			window.location.href = url;
			return;
		}
		current.setAttribute( 'aria-busy', 'true' );
		fetch( url, { credentials: 'same-origin' } )
			.then( function ( r ) {
				if ( ! r.ok ) {
					throw new Error( r.status );
				}
				return r.text();
			} )
			.then( function ( html ) {
				var doc = new DOMParser().parseFromString( html, 'text/html' );
				var next = doc.querySelectorAll( SELECTOR )[ index ];
				if ( ! next ) {
					throw new Error( 'no-block' );
				}
				current.replaceWith( next );
				if ( push ) {
					if ( ! history.state || 'number' !== typeof history.state.mwmBlog ) {
						history.replaceState( { mwmBlog: index }, '' );
					}
					history.pushState( { mwmBlog: index }, '', url );
				}
				var top = next.getBoundingClientRect().top;
				if ( top < 0 ) {
					next.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
				var focusTarget = next.querySelector( '.mwm-pill.is-active' ) || next.querySelector( '.mwm-blog-grid__results a' );
				if ( focusTarget ) {
					focusTarget.focus( { preventScroll: true } );
				}
			} )
			.catch( function () {
				window.location.href = url;
			} );
	}

	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest ? e.target.closest( 'a[data-mwm-blog-nav]' ) : null;
		if ( ! link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		var block = link.closest( SELECTOR );
		if ( ! block || link.origin !== window.location.origin ) {
			return;
		}
		e.preventDefault();
		load( link.href, indexOf( block ), true );
	} );

	window.addEventListener( 'popstate', function ( e ) {
		if ( e.state && 'number' === typeof e.state.mwmBlog ) {
			load( window.location.href, e.state.mwmBlog, false );
		}
	} );
}() );
