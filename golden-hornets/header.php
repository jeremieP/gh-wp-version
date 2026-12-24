<?php
/**
 * En-tête du site.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#1c1c1e">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'golden-hornets' ); ?></a>

<?php get_template_part( 'template-parts/barre-information' ); ?>

<header class="gh-entete">
	<div class="gh-entete__interieur">
		<div class="gh-entete__logo"><?php gh_logo(); ?></div>

		<?php if ( has_nav_menu( 'principal' ) ) : ?>
			<button class="gh-entete__burger" type="button" aria-expanded="false" aria-controls="gh-navigation" aria-label="<?php esc_attr_e( 'Menu', 'golden-hornets' ); ?>">
				<?php echo gh_icon( 'menu', 28 ) . gh_icon( 'close', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
			<nav class="gh-entete__navigation" id="gh-navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'golden-hornets' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'principal',
						'container'      => false,
						'depth'          => 2,
						'menu_class'     => 'gh-menu',
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="gh-entete__actions">
			<?php if ( gh_mod( 'cta_url' ) && gh_mod( 'cta_texte' ) ) : ?>
				<a class="gh-bouton" href="<?php echo esc_url( gh_mod( 'cta_url' ) ); ?>">
					<?php echo gh_icon( 'users' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php echo esc_html( gh_mod( 'cta_texte' ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( gh_mod( 'compte_url' ) ) : ?>
				<a class="gh-entete__icone" href="<?php echo esc_url( gh_mod( 'compte_url' ) ); ?>" aria-label="<?php esc_attr_e( 'Mon compte', 'golden-hornets' ); ?>"><?php echo gh_icon( 'user', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<?php if ( gh_mod( 'panier_url' ) ) : ?>
				<a class="gh-entete__icone" href="<?php echo esc_url( gh_mod( 'panier_url' ) ); ?>" aria-label="<?php esc_attr_e( 'Panier', 'golden-hornets' ); ?>"><?php echo gh_icon( 'cart', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<main id="contenu" class="gh-principal" tabindex="-1">
