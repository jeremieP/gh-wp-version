<?php
/**
 * Rendu du bloc « Dernières galeries ».
 *
 * @package GoldenHornets
 *
 * @var array $attributes Attributs du bloc.
 */

defined( 'ABSPATH' ) || exit;

$gh_query = new WP_Query(
	array(
		'post_type'      => 'gh_galerie',
		'post_status'    => 'publish',
		'posts_per_page' => min( 24, max( 1, (int) $attributes['nombre'] ) ),
		'no_found_rows'  => true,
	)
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'gh-galeries' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $gh_query->have_posts() ) : ?>
		<div class="gh-galeries__grille">
			<?php
			while ( $gh_query->have_posts() ) {
				$gh_query->the_post();
				get_template_part( 'template-parts/carte-galerie', null, array( 'niveau' => 'h3' ) );
			}
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<p class="gh-vide"><?php esc_html_e( 'Aucune galerie pour le moment.', 'golden-hornets' ); ?></p>
	<?php endif; ?>
	<?php if ( $attributes['bouton'] ) : ?>
		<div class="wp-block-buttons"><div class="wp-block-button gh-icone-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_post_type_archive_link( 'gh_galerie' ) ); ?>"><?php echo esc_html( $attributes['bouton'] ); ?></a></div></div>
	<?php endif; ?>
</div>
