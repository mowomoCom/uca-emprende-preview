/**
 * Proyectos apoyados: filtro por sector en cliente (los enlaces ?sector= funcionan sin JS).
 */
( function () {
	document.querySelectorAll( '[data-mwm-startups]' ).forEach( function ( root ) {
		var pills = root.querySelectorAll( '.mwm-startups-grid__filters [data-sector]' );
		var cards = root.querySelectorAll( '.mwm-stories__card' );
		var count = root.querySelector( '[data-mwm-startups-count]' );
		var empty = root.querySelector( '[data-mwm-startups-empty]' );

		function apply( sector ) {
			var visible = 0;
			cards.forEach( function ( c ) {
				var show = ! sector || c.getAttribute( 'data-sector' ) === sector;
				c.hidden = ! show;
				if ( show ) {
					visible++;
				}
			} );
			pills.forEach( function ( p ) {
				var on = p.getAttribute( 'data-sector' ) === sector;
				p.classList.toggle( 'is-active', on );
				if ( on ) {
					p.setAttribute( 'aria-current', 'true' );
				} else {
					p.removeAttribute( 'aria-current' );
				}
			} );
			if ( count ) {
				count.textContent = 1 === visible ? '1 proyecto' : visible + ' proyectos';
			}
			if ( empty ) {
				empty.hidden = visible > 0;
			}
		}

		pills.forEach( function ( p ) {
			p.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var sector = p.getAttribute( 'data-sector' );
				apply( sector );
				var url = new URL( window.location.href );
				if ( sector ) {
					url.searchParams.set( 'sector', sector );
				} else {
					url.searchParams.delete( 'sector' );
				}
				window.history.replaceState( null, '', url.toString() );
			} );
		} );

		var active = root.querySelector( '.mwm-startups-grid__filters .is-active' );
		// El servidor ya aplica ?sector=; sin píldora activa (sector inexistente o sin filtros) se muestran todas.
		apply( active ? active.getAttribute( 'data-sector' ) : '' );
		// En móvil las píldoras se desplazan en horizontal: deja visible la activa.
		if ( active && active.scrollIntoView && active.getAttribute( 'data-sector' ) ) {
			active.parentNode.scrollLeft = active.offsetLeft - 16;
		}
	} );
} )();
