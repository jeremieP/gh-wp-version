<?php
/**
 * Gutenberg : blocs du thème, styles de blocs et compositions.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enregistre les blocs « Actualités » et « Galeries ».
 */
function gh_register_blocks() {
	register_block_type( get_template_directory() . '/blocks/actualites' );
	register_block_type( get_template_directory() . '/blocks/galeries' );
}
add_action( 'init', 'gh_register_blocks' );

/**
 * Enregistre les styles proposés dans la barre latérale de chaque bloc.
 */
function gh_register_block_styles() {
	$styles = array(
		'core/paragraph' => array( 'sur-titre' => __( 'Sur-titre', 'golden-hornets' ) ),
		'core/group'     => array(
			'carte'         => __( 'Carte', 'golden-hornets' ),
			'carte-claire'  => __( 'Carte claire', 'golden-hornets' ),
			'carte-contour' => __( 'Carte contour', 'golden-hornets' ),
			'carte-image'   => __( 'Carte avec image', 'golden-hornets' ),
		),
		'core/list'      => array(
			'coches-rondes' => __( 'Coches jaunes', 'golden-hornets' ),
			'coches'        => __( 'Coches violettes', 'golden-hornets' ),
		),
		'core/media-text' => array( 'carte' => __( 'Carte', 'golden-hornets' ) ),
		'core/details'   => array( 'simple' => __( 'Sans cadre', 'golden-hornets' ) ),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'gh_register_block_styles' );

/**
 * Catégorie des compositions du thème. Les fichiers du dossier patterns/ sont chargés par WordPress.
 */
function gh_register_pattern_category() {
	register_block_pattern_category( 'golden-hornets', array( 'label' => __( 'Golden Hornets', 'golden-hornets' ) ) );
}
add_action( 'init', 'gh_register_pattern_category' );

/**
 * Affiche une grille de cartes d'articles.
 *
 * @param WP_Query $query Requête.
 * @param string   $level Niveau de titre des cartes.
 */
function gh_post_cards( $query, $level = 'h3' ) {
	echo '<div class="gh-cartes">';
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/carte-article', null, array( 'niveau' => $level ) );
	}
	echo '</div>';
	wp_reset_postdata();
}
