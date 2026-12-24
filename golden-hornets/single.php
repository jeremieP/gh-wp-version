<?php
/**
 * Article.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/bandeau' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php get_template_part( 'template-parts/contenu' ); ?>
	</article>
	<?php
	if ( 'post' === get_post_type() ) {
		get_template_part( 'template-parts/autres-articles' );
	}
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;

get_footer();
