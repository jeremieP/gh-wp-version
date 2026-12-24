<?php
/**
 * Liste des actualités, et modèle de secours.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/liste',
	null,
	array(
		'titre'  => gh_blog_title(),
		'filtre' => true,
	)
);
get_footer();
