<?php
/**
 * Galerie : titre, crédits, grille de photos et visionneuse.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$gh_protected = post_password_required();
	$gh_contenu   = $gh_protected ? null : gh_galerie_content( get_post() );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'gh-section gh-liste' ); ?>>
		<header class="gh-liste__entete">
			<?php if ( get_post_meta( get_the_ID(), 'gh_surtitre', true ) ) : ?>
				<p class="is-style-sur-titre"><?php echo esc_html( get_post_meta( get_the_ID(), 'gh_surtitre', true ) ); ?></p>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( $gh_contenu && trim( $gh_contenu['texte'] ) ) : ?>
				<div class="gh-galerie__credits is-layout-flow"><?php echo apply_filters( 'the_content', $gh_contenu['texte'] ); // phpcs:ignore WordPress.Security.EscapeOutput, WordPress.NamingConventions.PrefixAllGlobals ?></div>
			<?php endif; ?>
		</header>
		<?php
		if ( $gh_protected ) {
			echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
		} elseif ( $gh_contenu['photos'] ) {
			gh_galerie_grid( $gh_contenu['photos'] );
		} else {
			echo '<p class="gh-vide">' . esc_html__( 'Aucune photo pour le moment.', 'golden-hornets' ) . '</p>';
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
