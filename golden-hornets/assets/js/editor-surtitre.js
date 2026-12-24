/**
 * Panneau « Bandeau » de la barre latérale : champ Sur-titre.
 */
( function ( wp ) {
	const { createElement: el } = wp.element;
	const { __ } = wp.i18n;
	const { TextControl } = wp.components;
	const { useSelect, useDispatch } = wp.data;

	function Panel() {
		const { type, meta } = useSelect( ( select ) => {
			const editor = select( 'core/editor' );
			return {
				type: editor.getCurrentPostType(),
				meta: editor.getEditedPostAttribute( 'meta' ),
			};
		}, [] );
		const { editPost } = useDispatch( 'core/editor' );

		if ( ! [ 'page', 'gh_galerie' ].includes( type ) || ! meta ) {
			return null;
		}
		return el(
			wp.editor.PluginDocumentSettingPanel,
			{ name: 'gh-bandeau', title: __( 'Bandeau', 'golden-hornets' ) },
			el( TextControl, {
				label: __( 'Sur-titre', 'golden-hornets' ),
				help:
					type === 'page'
						? __( 'Affiché en jaune au-dessus du titre. Vide : titre de la page parente. L’introduction du bandeau est l’extrait, son image est l’image mise en avant.', 'golden-hornets' )
						: __( 'Affiché en jaune au-dessus du titre.', 'golden-hornets' ),
				value: meta.gh_surtitre || '',
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: ( value ) => editPost( { meta: { gh_surtitre: value } } ),
			} )
		);
	}

	wp.plugins.registerPlugin( 'gh-bandeau', { render: Panel } );
} )( window.wp );
