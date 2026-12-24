<?php
/**
 * Réglages du thème : Apparence > Personnaliser > Golden Hornets.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Description de tous les réglages.
 *
 * @return array
 */
function gh_settings() {
	$sections = array(
		'gh_bandeau'     => array(
			'title'  => __( 'Barre d’information', 'golden-hornets' ),
			'fields' => array(
				'topbar_active'     => array( 'checkbox', __( 'Afficher la barre', 'golden-hornets' ), true ),
				'topbar_texte'      => array( 'text', __( 'Message', 'golden-hornets' ), '' ),
				'topbar_lien_texte' => array( 'text', __( 'Texte du lien', 'golden-hornets' ), '' ),
				'topbar_lien_url'   => array( 'url', __( 'Adresse du lien', 'golden-hornets' ), '' ),
			),
		),
		'gh_entete'      => array(
			'title'  => __( 'En-tête', 'golden-hornets' ),
			'fields' => array(
				'cta_texte'  => array( 'text', __( 'Texte du bouton', 'golden-hornets' ), __( 'Nous rejoindre', 'golden-hornets' ) ),
				'cta_url'    => array( 'url', __( 'Adresse du bouton', 'golden-hornets' ), '', __( 'Le bouton s’affiche dès que l’adresse est renseignée.', 'golden-hornets' ) ),
				'compte_url' => array( 'url', __( 'Adresse de l’espace membre', 'golden-hornets' ), '', __( 'L’icône s’affiche dès que l’adresse est renseignée.', 'golden-hornets' ) ),
				'panier_url' => array( 'url', __( 'Adresse du panier', 'golden-hornets' ), '', __( 'L’icône s’affiche dès que l’adresse est renseignée.', 'golden-hornets' ) ),
			),
		),
		'gh_social'      => array(
			'title'  => __( 'Réseaux sociaux', 'golden-hornets' ),
			'fields' => array(),
		),
		'gh_pied'        => array(
			'title'  => __( 'Pied de page', 'golden-hornets' ),
			'fields' => array(
				'contact_email' => array( 'email', __( 'Adresse e-mail', 'golden-hornets' ), '' ),
				'copyright_nom' => array( 'text', __( 'Nom affiché après ©', 'golden-hornets' ), '', __( 'Par défaut : le titre du site. L’année est automatique.', 'golden-hornets' ) ),
			),
		),
		'gh_listes'      => array(
			'title'  => __( 'Actualités et galeries', 'golden-hornets' ),
			'fields' => array(
				'articles_par_page' => array( 'number', __( 'Articles par page', 'golden-hornets' ), 12 ),
				'partage_active'    => array( 'checkbox', __( 'Afficher les boutons de partage sur les articles', 'golden-hornets' ), true ),
				'galeries_titre'    => array( 'text', __( 'Titre de la page des galeries', 'golden-hornets' ), __( 'Les galeries', 'golden-hornets' ) ),
				'galeries_intro'    => array( 'textarea', __( 'Introduction de la page des galeries', 'golden-hornets' ), '' ),
				'galeries_par_page' => array( 'number', __( 'Galeries par page', 'golden-hornets' ), 12 ),
				'photos_par_page'   => array( 'number', __( 'Photos par page dans une galerie', 'golden-hornets' ), 24 ),
			),
		),
		'gh_maintenance' => array(
			'title'       => __( 'Mode maintenance', 'golden-hornets' ),
			'description' => __( 'Les visiteurs voient la page de maintenance. Les personnes connectées qui peuvent modifier des contenus voient le site normalement.', 'golden-hornets' ),
			'fields'      => array(
				'maintenance_active'     => array( 'checkbox', __( 'Activer le mode maintenance', 'golden-hornets' ), false ),
				'maintenance_image'      => array( 'image', __( 'Illustration', 'golden-hornets' ), '' ),
				'maintenance_titre'      => array( 'text', __( 'Titre', 'golden-hornets' ), __( 'Nous sommes en maintenance', 'golden-hornets' ) ),
				'maintenance_texte'      => array( 'textarea', __( 'Texte', 'golden-hornets' ), __( 'Retrouvez notre site en ligne dans :', 'golden-hornets' ) ),
				'maintenance_fin'        => array( 'datetime', __( 'Date de retour en ligne', 'golden-hornets' ), '', __( 'Affiche le compte à rebours. Le mode maintenance reste actif jusqu’à ce que vous le désactiviez.', 'golden-hornets' ) ),
				'maintenance_formulaire' => array( 'text', __( 'Code court du formulaire « Me notifier »', 'golden-hornets' ), '', __( 'Collez ici le code court fourni par votre extension de newsletter.', 'golden-hornets' ) ),
			),
		),
	);

	foreach ( gh_social_networks() as $key => $label ) {
		$sections['gh_social']['fields'][ 'social_' . $key ] = array( 'url', $label, '' );
	}

	return $sections;
}

/**
 * Lit un réglage du thème, avec sa valeur par défaut.
 *
 * @param string $key Nom du réglage.
 * @return mixed
 */
function gh_mod( $key ) {
	static $defaults = null;
	if ( null === $defaults || ! did_action( 'init' ) ) {
		$defaults = array();
		foreach ( gh_settings() as $section ) {
			foreach ( $section['fields'] as $name => $field ) {
				$defaults[ $name ] = $field[2];
			}
		}
	}
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Enregistre les réglages dans l'outil de personnalisation.
 *
 * @param WP_Customize_Manager $wp_customize Gestionnaire.
 */
function gh_customize_register( $wp_customize ) {
	$sanitizers = array(
		'checkbox' => 'rest_sanitize_boolean',
		'text'     => 'sanitize_text_field',
		'textarea' => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'number'   => 'absint',
		'image'    => 'absint',
		'datetime' => 'gh_sanitize_datetime',
	);

	$wp_customize->add_panel(
		'gh',
		array(
			'title'    => __( 'Golden Hornets', 'golden-hornets' ),
			'priority' => 20,
		)
	);

	foreach ( gh_settings() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'panel'       => 'gh',
				'title'       => $section['title'],
				'description' => $section['description'] ?? '',
			)
		);

		foreach ( $section['fields'] as $id => $field ) {
			$type = $field[0];
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $field[2],
					'sanitize_callback' => $sanitizers[ $type ],
				)
			);

			$args = array(
				'section'     => $section_id,
				'label'       => $field[1],
				'description' => $field[3] ?? '',
			);

			if ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, $args + array( 'mime_type' => 'image' ) ) );
				continue;
			}

			$args['type'] = 'datetime' === $type ? 'datetime-local' : $type;
			if ( 'number' === $type ) {
				$args['input_attrs'] = array(
					'min' => 1,
					'max' => 100,
				);
			}
			$wp_customize->add_control( $id, $args );
		}
	}
}
add_action( 'customize_register', 'gh_customize_register' );

/**
 * Valide une date au format du champ datetime-local.
 *
 * @param string $value Valeur saisie.
 * @return string
 */
function gh_sanitize_datetime( $value ) {
	return preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/', (string) $value ) ? substr( $value, 0, 16 ) : '';
}
