<?php
/**
 * « D'autres articles à lire » : d'abord la même catégorie, puis les plus récents.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

$gh_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'fields'              => 'ids',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
$gh_id   = get_the_ID();
$gh_ids  = get_posts(
	$gh_args + array(
		'category__in' => wp_get_post_categories( $gh_id ),
		'post__not_in' => array( $gh_id ),
	)
);
if ( count( $gh_ids ) < 3 ) {
	$gh_ids = array_merge( $gh_ids, get_posts( $gh_args + array( 'post__not_in' => array_merge( array( $gh_id ), $gh_ids ) ) ) );
}
if ( ! $gh_ids ) {
	return;
}
$gh_query = new WP_Query(
	array(
		'post__in'            => array_slice( $gh_ids, 0, 3 ),
		'orderby'             => 'post__in',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section class="gh-section gh-autres">
	<h2><?php esc_html_e( 'D’autres articles à lire', 'golden-hornets' ); ?></h2>
	<?php gh_post_cards( $gh_query ); ?>
	<p class="gh-centre"><a class="gh-bouton" href="<?php echo esc_url( gh_blog_url() ); ?>"><?php esc_html_e( 'Lire tous les articles', 'golden-hornets' ); ?><?php echo gh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
</section>
