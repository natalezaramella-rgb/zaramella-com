/* Zaramella Core — pannello "Scheda prodotto" e "SEO" nell'editor delle pagine. */
( function ( wp ) {
	if ( ! wp || ! wp.plugins || ! wp.element ) { return; }
	var el = wp.element.createElement;
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	if ( ! Panel ) { return; }
	var C = wp.components;
	var useEntityProp = wp.coreData.useEntityProp;
	var useSelect = wp.data.useSelect;
	var icons = ( window.ZC_PRODUCT && window.ZC_PRODUCT.icons ) || [];

	function Fields() {
		var postType = useSelect( function ( select ) { return select( 'core/editor' ).getCurrentPostType(); }, [] );
		var entity = useEntityProp( 'postType', postType || 'page', 'meta' );
		var meta = entity[ 0 ] || {};
		var setMeta = entity[ 1 ];
		if ( 'page' !== postType ) { return null; }
		function set( key, value ) {
			var next = {};
			next[ key ] = value;
			setMeta( Object.assign( {}, meta, next ) );
		}
		var on = !! meta.zc_prod_enabled;
		var product = [
			el( C.ToggleControl, { key: 'en', label: 'Questa pagina è un prodotto', help: 'Se attivo, la pagina compare negli elenchi dei prodotti.', checked: on, onChange: function ( v ) { set( 'zc_prod_enabled', v ); } } )
		];
		if ( on ) {
			product.push(
				el( C.TextControl, { key: 'name', label: 'Nome breve', help: 'Vuoto: si usa il titolo della pagina.', value: meta.zc_prod_name || '', onChange: function ( v ) { set( 'zc_prod_name', v ); } } ),
				el( C.TextControl, { key: 'label', label: 'Etichetta', help: 'Per esempio: Android · Magazzino', value: meta.zc_prod_label || '', onChange: function ( v ) { set( 'zc_prod_label', v ); } } ),
				el( C.TextareaControl, { key: 'text', label: 'Descrizione breve', value: meta.zc_prod_text || '', onChange: function ( v ) { set( 'zc_prod_text', v ); } } ),
				el( C.SelectControl, { key: 'icon', label: 'Icona', value: meta.zc_prod_icon || '', options: [ { label: '— nessuna —', value: '' } ].concat( icons.map( function ( n ) { return { label: n, value: n }; } ) ), onChange: function ( v ) { set( 'zc_prod_icon', v ); } } ),
				el( C.ToggleControl, { key: 'home', label: 'In evidenza in home', checked: !! meta.zc_prod_home, onChange: function ( v ) { set( 'zc_prod_home', v ); } } ),
				el( C.TextControl, { key: 'order', label: 'Ordine', type: 'number', help: 'I numeri più bassi vengono prima.', value: String( meta.zc_prod_order || 0 ), onChange: function ( v ) { set( 'zc_prod_order', parseInt( v, 10 ) || 0 ); } } )
			);
		}
		return el( wp.element.Fragment, null,
			el( Panel, { name: 'zc-product', title: 'Scheda prodotto' }, product ),
			el( Panel, { name: 'zc-seo', title: 'SEO' },
				el( C.TextControl, { label: 'Titolo per i motori di ricerca', help: 'Vuoto: titolo della pagina.', value: meta.zs_seo_title || '', onChange: function ( v ) { set( 'zs_seo_title', v ); } } ),
				el( C.TextareaControl, { label: 'Descrizione', help: 'Vuoto: si usa il riassunto della pagina.', value: meta.zs_seo_description || '', onChange: function ( v ) { set( 'zs_seo_description', v ); } } )
			)
		);
	}

	wp.plugins.registerPlugin( 'zaramella-core-panels', { render: Fields } );
} )( window.wp );
