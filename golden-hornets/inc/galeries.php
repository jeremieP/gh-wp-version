<?php
/**
 * Galeries photos : type de contenu, lecture des photos, mise en page.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare le type de contenu « Galerie ».
 */
function gh_register_galerie() {
	register_post_type(
		'gh_galerie',
		array(
			'labels'        => array(
				'name'               => __( 'Galeries', 'golden-hornets' ),
				'singular_name'      => __( 'Galerie', 'golden-hornets' ),
				'add_new'            => __( 'Ajouter une galerie', 'golden-hornets' ),
				'add_new_item'       => __( 'Ajouter une galerie', 'golden-hornets' ),
				'edit_item'          => __( 'Modifier la galerie', 'golden-hornets' ),
				'new_item'           => __( 'Nouvelle galerie', 'golden-hornets' ),
				'view_item'          => __( 'Voir la galerie', 'golden-hornets' ),
				'view_items'         => __( 'Voir les galeries', 'golden-hornets' ),
				'search_items'       => __( 'Rechercher une galerie', 'golden-hornets' ),
				'not_found'          => __( 'Aucune galerie.', 'golden-hornets' ),
				'not_found_in_trash' => __( 'Aucune galerie dans la corbeille.', 'golden-hornets' ),
				'all_items'          => __( 'Toutes les galeries', 'golden-hornets' ),
				'archives'           => __( 'Toutes les galeries', 'golden-hornets' ),
				'featured_image'     => __( 'Photo de couverture', 'golden-hornets' ),
				'set_featured_image' => __( 'Choisir la photo de couverture', 'golden-hornets' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'galeries',
			'rewrite'       => array(
				'slug'       => 'galeries',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-format-gallery',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
			'template'      => array(
				array(
					'core/paragraph',
					array(
						'align'       => 'center',
						'placeholder' => __( 'Crédits photos : nom des photographes (facultatif)', 'golden-hornets' ),
					),
				),
				array( 'core/gallery', array( 'linkTo' => 'none' ) ),
			),
		)
	);
}
add_action( 'init', 'gh_register_galerie' );

/**
 * Met à jour les permaliens à l'activation du thème.
 */
function gh_flush_rewrites() {
	gh_register_galerie();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'gh_flush_rewrites' );

/**
 * Nombre de galeries par page.
 *
 * @param WP_Query $query Requête en cours.
 */
function gh_galeries_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'gh_galerie' ) ) {
		$query->set( 'posts_per_page', max( 1, (int) gh_mod( 'galeries_par_page' ) ) );
	}
}
add_action( 'pre_get_posts', 'gh_galeries_per_page' );

/**
 * Titre d'onglet de la page des galeries.
 *
 * @param array $parts Parties du titre.
 * @return array
 */
function gh_galeries_document_title( $parts ) {
	if ( is_post_type_archive( 'gh_galerie' ) ) {
		$parts['title'] = gh_mod( 'galeries_titre' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'gh_galeries_document_title' );

/**
 * Sépare le contenu d'une galerie : les photos d'un côté, le reste (crédits, textes) de l'autre.
 *
 * @param WP_Post $post Galerie.
 * @return array{photos: array, texte: string}
 */
function gh_galerie_content( $post ) {
	$photos = array();
	$texte  = '';

	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( ! gh_block_contains_gallery( $block ) ) {
			$texte .= serialize_block( $block );
			continue;
		}
		$photos = array_merge( $photos, gh_block_photos( $block ) );
	}

	return array(
		'photos' => $photos,
		'texte'  => $texte,
	);
}

/**
 * Indique si un bloc est, ou contient, une galerie.
 *
 * @param array $block Bloc.
 * @return bool
 */
function gh_block_contains_gallery( $block ) {
	if ( 'core/gallery' === $block['blockName'] ) {
		return true;
	}
	foreach ( $block['innerBlocks'] as $inner ) {
		if ( gh_block_contains_gallery( $inner ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Liste les photos d'un bloc et de ses blocs internes.
 *
 * @param array $block Bloc.
 * @return array[]
 */
function gh_block_photos( $block ) {
	if ( 'core/image' !== $block['blockName'] ) {
		$photos = array();
		foreach ( $block['innerBlocks'] as $inner ) {
			$photos = array_merge( $photos, gh_block_photos( $inner ) );
		}
		return $photos;
	}

	$photo = array(
		'id'      => (int) ( $block['attrs']['id'] ?? 0 ),
		'src'     => '',
		'alt'     => '',
		'legende' => '',
		'largeur' => 0,
		'hauteur' => 0,
	);

	$tags = new WP_HTML_Tag_Processor( $block['innerHTML'] );
	if ( $tags->next_tag( 'img' ) ) {
		$photo['src'] = (string) $tags->get_attribute( 'src' );
		$photo['alt'] = (string) $tags->get_attribute( 'alt' );
	}
	if ( preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $block['innerHTML'], $match ) ) {
		$photo['legende'] = trim( wp_strip_all_tags( $match[1] ) );
	}

	$full = $photo['id'] ? wp_get_attachment_image_src( $photo['id'], '2048x2048' ) : false;
	if ( $full ) {
		$photo['src']     = $full[0];
		$photo['largeur'] = (int) $full[1];
		$photo['hauteur'] = (int) $full[2];
		if ( ! $photo['alt'] ) {
			$photo['alt'] = (string) get_post_meta( $photo['id'], '_wp_attachment_image_alt', true );
		}
	} else {
		$photo['id'] = 0;
	}

	return $photo['src'] ? array( $photo ) : array();
}

/**
 * Répartit les photos en rangées de trois (portraits) ou de deux (paysages).
 *
 * @param array[] $photos Photos.
 * @return int[] Nombre de photos par rangée, pour chaque photo.
 */
function gh_galerie_rows( $photos ) {
	$columns = array();
	$total   = count( $photos );
	$index   = 0;

	while ( $index < $total ) {
		$left      = $total - $index;
		$portraits = 0;
		foreach ( array_slice( $photos, $index, 3 ) as $photo ) {
			$portraits += $photo['hauteur'] > $photo['largeur'] ? 1 : 0;
		}

		// Une rangée ne doit pas laisser une photo seule sur la dernière ligne.
		if ( $left <= 3 ) {
			$size = $left;
		} elseif ( 4 === $left ) {
			$size = 2;
		} else {
			$size = $portraits >= 2 ? 3 : 2;
		}

		array_push( $columns, ...array_fill( 0, $size, $size ) );
		$index += $size;
	}

	return $columns;
}

/**
 * Affiche la grille de photos d'une galerie, sa pagination et les données de la visionneuse.
 *
 * @param array[] $photos Photos.
 */
function gh_galerie_grid( $photos ) {
	$per_page = max( 1, (int) gh_mod( 'photos_par_page' ) );
	$pages    = (int) ceil( count( $photos ) / $per_page );
	$page     = min( $pages, max( 1, isset( $_GET['photos'] ) ? absint( $_GET['photos'] ) : 1 ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$offset   = ( $page - 1 ) * $per_page;
	$visible  = array_slice( $photos, $offset, $per_page );
	$rows     = gh_galerie_rows( $visible );

	echo '<div class="gh-photos" data-visionneuse>';
	foreach ( $visible as $i => $photo ) {
		$attr = array(
			'alt'   => $photo['alt'],
			'sizes' => 3 === $rows[ $i ] ? '(min-width: 1160px) 352px, (min-width: 600px) 33vw, 50vw' : '(min-width: 1160px) 544px, 50vw',
		);
		if ( $i > 2 ) {
			$attr['loading'] = 'lazy';
		}
		printf(
			'<a class="gh-photo gh-photo--%1$d" href="%2$s" data-index="%3$d" aria-label="%4$s">%5$s</a>',
			(int) $rows[ $i ],
			esc_url( $photo['src'] ),
			(int) ( $offset + $i ),
			/* translators: 1 : numéro de la photo, 2 : nombre de photos. */
			esc_attr( trim( sprintf( __( 'Agrandir la photo %1$d sur %2$d', 'golden-hornets' ), $offset + $i + 1, count( $photos ) ) . ( $photo['alt'] ? ' : ' . $photo['alt'] : '' ) ) ),
			$photo['id'] ? wp_get_attachment_image( $photo['id'], 'large', false, $attr ) : sprintf( '<img src="%s" alt="%s" loading="lazy">', esc_url( $photo['src'] ), esc_attr( $photo['alt'] ) ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}

	$data = array_map(
		function ( $photo ) {
			return array(
				'src'     => esc_url_raw( $photo['src'] ),
				'alt'     => $photo['alt'],
				'legende' => $photo['legende'],
			);
		},
		$photos
	);
	printf( '<script type="application/json" class="gh-photos__donnees">%s</script></div>', wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) ); // phpcs:ignore WordPress.Security.EscapeOutput

	if ( $pages > 1 ) {
		$links = paginate_links(
			array(
				'base'      => add_query_arg( 'photos', '%#%', get_permalink() ),
				'format'    => '',
				'current'   => $page,
				'total'     => $pages,
				'prev_next' => false,
			)
		);
		printf( '<nav class="navigation pagination" aria-label="%s"><div class="nav-links">%s</div></nav>', esc_attr__( 'Pages de photos', 'golden-hornets' ), $links ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
