<?php
/**
 * Bandeau, fenêtre de choix et liste des cookies.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Charge la feuille de style et le script.
 */
function ghc_charger() {
	if ( is_customize_preview() ) {
		return;
	}
	$reglages = ghc_reglages();

	wp_enqueue_style( 'ghc', plugins_url( 'assets/cookies.css', GHC_FICHIER ), array(), GHC_VERSION );
	wp_enqueue_script(
		'ghc',
		plugins_url( 'assets/cookies.js', GHC_FICHIER ),
		array(),
		GHC_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$a_effacer = array();
	foreach ( array_keys( ghc_categories() ) as $categorie ) {
		$a_effacer[ $categorie ] = array_values( array_filter( wp_list_pluck( ghc_lire_cookies( $reglages['cookies'][ $categorie ] ), 0 ) ) );
	}

	$config = array(
		'cookie'   => GHC_COOKIE,
		'revision' => (int) $reglages['revision'],
		'secondes' => $reglages['duree'] * MONTH_IN_SECONDS,
		'actives'  => $reglages['actives'],
		'aEffacer' => $a_effacer,
		'api'      => rest_url( 'golden-hornets-cookies/v1/choix' ),
		'textes'   => array(
			/* translators: %s : nom du service, par exemple YouTube. */
			'titre'      => __( 'Contenu %s', 'golden-hornets-cookies' ),
			/* translators: %s : nom du service. */
			'texte'      => __( 'Ce contenu est fourni par %s, qui peut déposer des cookies dans votre navigateur.', 'golden-hornets-cookies' ),
			'afficher'   => __( 'Afficher ce contenu', 'golden-hornets-cookies' ),
			'toujours'   => __( 'Toujours afficher les contenus externes', 'golden-hornets-cookies' ),
			'enregistre' => __( 'Vos choix de cookies sont enregistrés.', 'golden-hornets-cookies' ),
		),
	);
	wp_add_inline_script( 'ghc', 'window.ghCookiesConfig = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'ghc_charger' );

/**
 * Tableau des cookies d'une catégorie.
 *
 * @param string $texte   Liste saisie dans les réglages.
 * @param string $legende Légende du tableau.
 * @return string
 */
function ghc_tableau( $texte, $legende ) {
	$cookies = ghc_lire_cookies( $texte );
	if ( ! $cookies ) {
		return '';
	}

	$entetes = array(
		__( 'Cookie', 'golden-hornets-cookies' ),
		__( 'Éditeur', 'golden-hornets-cookies' ),
		__( 'Utilité', 'golden-hornets-cookies' ),
		__( 'Durée', 'golden-hornets-cookies' ),
	);

	$html = '<div class="ghc-tableau"><table><caption class="ghc-masque">' . esc_html( $legende ) . '</caption><thead><tr>';
	foreach ( $entetes as $entete ) {
		$html .= '<th scope="col">' . esc_html( $entete ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( $cookies as $cookie ) {
		$html .= '<tr>';
		foreach ( $cookie as $i => $valeur ) {
			$html .= '<td data-titre="' . esc_attr( $entetes[ $i ] ) . '">' . esc_html( $valeur ) . '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

/**
 * Catégories à présenter : les cookies nécessaires, puis les catégories actives.
 *
 * @param array $reglages Réglages.
 * @return array
 */
function ghc_categories_affichees( $reglages ) {
	$necessaires = array(
		'necessaires' => array(
			'nom'         => __( 'Cookies nécessaires', 'golden-hornets-cookies' ),
			'description' => __( 'Indispensables au fonctionnement du site. Ils ne servent pas à vous suivre et ne peuvent pas être désactivés.', 'golden-hornets-cookies' ),
		),
	);
	return $necessaires + array_intersect_key( ghc_categories(), array_flip( $reglages['actives'] ) );
}

/**
 * Affiche le bandeau et la fenêtre de choix, une seule fois par page.
 */
function ghc_afficher() {
	static $fait = false;
	if ( $fait || is_customize_preview() || is_embed() ) {
		return;
	}
	$fait     = true;
	$reglages = ghc_reglages();
	$url      = ghc_page_url( $reglages );
	?>
	<section class="ghc-bandeau" id="ghc-bandeau" aria-labelledby="ghc-bandeau-titre" hidden>
		<div class="ghc-bandeau__texte">
			<h2 class="ghc-titre" id="ghc-bandeau-titre"><?php echo esc_html( $reglages['titre'] ); ?></h2>
			<p>
				<?php echo esc_html( ghc_texte( $reglages ) ); ?>
				<?php if ( $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'En savoir plus sur vos données', 'golden-hornets-cookies' ); ?></a>
				<?php endif; ?>
			</p>
		</div>
		<div class="ghc-boutons">
			<button type="button" class="ghc-bouton" data-ghc-action="refuser"><?php esc_html_e( 'Tout refuser', 'golden-hornets-cookies' ); ?></button>
			<button type="button" class="ghc-bouton" data-ghc-action="accepter"><?php esc_html_e( 'Tout accepter', 'golden-hornets-cookies' ); ?></button>
			<button type="button" class="ghc-bouton ghc-bouton--contour" data-ghc-action="ouvrir" aria-haspopup="dialog"><?php esc_html_e( 'Personnaliser', 'golden-hornets-cookies' ); ?></button>
		</div>
	</section>

	<dialog class="ghc-fenetre" id="ghc-fenetre" aria-labelledby="ghc-fenetre-titre">
		<form method="dialog">
			<div class="ghc-fenetre__haut">
				<h2 class="ghc-titre" id="ghc-fenetre-titre"><?php esc_html_e( 'Gérer les cookies', 'golden-hornets-cookies' ); ?></h2>
				<button type="button" class="ghc-fermer" data-ghc-action="fermer" aria-label="<?php esc_attr_e( 'Fermer sans enregistrer', 'golden-hornets-cookies' ); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
				</button>
			</div>
			<div class="ghc-fenetre__corps">
				<?php foreach ( ghc_categories_affichees( $reglages ) as $cle => $categorie ) : ?>
					<div class="ghc-carte">
						<div class="ghc-carte__haut">
							<?php if ( 'necessaires' === $cle ) : ?>
								<h3 class="ghc-carte__titre"><?php echo esc_html( $categorie['nom'] ); ?></h3>
								<span class="ghc-etiquette"><?php esc_html_e( 'Toujours actifs', 'golden-hornets-cookies' ); ?></span>
							<?php else : ?>
								<h3 class="ghc-carte__titre"><label for="ghc-<?php echo esc_attr( $cle ); ?>"><?php echo esc_html( $categorie['nom'] ); ?></label></h3>
								<input type="checkbox" role="switch" class="ghc-bascule" id="ghc-<?php echo esc_attr( $cle ); ?>" value="<?php echo esc_attr( $cle ); ?>" aria-describedby="ghc-<?php echo esc_attr( $cle ); ?>-description">
							<?php endif; ?>
						</div>
						<p id="ghc-<?php echo esc_attr( $cle ); ?>-description"><?php echo esc_html( $categorie['description'] ); ?></p>
						<?php $tableau = ghc_tableau( $reglages['cookies'][ $cle ], $categorie['nom'] ); ?>
						<?php if ( $tableau ) : ?>
							<details class="ghc-details">
								<summary><?php esc_html_e( 'Voir les cookies', 'golden-hornets-cookies' ); ?><span class="ghc-masque"> : <?php echo esc_html( $categorie['nom'] ); ?></span></summary>
								<?php echo $tableau; // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</details>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="ghc-boutons ghc-fenetre__bas">
				<button type="button" class="ghc-bouton" data-ghc-action="refuser"><?php esc_html_e( 'Tout refuser', 'golden-hornets-cookies' ); ?></button>
				<button type="button" class="ghc-bouton" data-ghc-action="accepter"><?php esc_html_e( 'Tout accepter', 'golden-hornets-cookies' ); ?></button>
				<button type="button" class="ghc-bouton ghc-bouton--contour" data-ghc-action="enregistrer"><?php esc_html_e( 'Enregistrer mes choix', 'golden-hornets-cookies' ); ?></button>
			</div>
		</form>
	</dialog>
	<div class="ghc-masque" id="ghc-message" role="status"></div>
	<?php
}
add_action( 'wp_body_open', 'ghc_afficher' );
add_action( 'wp_footer', 'ghc_afficher', 5 );

/**
 * Bouton permanent et scripts en attente d'accord, en fin de page.
 */
function ghc_pied() {
	if ( is_customize_preview() ) {
		return;
	}
	$reglages = ghc_reglages();

	if ( $reglages['bouton'] ) {
		?>
		<button type="button" class="ghc-rappel" id="ghc-rappel" data-ghc-action="ouvrir" aria-haspopup="dialog" aria-label="<?php esc_attr_e( 'Gérer les cookies', 'golden-hornets-cookies' ); ?>" title="<?php esc_attr_e( 'Gérer les cookies', 'golden-hornets-cookies' ); ?>" hidden>
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9 4 4 0 0 1-4.5-4.5A4 4 0 0 1 12 3Z"/><path d="M8.5 9.5h.01M8 14.5h.01M12.5 12.5h.01M14 16.5h.01"/></svg>
		</button>
		<?php
	}

	foreach ( $reglages['actives'] as $categorie ) {
		if ( ! empty( $reglages['scripts'][ $categorie ] ) ) {
			// Code saisi par une personne autorisée à publier du HTML brut. Il reste inerte dans <template>.
			printf( '<template data-ghc-scripts="%s">%s</template>', esc_attr( $categorie ), $reglages['scripts'][ $categorie ] ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
add_action( 'wp_footer', 'ghc_pied', 6 );

/**
 * Code court [gh_cookies] : liste des cookies et bouton pour modifier ses choix.
 *
 * @return string
 */
function ghc_code_court() {
	$reglages = ghc_reglages();
	$html     = '<div class="ghc-liste">';
	foreach ( ghc_categories_affichees( $reglages ) as $cle => $categorie ) {
		$html .= '<h3>' . esc_html( $categorie['nom'] ) . '</h3><p>' . esc_html( $categorie['description'] ) . '</p>';
		$html .= ghc_tableau( $reglages['cookies'][ $cle ], $categorie['nom'] );
	}
	return $html . '<p><button type="button" class="ghc-bouton" data-ghc-action="ouvrir" aria-haspopup="dialog">' . esc_html__( 'Modifier mes choix', 'golden-hornets-cookies' ) . '</button></p></div>';
}
add_shortcode( 'gh_cookies', 'ghc_code_court' );

/*
 * Compatibilité avec l'extension WP Consent API, utilisée notamment par WooCommerce :
 * sans choix enregistré, les cookies facultatifs sont considérés comme refusés.
 */
add_filter(
	'wp_get_consent_type',
	function () {
		return 'optin';
	}
);
add_filter( 'wp_consent_api_registered_' . plugin_basename( GHC_FICHIER ), '__return_true' );
