<?php
/**
 * Contenu Gutenberg d'une page ou d'un article.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="entry-content is-layout-constrained has-global-padding">
	<?php
	the_content();
	wp_link_pages(
		array(
			'before' => '<nav class="navigation pagination" aria-label="' . esc_attr__( 'Pages', 'golden-hornets' ) . '"><div class="nav-links">',
			'after'  => '</div></nav>',
		)
	);
	?>
</div>
