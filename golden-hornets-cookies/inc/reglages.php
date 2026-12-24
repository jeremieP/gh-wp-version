<?php
/**
 * Catégories de cookies et réglages enregistrés.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Catégories soumises au consentement. Les cookies nécessaires n'en font pas partie.
 *
 * @return array
 */
function ghc_categories() {
	return array(
		'contenus'  => array(
			'nom'         => __( 'Contenus externes', 'golden-hornets-cookies' ),
			'description' => __( 'Vidéos, publications de réseaux sociaux et cartes affichées dans nos pages. Leurs éditeurs peuvent déposer des cookies et suivre votre navigation.', 'golden-hornets-cookies' ),
			'objectif'    => __( 'afficher des vidéos et publications d’autres sites', 'golden-hornets-cookies' ),
		),
		'mesure'    => array(
			'nom'         => __( 'Mesure d’audience', 'golden-hornets-cookies' ),
			'description' => __( 'Statistiques de visite, pour savoir quelles pages sont consultées et améliorer le site.', 'golden-hornets-cookies' ),
			'objectif'    => __( 'mesurer la fréquentation du site', 'golden-hornets-cookies' ),
		),
		'marketing' => array(
			'nom'         => __( 'Publicité', 'golden-hornets-cookies' ),
			'description' => __( 'Suivi de votre navigation pour afficher des publicités personnalisées et en mesurer les résultats.', 'golden-hornets-cookies' ),
			'objectif'    => __( 'personnaliser la publicité', 'golden-hornets-cookies' ),
		),
	);
}

/**
 * Valeurs par défaut des réglages.
 *
 * @return array
 */
function ghc_defauts() {
	return array(
		'actives'   => array( 'contenus' ),
		'titre'     => __( 'Vos cookies, votre choix', 'golden-hornets-cookies' ),
		'texte'     => '',
		'page'      => 0,
		'duree'     => 6,
		'bouton'    => true,
		'exemptes'  => '',
		'revision'  => 1,
		'scripts'   => array(),
		'cookies'   => array(
			'necessaires' => implode(
				"\n",
				array(
					GHC_COOKIE . ' | ' . __( 'Ce site | Retient vos choix de cookies | {duree} mois', 'golden-hornets-cookies' ),
					'wordpress_* | ' . __( 'Ce site | Connexion, pour les personnes qui ont un compte | Session ou 14 jours', 'golden-hornets-cookies' ),
					'comment_author_* | ' . __( 'Ce site | Préremplit le formulaire de commentaire, si vous cochez la case prévue | 1 an', 'golden-hornets-cookies' ),
				)
			),
			'contenus'    => __( 'Selon le contenu | YouTube, Twitch, Discord, X, Instagram, TikTok… | Lecture du contenu, statistiques et publicité de l’éditeur | Fixée par l’éditeur', 'golden-hornets-cookies' ),
			'mesure'      => '',
			'marketing'   => '',
		),
	);
}

/**
 * Réglages du site, complétés par les valeurs par défaut.
 *
 * @return array
 */
function ghc_reglages() {
	$defauts   = ghc_defauts();
	$reglages  = get_option( 'ghc_reglages', array() );
	$reglages  = array_merge( $defauts, is_array( $reglages ) ? $reglages : array() );

	$reglages['cookies'] = array_merge( $defauts['cookies'], (array) $reglages['cookies'] );
	$reglages['actives'] = array_values( array_intersect( array_keys( ghc_categories() ), (array) $reglages['actives'] ) );

	return $reglages;
}

/**
 * Adresse de la page d'information : celle des réglages, sinon la page de confidentialité de WordPress.
 *
 * @param array $reglages Réglages.
 * @return string
 */
function ghc_page_url( $reglages ) {
	$page = (int) $reglages['page'];
	return $page && 'publish' === get_post_status( $page ) ? get_permalink( $page ) : get_privacy_policy_url();
}

/**
 * Texte du bandeau. Sans texte saisi, il annonce uniquement les finalités actives.
 *
 * @param array $reglages Réglages.
 * @return string
 */
function ghc_texte( $reglages ) {
	if ( $reglages['texte'] ) {
		return $reglages['texte'];
	}

	$texte     = __( 'Ce site utilise les cookies nécessaires à son fonctionnement.', 'golden-hornets-cookies' );
	$objectifs = wp_list_pluck( array_intersect_key( ghc_categories(), array_flip( $reglages['actives'] ) ), 'objectif' );
	if ( $objectifs ) {
		$texte .= ' ' . sprintf(
			/* translators: %s : liste des finalités. */
			__( 'Avec votre accord, d’autres cookies servent à %s. Vous pouvez changer d’avis à tout moment.', 'golden-hornets-cookies' ),
			wp_sprintf( '%l', array_values( $objectifs ) )
		);
	}
	return $texte;
}

/**
 * Transforme la liste saisie (« nom | éditeur | utilité | durée ») en tableau.
 *
 * @param string $texte Une ligne par cookie.
 * @return array
 */
function ghc_lire_cookies( $texte ) {
	$cookies = array();
	foreach ( preg_split( '/\R/', (string) $texte ) as $ligne ) {
		if ( '' !== trim( $ligne ) ) {
			$ligne     = str_replace( '{duree}', (string) ghc_reglages()['duree'], $ligne );
			$cookies[] = array_pad( array_map( 'trim', explode( '|', $ligne, 4 ) ), 4, '' );
		}
	}
	return $cookies;
}
