<?php
/**
 * Résultats de recherche.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/liste',
	null,
	array(
		/* translators: %s : termes recherchés. */
		'titre' => esc_html( sprintf( __( 'Recherche : %s', 'golden-hornets' ), get_search_query( false ) ) ),
	)
);
get_footer();
