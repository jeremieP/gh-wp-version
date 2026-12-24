<?php
/**
 * Menus de navigation.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ajoute un bouton d'ouverture à côté des entrées du menu principal qui ont un sous-menu.
 *
 * @param string   $output Code HTML de l'entrée.
 * @param WP_Post  $item   Entrée de menu.
 * @param int      $depth  Niveau.
 * @param stdClass $args   Arguments de wp_nav_menu().
 * @return string
 */
function gh_menu_toggle( $output, $item, $depth, $args ) {
	if ( 'principal' !== ( $args->theme_location ?? '' ) || 0 !== $depth || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $output;
	}
	return $output . sprintf(
		'<button class="gh-menu__bascule" type="button" aria-expanded="false" aria-label="%s">%s</button>',
		/* translators: %s : intitulé de l'entrée de menu. */
		esc_attr( sprintf( __( 'Sous-menu %s', 'golden-hornets' ), wp_strip_all_tags( $item->title ) ) ),
		gh_icon( 'chevron-down', 20 )
	);
}
add_filter( 'walker_nav_menu_start_el', 'gh_menu_toggle', 10, 4 );

/**
 * Signale les rubriques parentes : « Actualités » sur un article, « Galeries » sur une galerie.
 *
 * @param string[] $classes Classes de l'entrée.
 * @param WP_Post  $item    Entrée de menu.
 * @return string[]
 */
function gh_menu_classes( $classes, $item ) {
	$is_archive = 'post_type_archive' === $item->type && 'gh_galerie' === $item->object;
	if ( $is_archive && is_singular( 'gh_galerie' ) ) {
		$classes[] = 'current-menu-ancestor';
	}
	// WordPress marque à tort la page des articles comme parente des galeries.
	if ( ( is_singular( 'gh_galerie' ) || is_post_type_archive( 'gh_galerie' ) ) && (int) get_option( 'page_for_posts' ) === (int) $item->object_id && 'page' === $item->object ) {
		$classes = array_diff( $classes, array( 'current_page_parent' ) );
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'gh_menu_classes', 10, 2 );

/**
 * Affiche une colonne de menu du pied de page. Le titre est le nom donné au menu.
 *
 * @param string $location Emplacement.
 */
function gh_footer_menu( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	$name = wp_get_nav_menu_name( $location );
	printf( '<nav class="gh-pied__menu" aria-label="%1$s"><h2 class="gh-pied__titre">%2$s</h2>', esc_attr( $name ), esc_html( $name ) );
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'menu_class'     => 'gh-pied__liste',
		)
	);
	echo '</nav>';
}
