<?php
/**
 * Pied de page du site.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

$gh_email = gh_mod( 'contact_email' );
$gh_nom   = gh_mod( 'copyright_nom' ) ? gh_mod( 'copyright_nom' ) : get_bloginfo( 'name' );
?>
</main>

<footer class="gh-pied">
	<div class="gh-pied__interieur">
		<div class="gh-pied__contenu">
			<div class="gh-pied__contact">
				<?php gh_logo(); ?>
				<?php if ( $gh_email ) : ?>
					<a class="gh-pied__email" href="<?php echo esc_url( 'mailto:' . antispambot( $gh_email ) ); ?>">
						<span class="gh-rond"><?php echo gh_icon( 'mail', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<?php echo esc_html( antispambot( $gh_email ) ); ?>
					</a>
				<?php endif; ?>
				<?php gh_social_links( 'gh-social--violet' ); ?>
			</div>
			<div class="gh-pied__menus">
				<?php
				gh_footer_menu( 'pied-1' );
				gh_footer_menu( 'pied-2' );
				?>
			</div>
		</div>
		<p class="gh-pied__copyright">©<?php echo esc_html( wp_date( 'Y' ) ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $gh_nom ); ?></a></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
