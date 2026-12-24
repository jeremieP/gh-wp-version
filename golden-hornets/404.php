<?php
/**
 * Page introuvable.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="gh-section gh-liste gh-404">
	<header class="gh-liste__entete">
		<p class="is-style-sur-titre"><?php esc_html_e( 'Erreur 404', 'golden-hornets' ); ?></p>
		<h1><?php esc_html_e( 'Page introuvable', 'golden-hornets' ); ?></h1>
		<p class="gh-liste__intro"><?php esc_html_e( 'Cette page n’existe pas ou a été déplacée.', 'golden-hornets' ); ?></p>
	</header>
	<?php get_search_form(); ?>
	<p class="gh-centre"><a class="gh-bouton" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'golden-hornets' ); ?><?php echo gh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
</div>
<?php
get_footer();
