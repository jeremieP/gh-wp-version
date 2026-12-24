<?php
/**
 * Thème Golden Hornets.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

define( 'GH_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/assets.php';
require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/menus.php';
require get_template_directory() . '/inc/blocks.php';
require get_template_directory() . '/inc/galeries.php';
require get_template_directory() . '/inc/maintenance.php';
