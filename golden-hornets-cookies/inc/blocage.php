<?php
/**
 * Neutralise les contenus externes et les traceurs dans le HTML envoyé.
 *
 * Le HTML est le même pour tout le monde, donc compatible avec un cache de page :
 * c'est le navigateur qui réactive ce que la personne a accepté.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Démarre l'analyse des pages publiques.
 */
function ghc_demarrer() {
	if ( is_feed() || is_embed() || is_robots() || is_favicon() || is_customize_preview() ) {
		return;
	}
	ob_start( 'ghc_traiter_tampon' );
}
// Avant la page de maintenance du thème, qui s'affiche à la priorité 0.
add_action( 'template_redirect', 'ghc_demarrer', -10 );

/**
 * Traite la page complète.
 *
 * @param string $html  HTML.
 * @param int    $phase Phase du tampon.
 * @return string
 */
function ghc_traiter_tampon( $html, $phase ) {
	// Une page envoyée en plusieurs morceaux ou qui n'est pas du HTML est laissée telle quelle.
	if ( ! ( $phase & PHP_OUTPUT_HANDLER_START ) || ! ( $phase & PHP_OUTPUT_HANDLER_FINAL ) || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	return ghc_bloquer( $html );
}

/**
 * Désactive les iframes externes, les scripts et les images des services reconnus.
 *
 * @param string $html HTML.
 * @return string
 */
function ghc_bloquer( $html ) {
	$exemptes   = ghc_domaines_exemptes();
	$processeur = new WP_HTML_Tag_Processor( $html );

	while ( $processeur->next_tag() ) {
		$balise = $processeur->get_tag();
		if ( ! in_array( $balise, array( 'IFRAME', 'SCRIPT', 'IMG' ), true ) ) {
			continue;
		}

		$src     = $processeur->get_attribute( 'src' );
		$src     = is_string( $src ) ? trim( $src ) : '';
		$hote    = $src ? strtolower( (string) wp_parse_url( $src, PHP_URL_HOST ) ) : '';
		$service = null;

		if ( $hote ) {
			if ( ghc_domaine_correspond( $hote, $exemptes ) ) {
				continue;
			}
			$service = ghc_service_url( $src );
			if ( ! $service && 'IFRAME' === $balise ) {
				$service = array(
					'nom'       => preg_replace( '/^www\./', '', $hote ),
					'categorie' => 'contenus',
				);
			}
		} elseif ( 'SCRIPT' === $balise && ! $src && ghc_est_javascript( $processeur->get_attribute( 'type' ) ) ) {
			$service = ghc_service_code( $processeur->get_modifiable_text() );
		}

		if ( ! $service ) {
			continue;
		}

		$processeur->set_attribute( 'data-ghc-categorie', $service['categorie'] );
		$processeur->set_attribute( 'data-ghc-service', $service['nom'] );
		if ( $src ) {
			$processeur->set_attribute( 'data-ghc-src', $src );
			$processeur->remove_attribute( 'src' );
		}
		if ( 'SCRIPT' === $balise ) {
			$type = $processeur->get_attribute( 'type' );
			if ( is_string( $type ) && $type ) {
				$processeur->set_attribute( 'data-ghc-type', $type );
			}
			$processeur->set_attribute( 'type', 'text/plain' );
		}
	}

	return $processeur->get_updated_html();
}

/**
 * Domaines qui s'affichent sans consentement : le site et ceux des réglages.
 *
 * @return string[]
 */
function ghc_domaines_exemptes() {
	$domaines   = preg_split( '/[\s,]+/', strtolower( ghc_reglages()['exemptes'] ), -1, PREG_SPLIT_NO_EMPTY );
	$domaines[] = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$domaines[] = strtolower( (string) wp_parse_url( site_url(), PHP_URL_HOST ) );
	return array_unique( $domaines );
}

/**
 * Indique si l'attribut type désigne du JavaScript exécutable.
 *
 * @param string|true|null $type Attribut type.
 * @return bool
 */
function ghc_est_javascript( $type ) {
	return ! is_string( $type ) || '' === $type || 'module' === $type || false !== stripos( $type, 'javascript' );
}
