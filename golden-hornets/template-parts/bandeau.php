<?php
/**
 * Bandeau d'une page ou d'un article : fil d'Ariane, titre, introduction, image.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

$gh_is_post  = is_singular( 'post' );
$gh_eyebrow  = $gh_is_post ? '' : gh_page_eyebrow();
$gh_category = $gh_is_post ? get_the_category() : array();
?>
<header class="gh-bandeau<?php echo has_post_thumbnail() ? '' : ' gh-bandeau--sans-image'; ?>">
	<?php gh_breadcrumb(); ?>
	<div class="gh-bandeau__interieur">
		<div class="gh-bandeau__texte">
			<?php if ( $gh_category ) : ?>
				<a class="gh-etiquette" href="<?php echo esc_url( get_category_link( $gh_category[0] ) ); ?>"><?php echo esc_html( $gh_category[0]->name ); ?></a>
			<?php elseif ( $gh_eyebrow ) : ?>
				<p class="is-style-sur-titre"><?php echo esc_html( $gh_eyebrow ); ?></p>
			<?php endif; ?>

			<h1><?php the_title(); ?></h1>

			<?php if ( has_excerpt() ) : ?>
				<div class="gh-bandeau__intro"><?php echo wp_kses_post( wpautop( get_post()->post_excerpt ) ); ?></div>
			<?php endif; ?>

			<?php
			if ( $gh_is_post ) {
				gh_share_links();
			}
			?>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="gh-bandeau__image">
				<?php
				the_post_thumbnail(
					'gh-bandeau',
					array(
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 1024px) 500px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</header>
