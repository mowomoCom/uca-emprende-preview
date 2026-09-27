/**
 * Casos de éxito: baraja en el navegador el pool de startups y repinta N tarjetas,
 * para que la caché de página no muestre siempre las mismas.
 * Misma estructura que mwm_uca_stories_card() en render.php.
 */
( function () {
	'use strict';

	function node( tag, className, text ) {
		var n = document.createElement( tag );
		if ( className ) {
			n.className = className;
		}
		if ( text ) {
			n.textContent = text;
		}
		return n;
	}

	function initials( name ) {
		return String( name || '' ).trim().split( /\s+/ ).slice( 0, 2 ).map( function ( w ) {
			return w.charAt( 0 ).toUpperCase();
		} ).join( '' );
	}

	function shuffle( arr ) {
		for ( var i = arr.length - 1; i > 0; i-- ) {
			var j = Math.floor( Math.random() * ( i + 1 ) );
			var t = arr[ i ];
			arr[ i ] = arr[ j ];
			arr[ j ] = t;
		}
		return arr;
	}

	function card( s ) {
		var tone = 'accent' === s.tone ? 'accent' : 'primary';
		var article = node( 'article', 'mwm-stories__card is-' + tone );

		var id = node( 'div', 'mwm-stories__id' );
		var avatar = node( 'span', 'mwm-stories__avatar' );
		avatar.setAttribute( 'aria-hidden', 'true' );
		if ( s.logo ) {
			var img = node( 'img' );
			img.src = s.logo;
			img.alt = '';
			img.loading = 'lazy';
			avatar.appendChild( img );
		} else {
			avatar.textContent = initials( s.company );
		}
		id.appendChild( avatar );

		var idText = node( 'div', 'mwm-stories__id-text' );
		var h3 = node( 'h3', 'mwm-stories__company' );
		if ( s.web && /^https?:\/\//i.test( s.web ) ) {
			var a = node( 'a', 'mwm-stories__link', s.company );
			a.href = s.web;
			a.target = '_blank';
			a.rel = 'noopener';
			h3.appendChild( a );
		} else {
			h3.textContent = s.company || '';
		}
		idText.appendChild( h3 );
		if ( s.sector ) {
			idText.appendChild( node( 'p', 'mwm-stories__sector', s.sector ) );
		}
		id.appendChild( idText );
		article.appendChild( id );

		if ( s.quote ) {
			article.appendChild( node( 'blockquote', 'mwm-stories__quote', '“' + s.quote + '”' ) );
		}

		var foot = node( 'div', 'mwm-stories__foot' );
		var metric = node( 'div' );
		metric.appendChild( node( 'p', 'mwm-stories__metric', s.metric || '' ) );
		metric.appendChild( node( 'p', 'mwm-stories__metric-label', s.metric_label || '' ) );
		var people = node( 'div', 'mwm-stories__people' );
		people.appendChild( node( 'p', 'mwm-stories__founder', s.founder || '' ) );
		people.appendChild( node( 'p', 'mwm-stories__year', s.year || '' ) );
		foot.appendChild( metric );
		foot.appendChild( people );
		article.appendChild( foot );

		return article;
	}

	function init( root ) {
		var grid = root.querySelector( '[data-mwm-stories-grid]' );
		var data = root.querySelector( '[data-mwm-stories-pool]' );
		if ( ! grid || ! data ) {
			return;
		}
		var pool;
		try {
			pool = JSON.parse( data.textContent );
		} catch ( e ) {
			return;
		}
		var count = parseInt( root.getAttribute( 'data-count' ), 10 ) || 3;
		if ( ! Array.isArray( pool ) || pool.length <= count ) {
			return;
		}
		var frag = document.createDocumentFragment();
		shuffle( pool ).slice( 0, count ).forEach( function ( s ) {
			frag.appendChild( card( s ) );
		} );
		grid.replaceChildren( frag );
	}

	function boot() {
		document.querySelectorAll( '[data-mwm-stories]' ).forEach( init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
