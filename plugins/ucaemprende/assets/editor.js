/**
 * Editor genérico de los bloques mwm/* de UCA Emprende (patrón mwm).
 *
 * Los bloques se registran en PHP con render.php (dinámicos, sin script de edición).
 * Este script:
 *  1. Los registra en el cliente (window.mwmUcaBlocks) con ServerSideRender como vista previa.
 *  2. Genera los controles del sidebar a partir de los attributes (label/control/panel/showIf).
 *  3. Pinta el panel "Datos de …" de los CPT a partir de window.mwmUcaMeta (mismos controles).
 *
 * Controles: text, textarea, richtext, url, number, toggle, select, date, time,
 * media, list, repeater (con reordenar), color.
 * Claves extra en un attribute:
 *  - panel:   agrupa el campo en un PanelBody con ese título (por defecto "Contenido").
 *  - showIf:  { attr: valor | [valores] } → solo se muestra si se cumple.
 *  - help:    texto de ayuda bajo el control.
 *  - options: [{value,label}] para select.
 */
( function ( wp ) {
	var blocks = wp.blocks;
	var element = wp.element;
	var blockEditor = wp.blockEditor;
	var components = wp.components;
	var data = wp.data;
	var i18n = wp.i18n;
	var ServerSideRender = wp.serverSideRender;
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n ? i18n.__ : function ( s ) { return s; };
	var list = window.mwmUcaBlocks || [];
	var metaSchema = window.mwmUcaMeta || {};
	var TD = 'ucaemprende';

	// Paleta de marca (espejo de themes/ucaemprende/assets/css/variables.css).
	var BRAND_COLORS = [
		{ name: 'Azul UCA', color: '#005877' },
		{ name: 'Naranja UCA', color: '#E87B00' },
		{ name: 'Gris UCA', color: '#6B6E6D' },
		{ name: 'Oscuro', color: '#2e3d43' },
		{ name: 'Fondo alternativo', color: '#f7f9fb' },
		{ name: 'Tinte naranja', color: '#fff1e0' },
		{ name: 'Tinte azul', color: '#e6f0f4' },
		{ name: 'Blanco', color: '#ffffff' },
	];

	var RESERVED_ATTRS = [ 'align', 'className', 'anchor', 'lock', 'metadata', 'style' ];

	var labelStyle = { display: 'block', marginBottom: '4px', fontWeight: 500 };

	function controlOf( def ) {
		return def.control ||
			( 'array' === def.type ? 'list' : ( 'string' === def.type ? 'text' : ( 'boolean' === def.type ? 'toggle' : ( 'integer' === def.type || 'number' === def.type ? 'number' : null ) ) ) );
	}

	function isVisible( def, values ) {
		if ( ! def.showIf ) {
			return true;
		}
		return Object.keys( def.showIf ).every( function ( k ) {
			var expected = def.showIf[ k ];
			var v = values ? values[ k ] : undefined;
			return Array.isArray( expected ) ? -1 !== expected.indexOf( v ) : v === expected;
		} );
	}

	/**
	 * Lista (una línea por elemento). Guarda el texto en bruto en estado local mientras se escribe
	 * (espacios finales, líneas nuevas vacías) y emite el array limpio. Si el valor cambia desde
	 * fuera (deshacer, otro control), se resincroniza.
	 */
	function cleanList( text ) {
		return String( text ).split( '\n' ).map( function ( s ) { return s.trim(); } ).filter( function ( s ) { return s.length; } );
	}
	function ListField( props ) {
		var value = Array.isArray( props.value ) ? props.value : [];
		var state = element.useState( value.join( '\n' ) );
		var raw = state[ 0 ];
		var setRaw = state[ 1 ];
		var joined = value.join( '\n' );
		element.useEffect( function () {
			if ( cleanList( raw ).join( '\n' ) !== joined ) {
				setRaw( joined );
			}
		}, [ joined ] ); // eslint-disable-line react-hooks/exhaustive-deps
		return el( components.TextareaControl, {
			label: props.label,
			help: props.help,
			value: raw,
			onChange: function ( v ) {
				setRaw( v );
				props.onChange( cleanList( v ) );
			},
			__nextHasNoMarginBottom: true,
		} );
	}

	/**
	 * Número: permite vaciar el campo o empezar con «-» mientras se escribe (p. ej. -1 = todos).
	 */
	function NumberField( props ) {
		var state = element.useState( String( null != props.value ? props.value : '' ) );
		var raw = state[ 0 ];
		var setRaw = state[ 1 ];
		element.useEffect( function () {
			if ( parseFloat( raw ) !== props.value ) {
				setRaw( String( null != props.value ? props.value : '' ) );
			}
		}, [ props.value ] ); // eslint-disable-line react-hooks/exhaustive-deps
		return el( components.TextControl, {
			label: props.label,
			help: props.help,
			type: 'number',
			value: raw,
			onChange: function ( v ) {
				setRaw( v );
				var n = parseInt( v, 10 );
				if ( ! isNaN( n ) ) {
					props.onChange( n );
				}
			},
			onBlur: function () {
				if ( isNaN( parseInt( raw, 10 ) ) ) {
					setRaw( '0' );
					props.onChange( 0 );
				}
			},
			__nextHasNoMarginBottom: true,
		} );
	}

	/**
	 * Un campo de edición a partir de su definición y valor actual.
	 */
	function renderField( fieldKey, def, current, onChange, blockDirUrl ) {
		def = def || {};
		var control = controlOf( def );
		var label = def.label || fieldKey;
		var help = def.help || undefined;

		if ( ! control ) {
			return null;
		}

		if ( 'media' === control || 'media-svg' === control ) {
			var svgOnly = 'media-svg' === control;
			var media = ( current && ( current.url || current.file ) ) ? current : null;
			var isImage = media && media.url && /\.(jpe?g|png|gif|webp|svg|avif)(\?|$)/i.test( media.url );
			var previewSrc = media ? ( media.url || ( media.file && blockDirUrl ? blockDirUrl + media.file : '' ) ) : '';
			var allowed = def.allowedTypes || ( svgOnly ? [ 'image/svg+xml' ] : [ 'image' ] );

			return el(
				'div',
				{ key: 'mwm-f-' + fieldKey, className: 'mwm-field-media' },
				el( 'label', { className: 'components-base-control__label', style: labelStyle }, label ),
				previewSrc && isImage ? el( 'img', { src: previewSrc, alt: '', className: 'mwm-field-media__preview' } ) : null,
				previewSrc && ! isImage ? el( 'code', { className: 'mwm-field-media__file' }, previewSrc.split( '/' ).pop() ) : null,
				el( blockEditor.MediaUploadCheck, {},
					el( blockEditor.MediaUpload, {
						allowedTypes: allowed,
						value: media ? ( media.id || 0 ) : 0,
						onSelect: function ( m ) {
							// Si la imagen no tiene alt en la biblioteca se conserva el que ya hubiera.
							onChange( { id: m.id, url: m.url, alt: m.alt || ( current && current.alt ) || '' } );
						},
						render: function ( obj ) {
							return el( components.Button, { variant: 'secondary', onClick: obj.open },
								media ? __( 'Reemplazar', TD ) : __( 'Seleccionar', TD ) );
						},
					} )
				),
				media ? el( components.Button, {
					variant: 'link',
					isDestructive: true,
					style: { marginLeft: '8px' },
					onClick: function () { onChange( null ); },
				}, __( 'Quitar', TD ) ) : null,
				// Texto alternativo editable aquí (no solo desde la biblioteca de medios). Solo imágenes.
				media && isImage ? el( components.TextControl, {
					label: __( 'Texto alternativo', TD ),
					help: __( 'Describe la foto para quien no la ve. Vacío si es decorativa.', TD ),
					value: media.alt || '',
					onChange: function ( v ) { onChange( Object.assign( {}, media, { alt: v } ) ); },
					__nextHasNoMarginBottom: true,
				} ) : null,
				help ? el( 'p', { className: 'components-base-control__help' }, help ) : null
			);
		}

		if ( 'richtext' === control ) {
			return el(
				'div',
				{ key: 'mwm-f-' + fieldKey, className: 'mwm-field-richtext' },
				el( 'label', { className: 'components-base-control__label', style: labelStyle }, label ),
				el( blockEditor.RichText, {
					tagName: 'div',
					className: 'mwm-richtext-input',
					value: null != current ? current : ( def.default || '' ),
					allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
					placeholder: __( 'Escribe aquí… (negrita, cursiva y enlaces en la barra flotante)', TD ),
					onChange: onChange,
				} ),
				help ? el( 'p', { className: 'components-base-control__help' }, help ) : null
			);
		}

		if ( 'list' === control ) {
			return el( ListField, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help || __( 'Un elemento por línea.', TD ),
				value: Array.isArray( current ) ? current : ( def.default || [] ),
				onChange: onChange,
			} );
		}

		if ( 'select' === control ) {
			return el( components.SelectControl, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help,
				value: null != current ? current : ( def.default || '' ),
				options: [ { value: '', label: '—' } ].concat( def.options || [] ),
				onChange: onChange,
				__nextHasNoMarginBottom: true,
			} );
		}

		if ( 'url' === control ) {
			return el( components.TextControl, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help,
				type: 'text',
				placeholder: 'https://  ·  /pagina/',
				value: null != current ? current : ( def.default || '' ),
				onChange: onChange,
			} );
		}

		if ( 'date' === control || 'time' === control ) {
			return el( components.TextControl, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help,
				type: control,
				value: null != current ? current : ( def.default || '' ),
				onChange: onChange,
			} );
		}

		if ( 'number' === control ) {
			return el( NumberField, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help,
				value: null != current ? current : ( def.default || 0 ),
				onChange: onChange,
			} );
		}

		if ( 'toggle' === control ) {
			return el( components.ToggleControl, {
				key: 'mwm-f-' + fieldKey,
				label: label,
				help: help,
				checked: !! ( null != current ? current : def.default ),
				onChange: onChange,
				__nextHasNoMarginBottom: true,
			} );
		}

		if ( 'color' === control ) {
			return el(
				'div',
				{ key: 'mwm-f-' + fieldKey, className: 'mwm-field-color' },
				el( 'label', { className: 'components-base-control__label', style: labelStyle }, label ),
				el( components.ColorPalette, {
					colors: BRAND_COLORS,
					value: null != current ? current : ( def.default || '' ),
					onChange: function ( v ) { onChange( v || '' ); },
				} )
			);
		}

		var Ctrl = 'textarea' === control ? components.TextareaControl : components.TextControl;
		return el( Ctrl, {
			key: 'mwm-f-' + fieldKey,
			label: label,
			help: help,
			value: null != current ? current : ( def.default || '' ),
			onChange: onChange,
		} );
	}

	/**
	 * Repeater: tarjetas plegables con sub-campos (def.item), añadir / quitar / subir / bajar.
	 */
	function renderRepeaterField( fieldKey, def, current, onChange, blockDirUrl ) {
		var items = Array.isArray( current ) ? current : ( def.default || [] );
		var itemSchema = def.item || {};
		var label = def.label || fieldKey;
		var titleKey = Object.keys( itemSchema ).filter( function ( k ) {
			var c = controlOf( itemSchema[ k ] || {} );
			return 'text' === c || 'textarea' === c;
		} )[ 0 ];

		function move( from, to ) {
			if ( to < 0 || to >= items.length ) {
				return;
			}
			var next = items.slice();
			var it = next.splice( from, 1 )[ 0 ];
			next.splice( to, 0, it );
			onChange( next );
		}

		var rows = items.map( function ( item, idx ) {
			var subFields = Object.keys( itemSchema ).map( function ( subKey ) {
				var subDef = itemSchema[ subKey ] || {};
				if ( ! subDef.control && ! subDef.label ) {
					return null; // Sub-campo técnico sin UI (p. ej. fallback de gallery-grid).
				}
				if ( ! isVisible( subDef, item ) ) {
					return null;
				}
				var subValue = item ? item[ subKey ] : undefined;
				var setSub = function ( v ) {
					var next = items.slice();
					var nextItem = Object.assign( {}, next[ idx ] );
					nextItem[ subKey ] = v;
					next[ idx ] = nextItem;
					onChange( next );
				};
				return renderField( fieldKey + '-' + idx + '-' + subKey, subDef, subValue, setSub, blockDirUrl );
			} );

			var title = ( item && titleKey && item[ titleKey ] ) ? String( item[ titleKey ] ) : ( __( 'Elemento', TD ) + ' ' + ( idx + 1 ) );

			return el(
				'details',
				{ key: 'mwm-item-' + fieldKey + '-' + idx, className: 'mwm-repeater-item' },
				el( 'summary', null, el( 'span', null, ( idx + 1 ) + '. ' + title.slice( 0, 48 ) ) ),
				el( 'div', { className: 'mwm-repeater-item__body' },
					subFields,
					el( 'div', { className: 'mwm-repeater-item__actions' },
						el( components.Button, { size: 'small', variant: 'tertiary', disabled: 0 === idx, onClick: function () { move( idx, idx - 1 ); } }, '↑' ),
						el( components.Button, { size: 'small', variant: 'tertiary', disabled: idx === items.length - 1, onClick: function () { move( idx, idx + 1 ); } }, '↓' ),
						el( components.Button, {
							size: 'small',
							variant: 'tertiary',
							onClick: function () {
								var next = items.slice();
								next.splice( idx + 1, 0, Object.assign( {}, items[ idx ] ) );
								onChange( next );
							},
						}, __( 'Duplicar', TD ) ),
						el( components.Button, {
							size: 'small',
							variant: 'link',
							isDestructive: true,
							onClick: function () {
								var next = items.slice();
								next.splice( idx, 1 );
								onChange( next );
							},
						}, __( 'Eliminar', TD ) )
					)
				)
			);
		} );

		return el(
			'div',
			{ key: 'mwm-f-' + fieldKey, className: 'mwm-field-repeater' },
			el( 'label', { className: 'components-base-control__label', style: labelStyle }, label ),
			def.help ? el( 'p', { className: 'components-base-control__help' }, def.help ) : null,
			rows,
			el( components.Button, {
				variant: 'secondary',
				onClick: function () {
					var blank = {};
					Object.keys( itemSchema ).forEach( function ( subKey ) {
						blank[ subKey ] = null;
					} );
					onChange( items.concat( [ blank ] ) );
				},
			}, __( 'Añadir', TD ) )
		);
	}

	/**
	 * Paneles del sidebar a partir de un esquema (attributes o metacampos).
	 */
	function buildPanels( schema, values, setValue, dirUrl, defaultPanel, skip ) {
		var groups = {};
		var order = [];
		Object.keys( schema ).forEach( function ( key ) {
			if ( skip && -1 !== skip.indexOf( key ) ) {
				return;
			}
			var def = schema[ key ] || {};
			if ( ! def.control && ! def.label ) {
				return; // Atributo técnico sin UI.
			}
			if ( ! isVisible( def, values ) ) {
				return;
			}
			var onChange = function ( v ) { setValue( key, v ); };
			var control = controlOf( def );
			var field = 'repeater' === control
				? renderRepeaterField( key, def, values[ key ], onChange, dirUrl )
				: renderField( key, def, values[ key ], onChange, dirUrl );
			if ( ! field ) {
				return;
			}
			var panel = def.panel || defaultPanel;
			if ( ! groups[ panel ] ) {
				groups[ panel ] = [];
				order.push( panel );
			}
			groups[ panel ].push( field );
		} );

		// El panel por defecto ("Contenido") siempre primero y abierto, aunque el primer attribute sea de diseño.
		var di = order.indexOf( defaultPanel );
		if ( di > 0 ) {
			order.splice( di, 1 );
			order.unshift( defaultPanel );
		}

		return order.map( function ( panel, i ) {
			return el( components.PanelBody, { key: 'mwm-p-' + panel, title: panel, initialOpen: 0 === i }, groups[ panel ] );
		} );
	}

	/**
	 * ID numérico del post que se edita (0 en el editor del sitio: allí el ID es "tema//plantilla").
	 */
	function currentPostId( select ) {
		var ed = select( 'core/editor' );
		var id = ed && ed.getCurrentPostId ? ed.getCurrentPostId() : 0;
		return /^\d+$/.test( String( id ) ) ? parseInt( id, 10 ) : 0;
	}

	/* ---------- 1. Bloques ---------- */
	list.forEach( function ( meta ) {
		if ( blocks.getBlockType( meta.name ) ) {
			return;
		}

		var attributes = meta.attributes || {};
		var hasFormId = Object.prototype.hasOwnProperty.call( attributes, 'formId' );
		var hasInner = !! meta.innerBlocks;

		var settings = {
			apiVersion: 3,
			title: meta.title,
			category: meta.category,
			icon: meta.icon || 'layout',
			description: meta.description || '',
			keywords: meta.keywords || [],
			attributes: attributes,
			supports: meta.supports || {},
			usesContext: meta.usesContext || [],
			edit: function ( props ) {
				var blockProps = blockEditor.useBlockProps( { className: 'mwm-editor-block' } );
				var editedId = data.useSelect( function ( select ) { return currentPostId( select ); }, [] );
				// En plantillas con Query Loop el contexto manda; si no, el post que se edita.
				var ctxId = props.context && /^\d+$/.test( String( props.context.postId ) ) ? parseInt( props.context.postId, 10 ) : 0;
				var postId = ctxId || editedId;

				var panels = buildPanels(
					attributes,
					props.attributes,
					function ( key, v ) {
						var o = {};
						o[ key ] = v;
						props.setAttributes( o );
					},
					meta.dirUrl,
					__( 'Contenido', TD ),
					RESERVED_ATTRS.concat( [ 'formId' ] )
				);

				if ( hasFormId ) {
					panels.push( el(
						components.PanelBody,
						{ key: 'mwm-cf7', title: __( 'Formulario', TD ), initialOpen: false },
						el( components.TextControl, {
							label: __( 'ID del formulario Contact Form 7', TD ),
							help: __( 'ID numérico o hash de Contact Form 7. Vacío o inexistente = el formulario por defecto del sitio; si tampoco existe, se muestra un aviso con el email de contacto.', TD ),
							value: props.attributes.formId || '',
							onChange: function ( value ) {
								props.setAttributes( { formId: value.replace( /[^A-Za-z0-9_-]/g, '' ) } );
							},
						} )
					) );
				}

				var inspector = panels.length ? el( blockEditor.InspectorControls, { key: 'mwm-inspector' }, panels ) : null;

				var preview = el( ServerSideRender, {
					key: 'mwm-ssr',
					block: meta.name,
					attributes: props.attributes,
					urlQueryArgs: postId ? { post_id: postId } : {},
					// POST: con repeaters largos (FAQ, equipo…) la URL GET supera el límite (414).
					httpMethod: 'POST',
					skipBlockSupportAttributes: true,
				} );

				if ( hasInner ) {
					return el( Fragment, null, inspector,
						el( 'div', blockProps,
							preview,
							// Zona editable alineada con el contenedor del front (1280px + gutter).
							el( 'div', { className: 'mwm-editor-inner mwm-container' },
								el( 'p', { className: 'mwm-editor-inner__label' }, __( 'Contenido del bloque', TD ) ),
								el( blockEditor.InnerBlocks, { templateLock: false } )
							)
						)
					);
				}

				return el( Fragment, null, inspector, el( 'div', blockProps, preview ) );
			},
			save: function () {
				return hasInner ? el( blockEditor.InnerBlocks.Content ) : null;
			},
		};
		if ( meta.parent ) {
			settings.parent = meta.parent;
		}

		blocks.registerBlockType( meta.name, settings );
	} );

	/* ---------- 2. Panel de metacampos de los CPT ---------- */
	if ( wp.plugins && ( wp.editor && wp.editor.PluginDocumentSettingPanel ) ) {
		var PluginDocumentSettingPanel = wp.editor.PluginDocumentSettingPanel;
		var useEntityProp = wp.coreData.useEntityProp;

		var MetaPanel = function () {
			var postType = data.useSelect( function ( select ) {
				return select( 'core/editor' ).getCurrentPostType();
			}, [] );
			var group = metaSchema[ postType ];
			var entity = useEntityProp( 'postType', postType || 'post', 'meta' );
			var metaValues = entity[ 0 ] || {};
			var setMeta = entity[ 1 ];

			if ( ! group ) {
				return null;
			}

			var fields = [];
			Object.keys( group.fields ).forEach( function ( key ) {
				var def = group.fields[ key ];
				var onChange = function ( v ) {
					var next = Object.assign( {}, metaValues );
					next[ key ] = v;
					setMeta( next );
				};
				var field = 'repeater' === controlOf( def )
					? renderRepeaterField( key, def, metaValues[ key ], onChange, '' )
					: renderField( key, def, metaValues[ key ], onChange, '' );
				if ( field ) {
					fields.push( field );
				}
			} );

			return el( PluginDocumentSettingPanel, {
				name: 'mwm-uca-meta',
				title: group.panel,
				className: 'mwm-uca-meta-panel',
				initialOpen: true,
			}, fields );
		};

		wp.plugins.registerPlugin( 'mwm-uca-meta', { render: MetaPanel } );
	}
} )( window.wp );

