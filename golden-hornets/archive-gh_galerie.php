<?php
/**
 * Liste des galeries.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="gh-section gh-liste">
	<header class="gh-liste__entete">
		<h1><?php echo esc_html( gh_mod( 'galeries_titre' ) ); ?></h1>
		<?php if ( gh_mod( 'galeries_intro' ) ) : ?>
			<div class="gh-liste__intro"><?php echo wp_kses_post( wpautop( gh_mod( 'galeries_intro' ) ) ); ?></div>
		<?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="gh-galeries__grille">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/carte-galerie' );
			}
			?>
		</div>
		<?php gh_pagination( __( 'Galeries récentes', 'golden-hornets' ), __( 'Anciennes galeries', 'golden-hornets' ) ); ?>
	<?php else : ?>
		<p class="gh-vide"><?php esc_html_e( 'Aucune galerie pour le moment.', 'golden-hornets' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
