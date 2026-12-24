<?php
/**
 * Icônes SVG.
 *
 * @package GoldenHornets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renvoie une icône SVG du dossier assets/icons.
 *
 * @param string $name Nom du fichier, sans extension. Exemple : « arrow » ou « social/discord ».
 * @param int    $size Taille en pixels.
 * @return string
 */
function gh_icon( $name, $size = 20 ) {
	static $cache = array();

	if ( ! preg_match( '#^[a-z0-9/-]+$#', $name ) ) {
		return '';
	}
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = get_template_directory() . '/assets/icons/' . $name . '.svg';
		$cache[ $name ] = is_readable( $file ) ? trim( file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	return str_replace(
		'width="24" height="24"',
		sprintf( 'class="gh-icone" width="%1$d" height="%1$d" aria-hidden="true" focusable="false"', $size ),
		$cache[ $name ]
	);
}

/**
 * Réseaux sociaux gérés par le thème.
 *
 * @return string[]
 */
function gh_social_networks() {
	return array(
		'discord'   => 'Discord',
		'instagram' => 'Instagram',
		'x'         => 'X (Twitter)',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'twitch'    => 'Twitch',
		'tiktok'    => 'TikTok',
		'linkedin'  => 'LinkedIn',
	);
}

/**
 * Affiche les liens vers les réseaux sociaux renseignés.
 *
 * @param string $modifier Suffixe de classe.
 */
function gh_social_links( $modifier = '' ) {
	$items = '';
	foreach ( gh_social_networks() as $key => $label ) {
		$url = gh_mod( 'social_' . $key );
		if ( $url ) {
			$items .= sprintf(
				'<li><a class="gh-rond" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a></li>',
				esc_url( $url ),
				esc_attr( $label ),
				gh_icon( 'social/' . $key, 17 )
			);
		}
	}
	if ( $items ) {
		printf( '<ul class="gh-social %s">%s</ul>', esc_attr( $modifier ), $items ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
