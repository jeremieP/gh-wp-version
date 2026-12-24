/**
 * Extensions de l'éditeur : icônes sur les boutons et titres, blocs « Actualités » et « Dernières galeries ».
 */
( function ( wp ) {
	const { createElement: el, Fragment } = wp.element;
	const { __ } = wp.i18n;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, RangeControl, ToggleControl, TextControl, Disabled } = wp.components;
	const { useSelect } = wp.data;
	const ServerSideRender = wp.serverSideRender;

	/* ---------- Icônes ---------- */

	const icons = [
		{ value: '', label: __( 'Aucune', 'golden-hornets' ) },
		{ value: 'arrow', label: __( 'Flèche', 'golden-hornets' ) },
		{ value: 'external', label: __( 'Lien externe', 'golden-hornets' ) },
		{ value: 'heart', label: __( 'Cœur', 'golden-hornets' ) },
		{ value: 'users', label: __( 'Membres', 'golden-hornets' ) },
		{ value: 'user', label: __( 'Personne', 'golden-hornets' ) },
		{ value: 'mail', label: __( 'Enveloppe', 'golden-hornets' ) },
		{ value: 'calendar', label: __( 'Calendrier', 'golden-hornets' ) },
		{ value: 'download', label: __( 'Téléchargement', 'golden-hornets' ) },
		{ value: 'megaphone', label: __( 'Mégaphone', 'golden-hornets' ) },
		{ value: 'star', label: __( 'Étoile', 'golden-hornets' ) },
		{ value: 'image', label: __( 'Image', 'golden-hornets' ) },
		{ value: 'chat', label: __( 'Message', 'golden-hornets' ) },
	];
	const pattern = /(?:^|\s)gh-icone-([a-z]+)(?=\s|$)/;

	const withIcon = wp.compose.createHigherOrderComponent(
		( BlockEdit ) => ( props ) => {
			if ( ! [ 'core/button', 'core/heading' ].includes( props.name ) || ! props.isSelected ) {
				return el( BlockEdit, props );
			}
			const className = props.attributes.className || '';
			return el(
				Fragment,
				null,
				el( BlockEdit, props ),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Icône', 'golden-hornets' ) },
						el( SelectControl, {
							label: __( 'Icône affichée', 'golden-hornets' ),
							value: className.match( pattern )?.[ 1 ] || '',
							options: icons,
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( icon ) => {
								const base = className.replace( pattern, '' ).trim();
								props.setAttributes( { className: ( base + ( icon ? ' gh-icone-' + icon : '' ) ).trim() || undefined } );
							},
						} )
					)
				)
			);
		},
		'ghWithIcon'
	);
	wp.hooks.addFilter( 'editor.BlockEdit', 'golden-hornets/icone', withIcon );

	/* ---------- Blocs dynamiques ---------- */

	function preview( name, attributes ) {
		return el( Disabled, { className: 'gh-apercu' }, el( ServerSideRender, { block: name, attributes } ) );
	}

	wp.blocks.registerBlockType( 'golden-hornets/actualites', {
		edit: function Edit( { attributes, setAttributes } ) {
			const categories = useSelect(
				( select ) => select( 'core' ).getEntityRecords( 'taxonomy', 'category', { per_page: 100 } ) || [],
				[]
			);
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Réglages', 'golden-hornets' ) },
						el( RangeControl, {
							label: __( 'Nombre d’articles', 'golden-hornets' ),
							min: 1,
							max: 12,
							value: attributes.nombre,
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( nombre ) => setAttributes( { nombre } ),
						} ),
						el( SelectControl, {
							label: __( 'Catégorie', 'golden-hornets' ),
							value: attributes.categorie,
							options: [ { value: 0, label: __( 'Toutes', 'golden-hornets' ) } ].concat(
								categories.map( ( category ) => ( { value: category.id, label: category.name } ) )
							),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( value ) => setAttributes( { categorie: Number( value ) } ),
						} ),
						el( ToggleControl, {
							label: __( 'Afficher le filtre par catégories', 'golden-hornets' ),
							checked: attributes.filtre,
							__nextHasNoMarginBottom: true,
							onChange: ( filtre ) => setAttributes( { filtre } ),
						} ),
						el( TextControl, {
							label: __( 'Texte du bouton (vide pour le masquer)', 'golden-hornets' ),
							value: attributes.bouton,
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( bouton ) => setAttributes( { bouton } ),
						} )
					)
				),
				preview( 'golden-hornets/actualites', attributes )
			);
		},
		save: () => null,
	} );

	wp.blocks.registerBlockType( 'golden-hornets/galeries', {
		edit: function Edit( { attributes, setAttributes } ) {
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Réglages', 'golden-hornets' ) },
						el( RangeControl, {
							label: __( 'Nombre de galeries', 'golden-hornets' ),
							min: 1,
							max: 12,
							value: attributes.nombre,
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( nombre ) => setAttributes( { nombre } ),
						} ),
						el( TextControl, {
							label: __( 'Texte du bouton (vide pour le masquer)', 'golden-hornets' ),
							value: attributes.bouton,
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							onChange: ( bouton ) => setAttributes( { bouton } ),
						} )
					)
				),
				preview( 'golden-hornets/galeries', attributes )
			);
		},
		save: () => null,
	} );
} )( window.wp );
