<?php
/**
 * Carte d'un article dans une liste.
 *
 * @package GoldenHornets
 *
 * @var array $args Arguments : niveau de titre.
 */

defined( 'ABSPATH' ) || exit;

$gh_niveau = 'h3' === ( $args['niveau'] ?? 'h2' ) ? 'h3' : 'h2';
?>
<article <?php post_class( 'gh-carte' ); ?>>
	<div class="gh-carte__image">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'gh-carte',
				array(
					'alt'   => '',
					'sizes' => '(min-width: 1160px) 306px, (min-width: 640px) 45vw, 90vw',
				)
			);
		}
		?>
	</div>
	<<?php echo tag_escape( $gh_niveau ); ?> class="gh-carte__titre"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo tag_escape( $gh_niveau ); ?>>
	<p class="gh-carte__meta">
		<span class="gh-date"><?php echo gh_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
		<?php echo gh_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</p>
</article>
