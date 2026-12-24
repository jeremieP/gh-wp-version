<?php
/**
 * Formulaire de recherche.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

$gh_champ = wp_unique_id( 'recherche-' );
?>
<form role="search" method="get" class="gh-recherche" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $gh_champ ); ?>"><?php esc_html_e( 'Rechercher', 'golden-hornets' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $gh_champ ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un article', 'golden-hornets' ); ?>">
	<button class="gh-bouton" type="submit"><?php esc_html_e( 'Rechercher', 'golden-hornets' ); ?></button>
</form>
