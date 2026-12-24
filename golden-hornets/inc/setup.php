<?php
/**
 * Fonctionnalités prises en charge par le thème.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare les fonctionnalités, menus et formats d'image.
 */
function gh_setup() {
	load_theme_textdomain( 'golden-hornets', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 202,
			'width'       => 202,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/blocks.css', 'assets/css/editor.css' ) );

	// Les pages ont un extrait : il sert de texte d'introduction dans le bandeau.
	add_post_type_support( 'page', 'excerpt' );

	register_nav_menus(
		array(
			'principal' => __( 'Menu principal (en-tête)', 'golden-hornets' ),
			'pied-1'    => __( 'Pied de page, colonne 1', 'golden-hornets' ),
			'pied-2'    => __( 'Pied de page, colonne 2', 'golden-hornets' ),
		)
	);

	add_image_size( 'gh-carte', 720, 752, true );
	add_image_size( 'gh-bandeau', 1000, 1000, true );
	add_image_size( 'gh-galerie', 1088, 700, true );
}
add_action( 'after_setup_theme', 'gh_setup' );

/**
 * Largeur de contenu de référence pour les contenus embarqués.
 */
function gh_content_width() {
	$GLOBALS['content_width'] = 1120;
}
add_action( 'after_setup_theme', 'gh_content_width', 0 );

/**
 * Champ « Sur-titre » du bandeau, modifiable dans la barre latérale de l'éditeur.
 */
function gh_register_meta() {
	foreach ( array( 'page', 'gh_galerie' ) as $type ) {
		register_post_meta(
			$type,
			'gh_surtitre',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function ( $allowed, $key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'gh_register_meta', 20 );

/**
 * Nombre d'articles par page dans les listes d'actualités.
 *
 * @param WP_Query $query Requête en cours.
 */
function gh_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() || $query->is_search() ) {
		$query->set( 'posts_per_page', max( 1, (int) gh_mod( 'articles_par_page' ) ) );
	}
}
add_action( 'pre_get_posts', 'gh_posts_per_page' );

/**
 * Classes ajoutées à la balise body.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function gh_body_class( $classes ) {
	if ( is_page() && gh_page_has_hero() ) {
		$classes[] = 'avec-bandeau';
	}
	return $classes;
}
add_filter( 'body_class', 'gh_body_class' );

/**
 * Longueur et fin des extraits automatiques.
 */
add_filter(
	'excerpt_length',
	function () {
		return 40;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);
