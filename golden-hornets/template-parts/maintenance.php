<?php
/**
 * Page de maintenance.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

$gh_fin   = gh_maintenance_end();
$gh_reste = $gh_fin ? max( 0, $gh_fin->getTimestamp() - time() ) : 0;

get_header();
?>
<div class="gh-section gh-maintenance">
	<?php
	if ( gh_mod( 'maintenance_image' ) ) {
		echo wp_get_attachment_image( (int) gh_mod( 'maintenance_image' ), 'large', false, array( 'class' => 'gh-maintenance__image' ) );
	}
	?>
	<h1><?php echo esc_html( gh_mod( 'maintenance_titre' ) ); ?></h1>
	<?php if ( gh_mod( 'maintenance_texte' ) ) : ?>
		<div><?php echo wp_kses_post( wpautop( gh_mod( 'maintenance_texte' ) ) ); ?></div>
	<?php endif; ?>
	<?php if ( $gh_reste ) : ?>
		<div class="gh-rebours" role="timer" data-fin="<?php echo esc_attr( $gh_fin->getTimestamp() ); ?>">
			<?php
			$gh_unites = array(
				array( intdiv( $gh_reste, DAY_IN_SECONDS ), __( 'jours', 'golden-hornets' ) ),
				array( intdiv( $gh_reste % DAY_IN_SECONDS, HOUR_IN_SECONDS ), __( 'heures', 'golden-hornets' ) ),
				array( intdiv( $gh_reste % HOUR_IN_SECONDS, MINUTE_IN_SECONDS ), __( 'minutes', 'golden-hornets' ) ),
				array( $gh_reste % MINUTE_IN_SECONDS, __( 'secondes', 'golden-hornets' ) ),
			);
			foreach ( $gh_unites as $gh_unite ) {
				printf( '<span class="gh-rebours__unite"><b>%02d</b><span class="screen-reader-text"> %s</span></span>', (int) $gh_unite[0], esc_html( $gh_unite[1] ) );
			}
			?>
		</div>
	<?php endif; ?>
	<?php if ( gh_mod( 'maintenance_formulaire' ) ) : ?>
		<div class="gh-maintenance__formulaire"><?php echo do_shortcode( gh_mod( 'maintenance_formulaire' ) ); ?></div>
	<?php endif; ?>
</div>
<?php
get_footer();
