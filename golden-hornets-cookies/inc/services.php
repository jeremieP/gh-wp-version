<?php
/**
 * Services externes reconnus.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Liste des services. Le premier qui correspond l'emporte.
 *
 * - domaines : domaines concernés, sous-domaines compris.
 * - chemin   : expression régulière facultative sur le chemin de l'adresse.
 * - inline   : textes qui identifient un script écrit directement dans la page.
 *
 * @return array
 */
function ghc_services() {
	static $services = null;
	if ( null !== $services ) {
		return $services;
	}

	$services = array(
		// Publicité.
		array( 'nom' => 'Meta Pixel', 'categorie' => 'marketing', 'domaines' => array( 'connect.facebook.net', 'facebook.com' ), 'chemin' => '#/fbevents\.js|^/tr\b#', 'inline' => array( 'fbevents.js' ) ),
		array( 'nom' => 'TikTok Pixel', 'categorie' => 'marketing', 'domaines' => array( 'analytics.tiktok.com' ), 'inline' => array( 'analytics.tiktok.com' ) ),
		array( 'nom' => 'LinkedIn Insight', 'categorie' => 'marketing', 'domaines' => array( 'snap.licdn.com', 'px.ads.linkedin.com' ), 'inline' => array( 'snap.licdn.com' ) ),
		array( 'nom' => 'X Ads', 'categorie' => 'marketing', 'domaines' => array( 'static.ads-twitter.com' ), 'inline' => array( 'static.ads-twitter.com' ) ),
		array( 'nom' => 'Google Ads', 'categorie' => 'marketing', 'domaines' => array( 'doubleclick.net', 'googlesyndication.com', 'googleadservices.com' ) ),
		array( 'nom' => 'Google Tag Manager', 'categorie' => 'marketing', 'domaines' => array( 'googletagmanager.com' ), 'chemin' => '#^/(gtm\.js|ns\.html)#', 'inline' => array( 'googletagmanager.com/gtm.js' ) ),

		// Mesure d'audience.
		array( 'nom' => 'Google Analytics', 'categorie' => 'mesure', 'domaines' => array( 'googletagmanager.com', 'google-analytics.com' ), 'inline' => array( 'google-analytics.com/' ) ),
		array( 'nom' => 'Matomo', 'categorie' => 'mesure', 'domaines' => array( 'matomo.cloud' ), 'inline' => array( '_paq.push' ) ),
		array( 'nom' => 'Hotjar', 'categorie' => 'mesure', 'domaines' => array( 'hotjar.com' ), 'inline' => array( 'static.hotjar.com' ) ),
		array( 'nom' => 'Microsoft Clarity', 'categorie' => 'mesure', 'domaines' => array( 'clarity.ms' ), 'inline' => array( 'clarity.ms/tag' ) ),

		// Contenus externes.
		array( 'nom' => 'YouTube', 'categorie' => 'contenus', 'domaines' => array( 'youtube.com', 'youtube-nocookie.com', 'youtu.be' ) ),
		array( 'nom' => 'Twitch', 'categorie' => 'contenus', 'domaines' => array( 'twitch.tv' ) ),
		array( 'nom' => 'Discord', 'categorie' => 'contenus', 'domaines' => array( 'discord.com', 'discordapp.com' ) ),
		array( 'nom' => 'X', 'categorie' => 'contenus', 'domaines' => array( 'twitter.com', 'x.com' ) ),
		array( 'nom' => 'Instagram', 'categorie' => 'contenus', 'domaines' => array( 'instagram.com' ) ),
		array( 'nom' => 'TikTok', 'categorie' => 'contenus', 'domaines' => array( 'tiktok.com' ) ),
		array( 'nom' => 'Facebook', 'categorie' => 'contenus', 'domaines' => array( 'facebook.com', 'connect.facebook.net' ) ),
		array( 'nom' => 'Vimeo', 'categorie' => 'contenus', 'domaines' => array( 'vimeo.com' ) ),
		array( 'nom' => 'Dailymotion', 'categorie' => 'contenus', 'domaines' => array( 'dailymotion.com' ) ),
		array( 'nom' => 'Spotify', 'categorie' => 'contenus', 'domaines' => array( 'spotify.com' ) ),
		array( 'nom' => 'SoundCloud', 'categorie' => 'contenus', 'domaines' => array( 'soundcloud.com' ) ),
		array( 'nom' => 'Google Maps', 'categorie' => 'contenus', 'domaines' => array( 'maps.google.com', 'maps.googleapis.com', 'google.com' ), 'chemin' => '#^/maps#' ),
	);

	/**
	 * Permet d'ajouter ou de modifier des services.
	 *
	 * @param array $services Services reconnus.
	 */
	$services = apply_filters( 'ghc_services', $services );
	return $services;
}

/**
 * Vérifie qu'un hôte appartient à l'un des domaines donnés.
 *
 * @param string   $hote     Hôte.
 * @param string[] $domaines Domaines.
 * @return bool
 */
function ghc_domaine_correspond( $hote, $domaines ) {
	foreach ( $domaines as $domaine ) {
		if ( $hote === $domaine || str_ends_with( $hote, '.' . $domaine ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Retrouve le service auquel appartient une adresse.
 *
 * @param string $url Adresse.
 * @return array|null
 */
function ghc_service_url( $url ) {
	$hote   = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$chemin = (string) wp_parse_url( $url, PHP_URL_PATH );
	foreach ( ghc_services() as $service ) {
		if ( ghc_domaine_correspond( $hote, $service['domaines'] ) && ( empty( $service['chemin'] ) || preg_match( $service['chemin'], $chemin ) ) ) {
			return $service;
		}
	}
	return null;
}

/**
 * Retrouve le service auquel appartient un script écrit dans la page.
 *
 * @param string $code Code JavaScript.
 * @return array|null
 */
function ghc_service_code( $code ) {
	foreach ( ghc_services() as $service ) {
		foreach ( $service['inline'] ?? array() as $texte ) {
			if ( false !== strpos( $code, $texte ) ) {
				return $service;
			}
		}
	}
	return null;
}
