/**
 * Explorador de actividades (mwm/activities-explorer).
 *
 * Filtra en cliente el JSON que emite render.php:
 *  - Fecha: atajos por mes o día/rango en un mini calendario (1er clic = día, 2º = rango, 3º = empieza de nuevo).
 *  - Categoría: píldoras con aria-pressed.
 *  - Búsqueda: parámetro ?q= y evento `mwm:activity-search` en document ({ detail: { q, source } }).
 *    Emite el mismo evento con source 'explorer' cuando la búsqueda se limpia desde aquí.
 *  - Vistas lista (agrupada por mes, de N en N meses) y calendario mensual.
 * JS plano, sin dependencias.
 */
( function () {
	'use strict';

	var MONTHS = [ 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' ];
	var DOW_HEAD = [ 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom' ];
	var DOW_MINI = [ 'L', 'M', 'X', 'J', 'V', 'S', 'D' ];

	function esc( s ) {
		return String( null == s ? '' : s ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	function norm( s ) {
		s = String( s || '' ).toLowerCase();
		return s.normalize ? s.normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ) : s;
	}

	function pad( n ) {
		return ( n < 10 ? '0' : '' ) + n;
	}

	function monthLabel( ym ) {
		var p = ym.split( '-' );
		var name = MONTHS[ parseInt( p[ 1 ], 10 ) - 1 ] || '';
		return name.charAt( 0 ).toUpperCase() + name.slice( 1 ) + ' ' + p[ 0 ];
	}

	function fmtDay( ymd ) {
		var p = ymd.split( '-' );
		return parseInt( p[ 2 ], 10 ) + ' ' + ( MONTHS[ parseInt( p[ 1 ], 10 ) - 1 ] || '' ).slice( 0, 3 );
	}

	function longDay( ymd ) {
		var p = ymd.split( '-' );
		return parseInt( p[ 2 ], 10 ) + ' de ' + MONTHS[ parseInt( p[ 1 ], 10 ) - 1 ] + ' de ' + p[ 0 ];
	}

	/** Días del mes y desfase del día 1 (lunes = 0). */
	function monthGrid( ym ) {
		var p = ym.split( '-' );
		var y = parseInt( p[ 0 ], 10 );
		var m = parseInt( p[ 1 ], 10 ) - 1;
		return {
			start: ( new Date( y, m, 1 ).getDay() + 6 ) % 7,
			total: new Date( y, m + 1, 0 ).getDate(),
		};
	}

	function plural( n, one, many ) {
		return n + ' ' + ( 1 === n ? one : many );
	}

	function init( root ) {
		var dataEl = root.querySelector( '[data-ae-data]' );
		if ( ! dataEl ) {
			return;
		}
		var data;
		try {
			data = JSON.parse( dataEl.textContent );
		} catch ( e ) {
			return;
		}

		var L = data.labels || {};
		var icons = data.icons || {};
		var source = ( data.activities || [] ).filter( function ( a ) {
			return a.date;
		} );
		source.forEach( function ( a ) {
			a.ym = a.date.slice( 0, 7 );
			a._hay = norm( [ a.title, a.desc, a.category, a.location ].join( ' ' ) );
		} );
		var hasPast = source.some( function ( a ) {
			return a.past;
		} );

		// Conjunto activo según el selector próximas/anteriores (lo rellena setMode()).
		var all = [];
		var months = []; // Meses en orden de lista: ascendente en próximas, descendente en anteriores.
		var calMonths = []; // Siempre ascendente: navegación ‹ › del calendario y del mini calendario.
		var daysWithActs = {};

		var body = root.querySelector( '[data-ae-body]' );
		var countEl = root.querySelector( '[data-ae-count]' );
		var appliedEl = root.querySelector( '[data-ae-applied]' );
		var dateWrap = root.querySelector( '[data-ae-date]' );
		var toggle = root.querySelector( '[data-ae-date-toggle]' );
		var toggleLabel = root.querySelector( '[data-ae-date-label]' );
		var pop = root.querySelector( '[data-ae-pop]' );
		var catBtns = root.querySelectorAll( '[data-ae-cat]' );
		var viewBtns = root.querySelectorAll( '[data-ae-view]' );
		var modeBtns = root.querySelectorAll( '[data-ae-mode]' );

		// Nombre visible de una categoría a partir de su slug (para el chip de filtro aplicado).
		function catLabel( slug ) {
			for ( var i = 0; i < catBtns.length; i++ ) {
				if ( catBtns[ i ].getAttribute( 'data-ae-cat' ) === slug ) {
					return catBtns[ i ].textContent.trim();
				}
			}
			return slug;
		}

		var params = new URLSearchParams( window.location.search );
		var state = {
			view: 'calendario' === data.view ? 'calendario' : 'lista',
			mode: 'upcoming',
			q: params.get( 'q' ) || '',
			cat: '',
			month: 'all',
			from: null,
			to: null,
			visible: data.step || 2,
			calMonth: '',
			popMonth: '',
			open: false,
		};

		// Mes que abre el calendario: el más próximo en próximas, el más reciente en anteriores.
		function defaultCalMonth() {
			if ( ! calMonths.length ) {
				return '';
			}
			return 'past' === state.mode ? calMonths[ calMonths.length - 1 ] : calMonths[ 0 ];
		}

		/** Cambia entre próximas y anteriores: recalcula el conjunto activo y reinicia fecha y paginación. */
		function setMode( mode ) {
			state.mode = 'past' === mode && hasPast ? 'past' : 'upcoming';
			var past = 'past' === state.mode;
			all = source.filter( function ( a ) {
				return !! a.past === past;
			} );
			if ( past ) {
				all.sort( function ( a, b ) {
					return ( b.date + b.time ).localeCompare( a.date + a.time );
				} );
			}
			months = [];
			daysWithActs = {};
			all.forEach( function ( a ) {
				if ( months.indexOf( a.ym ) < 0 ) {
					months.push( a.ym );
				}
				daysWithActs[ a.date ] = true;
			} );
			calMonths = months.slice().sort();
			state.month = 'all';
			state.from = null;
			state.to = null;
			state.visible = data.step || 2;
			state.calMonth = defaultCalMonth();
			state.popMonth = state.calMonth;
		}

		// ?ver=anteriores abre en las celebradas; sin próximas también (data.mode).
		setMode( 'anteriores' === params.get( 'ver' ) || 'past' === data.mode ? 'past' : 'upcoming' );

		// ?categoria=slug preselecciona una píldora.
		var catParam = params.get( 'categoria' );
		if ( catParam ) {
			catBtns.forEach( function ( b ) {
				if ( b.getAttribute( 'data-ae-cat-slug' ) === catParam ) {
					state.cat = b.getAttribute( 'data-ae-cat' );
				}
			} );
		}

		/* ---------- helpers de marcado ---------- */

		function icon( name, size, stroke ) {
			if ( ! icons[ name ] ) {
				return '';
			}
			return '<svg class="mwm-icon" width="' + size + '" height="' + size + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' + ( stroke || 2 ) + '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + icons[ name ] + '</svg>';
		}

		function thumb( a ) {
			var inner = a.image
				? '<img src="' + esc( a.image ) + '" alt="" width="88" height="88" loading="lazy" decoding="async">'
				: '<span class="mwm-thumb__icon">' + icon( a.icon || 'calendar', 30, 1.75 ) + '</span>';
			return '<div class="mwm-thumb' + ( a.featured ? ' is-featured' : '' ) + ' mwm-activities-explorer__thumb" style="--mwm-thumb-base:88px">' + inner + '</div>';
		}

		function row( a ) {
			var place = [ a.location, a.duration ].filter( Boolean ).join( ' · ' );
			return '<article class="mwm-activities-explorer__row' + ( a.featured ? ' is-featured' : '' ) + ( a.past ? ' is-past' : '' ) + '">' +
				thumb( a ) +
				'<div class="mwm-activities-explorer__when">' +
					'<span class="mwm-activities-explorer__dow">' + esc( a.dow ) + '</span>' +
					'<span class="mwm-activities-explorer__day">' + esc( a.day ) + '</span>' +
					'<span class="mwm-activities-explorer__time">' + esc( a.time ) + '</span>' +
				'</div>' +
				'<div class="mwm-activities-explorer__info">' +
					'<div class="mwm-activities-explorer__meta">' +
						( a.category ? '<span class="mwm-badge">' + esc( a.category ) + '</span>' : '' ) +
						( a.featured ? '<span class="mwm-badge mwm-badge--ribbon">' + esc( L.featured ) + '</span>' : '' ) +
						( a.statusLabel ? '<span class="mwm-badge mwm-activities-explorer__status is-' + esc( a.status ) + '"><span class="mwm-sr-only">' + esc( L.statusPrefix || '' ) + ' </span>' + esc( a.statusLabel ) + '</span>' : '' ) +
						( place ? '<span class="mwm-activities-explorer__place">' + icon( 'mapPin', 13 ) + ' ' + esc( place ) + '</span>' : '' ) +
					'</div>' +
					'<h3 class="mwm-activities-explorer__title"><a class="mwm-activities-explorer__link" href="' + esc( a.url ) + '">' + esc( a.title ) + '</a></h3>' +
					( a.desc ? '<p class="mwm-activities-explorer__desc">' + esc( a.desc ) + '</p>' : '' ) +
				'</div>' +
				'<div class="mwm-activities-explorer__side">' +
					( a.seats && a.seats !== a.statusLabel ? '<span class="mwm-activities-explorer__seats">' + esc( a.seats ) + '</span>' : '' ) +
					'<span class="mwm-activities-explorer__cta" aria-hidden="true">' + esc( ( L.ctaInfo && a.status && 'abierta' !== a.status ) ? L.ctaInfo : L.cta ) + ' ' + icon( 'arrowRight', 15 ) + '</span>' +
				'</div>' +
			'</article>';
		}

		/* ---------- filtrado ---------- */

		function matchesBase( a ) {
			if ( state.cat && a.categorySlug !== state.cat ) {
				return false;
			}
			var q = norm( state.q.trim() );
			return ! q || a._hay.indexOf( q ) >= 0;
		}

		function matches( a ) {
			if ( ! matchesBase( a ) ) {
				return false;
			}
			if ( state.from ) {
				var to = state.to || state.from;
				return a.date >= state.from && a.date <= to;
			}
			return 'all' === state.month || a.ym === state.month;
		}

		function hasFilters() {
			return !! ( state.from || 'all' !== state.month || state.cat || state.q.trim() );
		}

		function dateLabel() {
			if ( state.from ) {
				return state.to && state.to !== state.from ? fmtDay( state.from ) + ' – ' + fmtDay( state.to ) : fmtDay( state.from );
			}
			return 'all' !== state.month ? monthLabel( state.month ) : '';
		}

		/* ---------- render ---------- */

		function emptyState( none ) {
			return '<div class="mwm-activities-explorer__empty">' + icon( 'calendar', 40, 1.5 ) +
				'<h3 class="mwm-activities-explorer__empty-title">' + esc( none ? L.noneTitle : L.emptyTitle ) + '</h3>' +
				'<p class="mwm-activities-explorer__empty-text">' + esc( none ? L.noneText : L.emptyText ) + '</p>' +
				( none ? '' : '<button type="button" class="mwm-btn mwm-btn--outline mwm-btn--md" data-ae-clear>' + esc( L.clearFilters ) + '</button>' ) +
			'</div>';
		}

		function renderList( list ) {
			if ( ! all.length ) {
				return emptyState( true );
			}
			if ( ! list.length ) {
				return emptyState( false );
			}
			var groups = {};
			var order = [];
			list.forEach( function ( a ) {
				if ( ! groups[ a.ym ] ) {
					groups[ a.ym ] = [];
					order.push( a.ym );
				}
				groups[ a.ym ].push( a );
			} );
			var paged = ! hasFilters();
			var shown = paged ? order.slice( 0, state.visible ) : order;
			var html = shown.map( function ( ym ) {
				return '<div class="mwm-activities-explorer__month" data-ae-month="' + ym + '">' +
					'<div class="mwm-activities-explorer__month-head">' +
						'<h2 class="mwm-activities-explorer__month-title" tabindex="-1">' + esc( monthLabel( ym ) ) + '</h2>' +
						'<span class="mwm-activities-explorer__month-count">' + plural( groups[ ym ].length, 'actividad', 'actividades' ) + '</span>' +
					'</div>' +
					'<div class="mwm-activities-explorer__rows">' + groups[ ym ].map( row ).join( '' ) + '</div>' +
				'</div>';
			} ).join( '' );
			if ( paged && order.length > shown.length ) {
				html += '<div class="mwm-activities-explorer__more"><button type="button" class="mwm-btn mwm-btn--outline mwm-btn--md" data-ae-more><span>' + esc( L.loadMore ) + '</span>' + icon( 'arrowRight', 16 ) + '</button></div>';
			}
			return html;
		}

		function renderCalendar() {
			if ( ! calMonths.length ) {
				return emptyState( true );
			}
			var ym = state.calMonth;
			var idx = calMonths.indexOf( ym );
			var g = monthGrid( ym );
			var cells = [];
			var i;
			for ( i = 0; i < g.start; i++ ) {
				cells.push( null );
			}
			for ( i = 1; i <= g.total; i++ ) {
				cells.push( i );
			}
			while ( cells.length % 7 ) {
				cells.push( null );
			}
			var inMonth = all.filter( function ( a ) {
				return a.ym === ym && matchesBase( a );
			} );

			var grid = DOW_HEAD.map( function ( d ) {
				return '<div class="mwm-activities-explorer__cal-head">' + d + '</div>';
			} ).join( '' );
			grid += cells.map( function ( d ) {
				if ( ! d ) {
					return '<div class="mwm-activities-explorer__cal-cell is-blank" aria-hidden="true"></div>';
				}
				var ymd = ym + '-' + pad( d );
				var acts = inMonth.filter( function ( a ) {
					return a.date === ymd;
				} );
				var shown = acts.slice( 0, 3 );
				var extra = acts.length - shown.length;
				return '<div class="mwm-activities-explorer__cal-cell' + ( acts.length ? ' has-acts' : '' ) + '">' +
					'<span class="mwm-activities-explorer__cal-day"><span class="mwm-sr-only">' + esc( longDay( ymd ) ) + '</span><span aria-hidden="true">' + pad( d ) + '</span></span>' +
					shown.map( function ( a ) {
						var t = ( a.time ? a.time + ' · ' : '' ) + a.title;
						return '<a class="mwm-activities-explorer__cal-event' + ( a.featured ? ' is-featured' : '' ) + '" href="' + esc( a.url ) + '" title="' + esc( t ) + '">' + esc( t ) + '</a>';
					} ).join( '' ) +
					( extra > 0 ? '<span class="mwm-activities-explorer__cal-more">+' + extra + ' más</span>' : '' ) +
				'</div>';
			} ).join( '' );

			return '<div class="mwm-activities-explorer__cal-top">' +
					'<h2 class="mwm-activities-explorer__cal-title">' + esc( monthLabel( ym ) ) + '</h2>' +
					( calMonths.length > 1
						? '<div class="mwm-activities-explorer__cal-nav">' +
							'<button type="button" class="mwm-activities-explorer__nav-btn" data-ae-cal-nav="-1" aria-label="Mes anterior"' + ( idx <= 0 ? ' disabled' : '' ) + '>' + icon( 'chevronLeft', 16 ) + '</button>' +
							'<button type="button" class="mwm-activities-explorer__nav-btn" data-ae-cal-nav="1" aria-label="Mes siguiente"' + ( idx >= calMonths.length - 1 ? ' disabled' : '' ) + '>' + icon( 'chevronRight', 16 ) + '</button>' +
						'</div>'
						: '' ) +
				'</div>' +
				'<div class="mwm-activities-explorer__cal-scroll"><div class="mwm-activities-explorer__cal-grid">' + grid + '</div></div>' +
				'<div class="mwm-activities-explorer__legend">' +
					'<span><span class="mwm-activities-explorer__swatch is-featured"></span> Destacada</span>' +
					'<span><span class="mwm-activities-explorer__swatch"></span> Actividad</span>' +
				'</div>';
		}

		function renderPop() {
			var ym = state.popMonth;
			var idx = calMonths.indexOf( ym );
			var g = monthGrid( ym );
			var kTo = state.to || state.from;
			var html = '<div class="mwm-activities-explorer__pop-label">Atajos</div><div class="mwm-activities-explorer__periods">';
			var allActive = 'all' === state.month && ! state.from;
			html += '<button type="button" class="mwm-activities-explorer__period" data-ae-period="all" data-focus-key="p-all" aria-pressed="' + allActive + '">' + esc( L.allDates ) + '</button>';
			months.forEach( function ( m ) {
				var on = state.month === m && ! state.from;
				html += '<button type="button" class="mwm-activities-explorer__period" data-ae-period="' + m + '" data-focus-key="p-' + m + '" aria-pressed="' + on + '">' + esc( monthLabel( m ) ) + '</button>';
			} );
			html += '</div><div class="mwm-activities-explorer__pop-label">O elige un día — o un rango con dos clicks</div>';

			html += '<div class="mwm-activities-explorer__mini-head">' +
				'<button type="button" class="mwm-activities-explorer__nav-btn is-sm" data-ae-pop-nav="-1" data-focus-key="nav-prev" aria-label="Mes anterior"' + ( idx <= 0 ? ' disabled' : '' ) + '>‹</button>' +
				'<span class="mwm-activities-explorer__mini-title" aria-live="polite">' + esc( monthLabel( ym ) ) + '</span>' +
				'<button type="button" class="mwm-activities-explorer__nav-btn is-sm" data-ae-pop-nav="1" data-focus-key="nav-next" aria-label="Mes siguiente"' + ( idx >= calMonths.length - 1 ? ' disabled' : '' ) + '>›</button>' +
			'</div><div class="mwm-activities-explorer__mini">';
			DOW_MINI.forEach( function ( d ) {
				html += '<span class="mwm-activities-explorer__mini-dow" aria-hidden="true">' + d + '</span>';
			} );
			var i;
			for ( i = 0; i < g.start; i++ ) {
				html += '<span></span>';
			}
			for ( i = 1; i <= g.total; i++ ) {
				var ymd = ym + '-' + pad( i );
				var has = !! daysWithActs[ ymd ];
				var isEnd = state.from && ( ymd === state.from || ymd === kTo );
				var inRange = state.from && ymd > state.from && ymd < kTo;
				var cls = 'mwm-activities-explorer__mini-day' + ( has ? ' has-acts' : '' ) + ( isEnd ? ' is-end' : '' ) + ( inRange ? ' is-range' : '' );
				html += '<button type="button" class="' + cls + '" data-ae-day="' + ymd + '" data-focus-key="d-' + ymd + '" aria-pressed="' + ( !! ( isEnd || inRange ) ) + '" aria-label="' + esc( longDay( ymd ) + ( has ? ' · con actividades' : '' ) ) + '">' + i + '</button>';
			}
			html += '</div><div class="mwm-activities-explorer__mini-legend"><span class="mwm-activities-explorer__dot"></span> Día con actividad</div>';
			html += '<div class="mwm-activities-explorer__pop-foot"><span class="mwm-activities-explorer__hint">' + ( state.from && ! state.to ? 'Elige el final del rango…' : '' ) + '</span>' +
				'<button type="button" class="mwm-activities-explorer__apply" data-ae-apply data-focus-key="apply">Aplicar</button></div>';

			// Mantener el foco en el mismo control tras re-pintar.
			var active = document.activeElement;
			var key = active && pop.contains( active ) ? active.getAttribute( 'data-focus-key' ) : null;
			pop.innerHTML = html;
			if ( key ) {
				var again = pop.querySelector( '[data-focus-key="' + key + '"]' );
				if ( again && ! again.disabled ) {
					again.focus();
				}
			}
		}

		function renderApplied() {
			var chips = [];
			var dl = dateLabel();
			if ( dl ) {
				chips.push( { key: 'date', label: dl } );
			}
			if ( state.cat ) {
				chips.push( { key: 'cat', label: catLabel( state.cat ) } );
			}
			if ( state.q.trim() ) {
				chips.push( { key: 'q', label: '"' + state.q.trim() + '"' } );
			}
			if ( ! chips.length ) {
				appliedEl.hidden = true;
				appliedEl.innerHTML = '';
				return;
			}
			appliedEl.hidden = false;
			appliedEl.innerHTML = '<span class="mwm-activities-explorer__label is-applied">Aplicados</span>' +
				chips.map( function ( c ) {
					return '<span class="mwm-chip is-active mwm-activities-explorer__chip">' + esc( c.label ) +
						'<button type="button" class="mwm-chip__remove" data-ae-remove="' + c.key + '" aria-label="Quitar filtro: ' + esc( c.label ) + '">' + icon( 'x', 14 ) + '</button></span>';
				} ).join( '' ) +
				'<button type="button" class="mwm-activities-explorer__clear" data-ae-clear>Limpiar</button>';
		}

		function render() {
			var list = all.filter( matches );
			syncUrl();
			countEl.textContent = plural( list.length, 'resultado', 'resultados' );

			catBtns.forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-ae-cat' ) === state.cat ? 'true' : 'false' );
			} );
			viewBtns.forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-ae-view' ) === state.view ? 'true' : 'false' );
			} );
			modeBtns.forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-ae-mode' ) === state.mode ? 'true' : 'false' );
			} );
			root.classList.toggle( 'is-mode-past', 'past' === state.mode );
			root.classList.toggle( 'is-view-lista', 'lista' === state.view );
			root.classList.toggle( 'is-view-calendario', 'calendario' === state.view );

			var dl = dateLabel();
			toggleLabel.textContent = dl || L.allDates;
			toggle.classList.toggle( 'is-active', !! dl );

			renderApplied();
			body.innerHTML = 'lista' === state.view ? renderList( list ) : renderCalendar();
			if ( state.open ) {
				renderPop();
			}
		}

		/* ---------- estado ---------- */

		function syncUrl() {
			if ( ! window.history || ! window.history.replaceState ) {
				return;
			}
			var p = new URLSearchParams( window.location.search );
			if ( state.q.trim() ) {
				p.set( 'q', state.q.trim() );
			} else {
				p.delete( 'q' );
			}
			// La categoría activa también va en la URL (recargar o compartir conserva el filtro).
			if ( state.cat ) {
				p.set( 'categoria', state.cat );
			} else {
				p.delete( 'categoria' );
			}
			// Solo se marca en la URL cuando no es el modo con el que abre la página.
			if ( 'past' === state.mode && 'past' !== data.mode ) {
				p.set( 'ver', 'anteriores' );
			} else {
				p.delete( 'ver' );
			}
			var qs = p.toString();
			window.history.replaceState( window.history.state, '', window.location.pathname + ( qs ? '?' + qs : '' ) + window.location.hash );
		}

		function setSearch( q, fromOutside ) {
			state.q = q || '';
			syncUrl();
			if ( ! fromOutside ) {
				document.dispatchEvent( new CustomEvent( 'mwm:activity-search', { detail: { q: state.q, source: 'explorer' } } ) );
			}
		}

		function setDate( month, from, to ) {
			state.month = month;
			state.from = from;
			state.to = to;
			var ym = from ? from.slice( 0, 7 ) : ( 'all' !== month ? month : null );
			if ( ym && calMonths.indexOf( ym ) >= 0 ) {
				state.calMonth = ym;
			} else if ( ! ym ) {
				state.calMonth = defaultCalMonth();
			}
		}

		function pickDay( ymd ) {
			if ( ! state.from || state.to ) {
				setDate( 'all', ymd, null );
			} else if ( ymd === state.from ) {
				setDate( 'all', null, null );
			} else if ( ymd < state.from ) {
				setDate( 'all', ymd, state.from );
			} else {
				setDate( 'all', state.from, ymd );
			}
		}

		function clearAll() {
			setDate( 'all', null, null );
			state.cat = '';
			if ( state.q ) {
				setSearch( '' );
			}
		}

		function openPop( open ) {
			state.open = open;
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			pop.hidden = ! open;
			if ( open ) {
				state.popMonth = state.from ? state.from.slice( 0, 7 ) : ( 'all' !== state.month ? state.month : defaultCalMonth() );
				renderPop();
				var first = pop.querySelector( '[aria-pressed="true"]' ) || pop.querySelector( 'button' );
				if ( first ) {
					first.focus();
				}
			}
		}

		/* ---------- eventos ---------- */

		toggle.addEventListener( 'click', function () {
			openPop( ! state.open );
		} );

		pop.addEventListener( 'click', function ( e ) {
			var t = e.target.closest( 'button' );
			if ( ! t || t.disabled ) {
				return;
			}
			if ( t.hasAttribute( 'data-ae-period' ) ) {
				var m = t.getAttribute( 'data-ae-period' );
				setDate( m, null, null );
				if ( 'all' !== m ) {
					state.popMonth = m;
				}
				render();
			} else if ( t.hasAttribute( 'data-ae-day' ) ) {
				pickDay( t.getAttribute( 'data-ae-day' ) );
				render();
			} else if ( t.hasAttribute( 'data-ae-pop-nav' ) ) {
				var i = calMonths.indexOf( state.popMonth ) + parseInt( t.getAttribute( 'data-ae-pop-nav' ), 10 );
				if ( calMonths[ i ] ) {
					state.popMonth = calMonths[ i ];
					renderPop();
				}
			} else if ( t.hasAttribute( 'data-ae-apply' ) ) {
				openPop( false );
				toggle.focus();
			}
		} );

		// Clic fuera (pointerdown: antes de que el re-pintado saque el botón pulsado del DOM).
		document.addEventListener( 'pointerdown', function ( e ) {
			if ( state.open && ! dateWrap.contains( e.target ) ) {
				openPop( false );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && state.open ) {
				openPop( false );
				toggle.focus();
			}
		} );

		catBtns.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				state.cat = b.getAttribute( 'data-ae-cat' );
				render();
			} );
		} );

		viewBtns.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				state.view = b.getAttribute( 'data-ae-view' );
				render();
			} );
		} );

		modeBtns.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				if ( b.getAttribute( 'data-ae-mode' ) === state.mode ) {
					return;
				}
				if ( state.open ) {
					openPop( false );
				}
				setMode( b.getAttribute( 'data-ae-mode' ) );
				render();
			} );
		} );

		root.addEventListener( 'click', function ( e ) {
			var t = e.target.closest( 'button' );
			if ( ! t || t.disabled || pop.contains( t ) ) {
				return;
			}
			if ( t.hasAttribute( 'data-ae-remove' ) ) {
				var k = t.getAttribute( 'data-ae-remove' );
				if ( 'date' === k ) {
					setDate( 'all', null, null );
				} else if ( 'cat' === k ) {
					state.cat = '';
				} else if ( 'q' === k ) {
					setSearch( '' );
				}
				render();
				toggle.focus();
			} else if ( t.hasAttribute( 'data-ae-clear' ) ) {
				clearAll();
				render();
				toggle.focus();
			} else if ( t.hasAttribute( 'data-ae-more' ) ) {
				var before = state.visible;
				state.visible += data.step || 2;
				render();
				var heads = body.querySelectorAll( '.mwm-activities-explorer__month-title' );
				if ( heads[ before ] ) {
					heads[ before ].focus();
				}
			} else if ( t.hasAttribute( 'data-ae-cal-nav' ) ) {
				var i = calMonths.indexOf( state.calMonth ) + parseInt( t.getAttribute( 'data-ae-cal-nav' ), 10 );
				if ( calMonths[ i ] ) {
					state.calMonth = calMonths[ i ];
					render();
					var again = body.querySelector( '[data-ae-cal-nav="' + t.getAttribute( 'data-ae-cal-nav' ) + '"]' );
					if ( again && ! again.disabled ) {
						again.focus();
					}
				}
			}
		} );

		document.addEventListener( 'mwm:activity-search', function ( e ) {
			if ( ! e.detail || 'explorer' === e.detail.source ) {
				return;
			}
			setSearch( e.detail.q, true );
			render();
		} );

		root.classList.add( 'is-ready' );
		render();
	}

	function boot() {
		document.querySelectorAll( '[data-mwm-activities-explorer]' ).forEach( init );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
