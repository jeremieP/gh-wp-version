<?php
/**
 * Barre d'information au-dessus de l'en-tête.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

if ( ! gh_mod( 'topbar_active' ) ) {
	return;
}
?>
<div class="gh-info">
	<div class="gh-info__interieur">
		<p class="gh-info__message">
			<?php if ( gh_mod( 'topbar_texte' ) ) : ?>
				<span><?php echo esc_html( gh_mod( 'topbar_texte' ) ); ?></span>
			<?php endif; ?>
			<?php if ( gh_mod( 'topbar_lien_texte' ) && gh_mod( 'topbar_lien_url' ) ) : ?>
				<a href="<?php echo esc_url( gh_mod( 'topbar_lien_url' ) ); ?>"><?php echo esc_html( gh_mod( 'topbar_lien_texte' ) ); ?></a>
			<?php endif; ?>
		</p>
		<?php gh_social_links(); ?>
	</div>
</div>
