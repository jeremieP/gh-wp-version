<?php
/**
 * Rendu du bloc « Actualités ».
 *
 * @package GoldenHornets
 *
 * @var array $attributes Attributs du bloc.
 */

defined( 'ABSPATH' ) || exit;

$gh_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => min( 24, max( 1, (int) $attributes['nombre'] ) ),
		'cat'                 => (int) $attributes['categorie'],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post__not_in'        => is_singular( 'post' ) ? array( get_queried_object_id() ) : array(),
	)
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'gh-actualites' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php
	if ( $attributes['filtre'] ) {
		gh_category_filter();
	}
	if ( $gh_query->have_posts() ) {
		gh_post_cards( $gh_query );
	} else {
		echo '<p class="gh-vide">' . esc_html__( 'Aucun article pour le moment.', 'golden-hornets' ) . '</p>';
	}
	if ( $attributes['bouton'] ) {
		printf(
			'<div class="wp-block-buttons"><div class="wp-block-button gh-icone-arrow"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div></div>',
			esc_url( $attributes['categorie'] ? get_category_link( (int) $attributes['categorie'] ) : gh_blog_url() ),
			esc_html( $attributes['bouton'] )
		);
	}
	?>
</div>
