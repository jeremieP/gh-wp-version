<?php
/**
 * Archives : catégories, étiquettes, auteurs, dates.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/liste',
	null,
	array(
		'titre'       => is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : get_the_archive_title(),
		'description' => get_the_archive_description(),
		'filtre'      => is_category(),
		'categorie'   => is_category() ? get_queried_object_id() : 0,
	)
);
get_footer();
