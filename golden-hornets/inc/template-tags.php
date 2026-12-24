<?php
/**
 * Fonctions d'affichage.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Indique si la page affiche le bandeau (titre, introduction, image).
 *
 * La page d'accueil et le modèle « Pleine page » commencent directement par leur contenu.
 *
 * @return bool
 */
function gh_page_has_hero() {
	return ! is_front_page() && ! is_page_template( 'page-templates/pleine-page.php' );
}

/**
 * Affiche le logo, ou le nom du site si aucun logo n'est défini.
 */
function gh_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf( '<a class="gh-logo-texte" href="%s" rel="home">%s</a>', esc_url( home_url( '/' ) ), esc_html( get_bloginfo( 'name' ) ) );
}

/**
 * Adresse de la page des actualités.
 *
 * @return string
 */
function gh_blog_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page && 'page' === get_option( 'show_on_front' ) ? get_permalink( $page ) : home_url( '/' );
}

/**
 * Titre de la page des actualités.
 *
 * @return string
 */
function gh_blog_title() {
	$page = (int) get_option( 'page_for_posts' );
	return $page && 'page' === get_option( 'show_on_front' ) ? get_the_title( $page ) : __( 'Les actualités', 'golden-hornets' );
}

/**
 * Fil d'Ariane.
 */
function gh_breadcrumb() {
	$items = array( array( __( 'Page d’accueil', 'golden-hornets' ), home_url( '/' ) ) );

	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
	} elseif ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
		$items[] = array( gh_blog_title(), gh_blog_url() );
	}
	$items[] = array( get_the_title(), '' );

	echo '<nav class="gh-ariane" aria-label="' . esc_attr__( 'Fil d’Ariane', 'golden-hornets' ) . '"><ol>';
	foreach ( $items as $item ) {
		if ( $item[1] ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $item[1] ), esc_html( wp_strip_all_tags( $item[0] ) ) );
		} else {
			printf( '<li aria-current="page">%s</li>', esc_html( wp_strip_all_tags( $item[0] ) ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Sur-titre du bandeau : champ dédié, sinon titre de la page parente.
 *
 * @return string
 */
function gh_page_eyebrow() {
	$eyebrow = get_post_meta( get_the_ID(), 'gh_surtitre', true );
	if ( ! $eyebrow && wp_get_post_parent_id( get_the_ID() ) ) {
		$eyebrow = get_the_title( wp_get_post_parent_id( get_the_ID() ) );
	}
	return $eyebrow;
}

/**
 * Boutons de partage d'un article.
 */
function gh_share_links() {
	if ( ! gh_mod( 'partage_active' ) ) {
		return;
	}
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( html_entity_decode( wp_strip_all_tags( get_the_title() ), ENT_QUOTES, 'UTF-8' ) );
	$links = array(
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
	);

	echo '<div class="gh-partage"><span>' . esc_html__( 'Partager cet article', 'golden-hornets' ) . '</span><ul class="gh-social">';
	foreach ( $links as $key => $link ) {
		printf(
			'<li><a class="gh-rond" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a></li>',
			esc_url( $link[1] ),
			/* translators: %s : réseau social. */
			esc_attr( sprintf( __( 'Partager sur %s', 'golden-hornets' ), $link[0] ) ),
			gh_icon( 'social/' . $key, 16 ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</ul></div>';
}

/**
 * Filtre par catégories des listes d'actualités.
 *
 * @param int $current Identifiant de la catégorie affichée.
 */
function gh_category_filter( $current = 0 ) {
	$categories = array_filter(
		get_categories( array( 'parent' => 0 ) ),
		function ( $category ) {
			return ! in_array( $category->slug, array( 'uncategorized', 'non-classe' ), true );
		}
	);
	if ( ! $categories ) {
		return;
	}

	echo '<nav class="gh-filtre" aria-label="' . esc_attr__( 'Catégories', 'golden-hornets' ) . '">';
	echo '<span class="gh-filtre__titre">' . esc_html__( 'Catégories', 'golden-hornets' ) . '</span><ul>';
	if ( $current ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( gh_blog_url() ), esc_html__( 'Toutes', 'golden-hornets' ) );
	}
	foreach ( $categories as $category ) {
		$active = $category->term_id === $current || cat_is_ancestor_of( $category->term_id, $current );
		printf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( get_category_link( $category ) ),
			$active ? ' class="est-actif" aria-current="true"' : '',
			esc_html( $category->name )
		);
	}
	echo '</ul></nav>';
}

/**
 * Pagination des listes.
 *
 * @param string $prev Libellé du lien précédent.
 * @param string $next Libellé du lien suivant.
 */
function gh_pagination( $prev, $next ) {
	the_posts_pagination(
		array(
			'mid_size'           => 2,
			'prev_text'          => $prev,
			'next_text'          => $next,
			'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'golden-hornets' ) . ' </span>',
		)
	);
}
