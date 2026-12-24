<?php
/**
 * Carte d'une galerie dans une liste.
 *
 * @package GoldenHornets
 *
 * @var array $args Arguments : niveau de titre.
 */

defined( 'ABSPATH' ) || exit;

$gh_niveau = 'h3' === ( $args['niveau'] ?? 'h2' ) ? 'h3' : 'h2';
$gh_image  = get_post_thumbnail_id();
if ( ! $gh_image ) {
	// Sans photo de couverture, la première photo de la galerie est utilisée.
	$gh_photos = gh_galerie_content( get_post() )['photos'];
	$gh_image  = $gh_photos[0]['id'] ?? 0;
}
?>
<article <?php post_class( 'gh-galerie-carte' ); ?>>
	<div class="gh-galerie-carte__image">
		<?php
		if ( $gh_image ) {
			echo wp_get_attachment_image(
				$gh_image,
				'gh-galerie',
				false,
				array(
					'alt'   => '',
					'sizes' => '(min-width: 1160px) 544px, (min-width: 768px) 50vw, 100vw',
				)
			);
		}
		?>
	</div>
	<div class="gh-galerie-carte__texte">
		<<?php echo tag_escape( $gh_niveau ); ?> class="gh-galerie-carte__titre"><?php the_title(); ?></<?php echo tag_escape( $gh_niveau ); ?>>
		<a class="gh-bouton" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Voir les photos', 'golden-hornets' ); ?><span class="screen-reader-text"> : <?php the_title(); ?></span></a>
	</div>
</article>
