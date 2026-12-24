<?php
/**
 * Mode maintenance.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Date de retour en ligne, dans le fuseau horaire du site.
 *
 * @return DateTimeImmutable|null
 */
function gh_maintenance_end() {
	$value = gh_mod( 'maintenance_fin' );
	$date  = $value ? date_create_immutable( $value, wp_timezone() ) : false;
	return $date ? $date : null;
}

/**
 * Remplace le site par la page de maintenance pour les visiteurs.
 */
function gh_maintenance_redirect() {
	if ( ! gh_mod( 'maintenance_active' ) || is_robots() || is_favicon() ) {
		return;
	}
	// En aperçu dans l'outil de personnalisation, la page de maintenance reste visible.
	if ( current_user_can( 'edit_posts' ) && ! is_customize_preview() ) {
		return;
	}

	$end = gh_maintenance_end();
	status_header( 503 );
	nocache_headers();
	if ( $end && $end->getTimestamp() > time() ) {
		header( 'Retry-After: ' . ( $end->getTimestamp() - time() ) );
	}

	add_filter(
		'pre_get_document_title',
		function () {
			return wp_strip_all_tags( gh_mod( 'maintenance_titre' ) ) . ' – ' . get_bloginfo( 'name' );
		}
	);
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	add_action(
		'wp_enqueue_scripts',
		function () {
			wp_enqueue_script( 'gh-maintenance', get_template_directory_uri() . '/assets/js/maintenance.js', array(), GH_VERSION, true );
		}
	);

	get_template_part( 'template-parts/maintenance' );
	exit;
}
add_action( 'template_redirect', 'gh_maintenance_redirect', 0 );

/**
 * Rappelle dans la barre d'administration que le mode maintenance est actif.
 *
 * @param WP_Admin_Bar $bar Barre d'administration.
 */
function gh_maintenance_notice( $bar ) {
	if ( gh_mod( 'maintenance_active' ) && current_user_can( 'edit_theme_options' ) ) {
		$bar->add_node(
			array(
				'id'    => 'gh-maintenance',
				'title' => __( 'Mode maintenance actif', 'golden-hornets' ),
				'href'  => admin_url( 'customize.php?autofocus[section]=gh_maintenance' ),
			)
		);
	}
}
add_action( 'admin_bar_menu', 'gh_maintenance_notice', 100 );
