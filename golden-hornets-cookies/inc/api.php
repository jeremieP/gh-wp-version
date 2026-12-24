<?php
/**
 * Enregistrement du choix par le serveur.
 *
 * Safari limite à 7 jours les cookies écrits en JavaScript. Le serveur repose donc
 * le même cookie pour que le choix soit gardé pendant toute la durée prévue.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'golden-hornets-cookies/v1',
			'/choix',
			array(
				'methods'             => 'POST',
				'callback'            => 'ghc_enregistrer_choix',
				'permission_callback' => 'ghc_meme_site',
				'args'                => array(
					'categories' => array(
						'type'     => 'array',
						'required' => true,
						'items'    => array(
							'type' => 'string',
							'enum' => array_keys( ghc_categories() ),
						),
					),
					'revision'   => array(
						'type'     => 'integer',
						'required' => true,
						'minimum'  => 1,
					),
				),
			)
		);
	}
);

/**
 * Refuse les demandes envoyées depuis un autre site.
 *
 * @return bool
 */
function ghc_meme_site() {
	$origine = wp_parse_url( get_http_origin(), PHP_URL_HOST );
	return $origine && strtolower( $origine ) === strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}

/**
 * Pose le cookie de consentement.
 *
 * @param WP_REST_Request $requete Requête.
 * @return WP_REST_Response
 */
function ghc_enregistrer_choix( $requete ) {
	$valeur = implode( '.', array( $requete['revision'], wp_date( 'Ymd' ), implode( '-', array_unique( $requete['categories'] ) ) ) );
	setcookie(
		GHC_COOKIE,
		$valeur,
		array(
			'expires'  => time() + ghc_reglages()['duree'] * MONTH_IN_SECONDS,
			'path'     => '/',
			'secure'   => is_ssl(),
			'httponly' => false,
			'samesite' => 'Lax',
		)
	);
	$reponse = new WP_REST_Response( null, 204 );
	$reponse->header( 'Cache-Control', 'no-store' );
	return $reponse;
}
