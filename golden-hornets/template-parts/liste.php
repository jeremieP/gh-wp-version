<?php
/**
 * Liste d'articles : actualités, catégories, étiquettes, auteurs, dates, recherche.
 *
 * @package GoldenHornets
 *
 * @var array $args Arguments : titre, description, filtre, catégorie active.
 */

defined( 'ABSPATH' ) || exit;

$gh_description = $args['description'] ?? '';
?>
<div class="gh-section gh-liste">
	<header class="gh-liste__entete">
		<h1><?php echo wp_kses_post( $args['titre'] ); ?></h1>
		<?php if ( $gh_description ) : ?>
			<div class="gh-liste__intro"><?php echo wp_kses_post( $gh_description ); ?></div>
		<?php endif; ?>
	</header>
	<?php
	if ( ! empty( $args['filtre'] ) ) {
		gh_category_filter( (int) ( $args['categorie'] ?? 0 ) );
	}
	if ( is_search() ) {
		get_search_form();
	}
	if ( have_posts() ) {
		gh_post_cards( $GLOBALS['wp_query'], 'h2' );
		gh_pagination( __( 'Articles récents', 'golden-hornets' ), __( 'Anciens articles', 'golden-hornets' ) );
	} else {
		echo '<p class="gh-vide">' . esc_html__( 'Aucun résultat pour le moment.', 'golden-hornets' ) . '</p>';
	}
	?>
</div>
