<?php
/**
 * Feuilles de style et scripts.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Styles et scripts du site public.
 */
function gh_enqueue_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'gh-blocks', $uri . '/assets/css/blocks.css', array(), GH_VERSION );
	wp_enqueue_style( 'gh-main', $uri . '/assets/css/main.css', array( 'gh-blocks' ), GH_VERSION );

	wp_enqueue_script(
		'gh-navigation',
		$uri . '/assets/js/navigation.js',
		array(),
		GH_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() ) {
		gh_enqueue_lightbox();
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'gh_enqueue_assets' );

/**
 * Charge la visionneuse d'images.
 */
function gh_enqueue_lightbox() {
	wp_enqueue_script(
		'gh-visionneuse',
		get_template_directory_uri() . '/assets/js/visionneuse.js',
		array(),
		GH_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'gh-visionneuse',
		'ghVisionneuse',
		array(
			'titre'     => __( 'Visionneuse de photos', 'golden-hornets' ),
			'fermer'    => __( 'Fermer', 'golden-hornets' ),
			'precedent' => __( 'Photo précédente', 'golden-hornets' ),
			'suivant'   => __( 'Photo suivante', 'golden-hornets' ),
			'ouvrir'    => __( 'Agrandir la photo', 'golden-hornets' ),
		)
	);
}

/**
 * Extensions de l'éditeur : icônes, sur-titre, blocs du thème.
 */
function gh_enqueue_editor_assets() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	wp_enqueue_script(
		'gh-editor',
		get_template_directory_uri() . '/assets/js/editor.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-core-data', 'wp-data', 'wp-element', 'wp-hooks', 'wp-i18n', 'wp-server-side-render' ),
		GH_VERSION,
		true
	);

	// Le panneau « Sur-titre » n'existe que dans l'éditeur de contenus.
	if ( $screen && 'post' === $screen->base ) {
		wp_enqueue_script(
			'gh-editor-surtitre',
			get_template_directory_uri() . '/assets/js/editor-surtitre.js',
			array( 'wp-plugins', 'wp-editor', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n' ),
			GH_VERSION,
			true
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'gh_enqueue_editor_assets' );

/**
 * Précharge la police principale.
 *
 * @param array $resources Ressources à précharger.
 * @return array
 */
function gh_preload_font( $resources ) {
	$resources[] = array(
		'href'        => get_theme_file_uri( 'assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2' ),
		'as'          => 'font',
		'type'        => 'font/woff2',
		'crossorigin' => 'anonymous',
	);
	return $resources;
}
add_filter( 'wp_preload_resources', 'gh_preload_font' );
