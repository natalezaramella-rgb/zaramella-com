/* Zaramella Core — registrazione dei blocchi nell'editor.
 * Ogni blocco e' descritto in PHP (zc_block_definitions): qui si costruiscono
 * i pannelli laterali dai campi e si mostra l'anteprima resa dal server. */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! window.ZC_BLOCKS ) { return; }
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var C = wp.components;
	var BE = wp.blockEditor;
	var SSR = wp.serverSideRender;
	var defs = window.ZC_BLOCKS.blocks || {};

	function optionsOf( field ) {
		var out = [];
		var opts = field.options || {};
		Object.keys( opts ).forEach( function ( k ) { out.push( { value: k, label: opts[ k ] } ); } );
		return out;
	}

	function control( key, field, value, onChange ) {
		var props = { key: key, label: field.label, __nextHasNoMarginBottom: true };
		switch ( field.type ) {
			case 'textarea':
				return el( C.TextareaControl, Object.assign( props, { value: value || '', onChange: onChange } ) );
			case 'number':
				return el( C.TextControl, Object.assign( props, { type: 'number', value: String( value === undefined || value === null ? '' : value ), onChange: function ( v ) { onChange( parseFloat( v ) || 0 ); } } ) );
			case 'toggle':
				return el( C.ToggleControl, Object.assign( props, { checked: !! value, onChange: onChange } ) );
			case 'select':
				return el( C.SelectControl, Object.assign( props, { value: value || '', options: optionsOf( field ), onChange: onChange } ) );
			default:
				return el( C.TextControl, Object.assign( props, { value: value || '', onChange: onChange } ) );
		}
	}

	function listControl( key, field, value, onChange ) {
		var items = Array.isArray( value ) ? value : [];
		function update( index, sub, v ) {
			var next = items.map( function ( it ) { return Object.assign( {}, it ); } );
			next[ index ][ sub ] = v;
			onChange( next );
		}
		function move( index, delta ) {
			var target = index + delta;
			if ( target < 0 || target >= items.length ) { return; }
			var next = items.slice();
			var tmp = next[ index ];
			next[ index ] = next[ target ];
			next[ target ] = tmp;
			onChange( next );
		}
		function remove( index ) {
			onChange( items.filter( function ( _, i ) { return i !== index; } ) );
		}
		function add() {
			var blank = {};
			Object.keys( field.fields ).forEach( function ( k ) { blank[ k ] = field.fields[ k ][ 'default' ]; } );
			onChange( items.concat( [ blank ] ) );
		}
		var panels = items.map( function ( item, index ) {
			var title = ( field.item || 'Voce' ) + ' ' + ( index + 1 ) + ( item.title ? ' · ' + item.title : '' );
			return el( C.PanelBody, { key: key + index, title: title, initialOpen: false },
				Object.keys( field.fields ).map( function ( sub ) {
					return control( sub, field.fields[ sub ], item[ sub ], function ( v ) { update( index, sub, v ); } );
				} ),
				el( 'div', { style: { display: 'flex', gap: '8px', marginTop: '12px' } },
					el( C.Button, { variant: 'secondary', size: 'small', disabled: index === 0, onClick: function () { move( index, -1 ); } }, 'Su' ),
					el( C.Button, { variant: 'secondary', size: 'small', disabled: index === items.length - 1, onClick: function () { move( index, 1 ); } }, 'Giù' ),
					el( C.Button, { variant: 'secondary', size: 'small', isDestructive: true, onClick: function () { remove( index ); } }, 'Elimina' )
				)
			);
		} );
		panels.push( el( C.PanelBody, { key: key + 'add', title: field.label, initialOpen: true },
			el( C.Button, { variant: 'primary', onClick: add }, 'Aggiungi ' + ( field.item || 'voce' ).toLowerCase() )
		) );
		return panels;
	}

	Object.keys( defs ).forEach( function ( slug ) {
		var def = defs[ slug ];
		var name = 'zaramella/' + slug;
		var fields = def.fields || {};
		var keys = Object.keys( fields );

		wp.blocks.registerBlockType( name, {
			apiVersion: 3,
			title: def.title,
			description: def.description,
			category: 'zaramella',
			icon: def.dashicon || 'block-default',
			supports: { html: false, anchor: true, customClassName: true },
			edit: function ( props ) {
				var simple = [];
				var lists = [];
				keys.forEach( function ( key ) {
					var field = fields[ key ];
					var set = function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); };
					if ( 'list' === field.type ) {
						lists = lists.concat( listControl( key, field, props.attributes[ key ], set ) );
					} else {
						simple.push( control( key, field, props.attributes[ key ], set ) );
					}
				} );
				var inspector = [];
				if ( simple.length ) {
					inspector.push( el( C.PanelBody, { key: 'main', title: 'Impostazioni', initialOpen: true },
						simple.map( function ( c, i ) { return el( 'div', { key: i, style: { marginBottom: '16px' } }, c ); } )
					) );
				}
				inspector = inspector.concat( lists );
				return el( Fragment, null,
					el( BE.InspectorControls, null, inspector ),
					el( 'div', BE.useBlockProps( { className: 'zc-block-preview' } ),
						el( C.Disabled, null, el( SSR, { block: name, attributes: props.attributes, skipBlockSupportAttributes: true } ) )
					)
				);
			},
			save: function () { return null; }
		} );
	} );
} )( window.wp );
