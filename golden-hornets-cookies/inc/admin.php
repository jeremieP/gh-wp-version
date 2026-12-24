<?php
/**
 * Page de réglages : Réglages > Cookies.
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		register_setting(
			'ghc',
			'ghc_reglages',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'ghc_valider',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Cookies', 'golden-hornets-cookies' ), __( 'Cookies', 'golden-hornets-cookies' ), 'manage_options', 'ghc', 'ghc_page_reglages' );
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( GHC_FICHIER ),
	function ( $liens ) {
		array_unshift( $liens, '<a href="' . esc_url( admin_url( 'options-general.php?page=ghc' ) ) . '">' . esc_html__( 'Réglages', 'golden-hornets-cookies' ) . '</a>' );
		return $liens;
	}
);

/**
 * Valide les réglages envoyés.
 *
 * @param mixed $saisie Valeurs saisies.
 * @return array
 */
function ghc_valider( $saisie ) {
	$anciens = ghc_reglages();
	$saisie  = is_array( $saisie ) ? $saisie : array();

	$reglages = array(
		'actives'  => array_values( array_intersect( array_keys( ghc_categories() ), (array) ( $saisie['actives'] ?? array() ) ) ),
		'titre'    => sanitize_text_field( $saisie['titre'] ?? '' ),
		'texte'    => sanitize_textarea_field( $saisie['texte'] ?? '' ),
		'page'     => absint( $saisie['page'] ?? 0 ),
		'duree'    => min( 13, max( 1, absint( $saisie['duree'] ?? 6 ) ) ),
		'bouton'   => ! empty( $saisie['bouton'] ),
		'exemptes' => ghc_valider_domaines( $saisie['exemptes'] ?? '' ),
		'revision' => (int) $anciens['revision'],
		'scripts'  => array(),
		'cookies'  => array(),
	);
	if ( ! $reglages['titre'] ) {
		$reglages['titre'] = ghc_defauts()['titre'];
	}

	foreach ( array_keys( ghc_defauts()['cookies'] ) as $cle ) {
		$reglages['cookies'][ $cle ] = sanitize_textarea_field( $saisie['cookies'][ $cle ] ?? $anciens['cookies'][ $cle ] );
	}

	foreach ( array_keys( ghc_categories() ) as $cle ) {
		$ancien = $anciens['scripts'][ $cle ] ?? '';
		// Seules les personnes autorisées à publier du HTML brut peuvent modifier les scripts.
		$reglages['scripts'][ $cle ] = current_user_can( 'unfiltered_html' ) && isset( $saisie['scripts'][ $cle ] ) ? trim( (string) $saisie['scripts'][ $cle ] ) : $ancien;
	}

	// Un accord donné avant l'ajout d'une finalité ne vaut pas pour elle : on redemande.
	if ( array_diff( $reglages['actives'], $anciens['actives'] ) || ! empty( $saisie['redemander'] ) ) {
		++$reglages['revision'];
	}

	return $reglages;
}

/**
 * Garde uniquement des noms de domaine, même si une adresse complète est collée.
 *
 * @param string $texte Texte saisi.
 * @return string
 */
function ghc_valider_domaines( $texte ) {
	$domaines = array();
	foreach ( preg_split( '/[\s,]+/', strtolower( (string) $texte ), -1, PREG_SPLIT_NO_EMPTY ) as $ligne ) {
		$hote = wp_parse_url( false === strpos( $ligne, '//' ) ? '//' . $ligne : $ligne, PHP_URL_HOST );
		if ( $hote && preg_match( '/^[a-z0-9.-]+\.[a-z0-9-]+$/', $hote ) ) {
			$domaines[] = $hote;
		}
	}
	return implode( "\n", array_unique( $domaines ) );
}

/**
 * Affiche la page de réglages.
 */
function ghc_page_reglages() {
	$r = ghc_reglages();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Cookies', 'golden-hornets-cookies' ); ?></h1>
		<form action="options.php" method="post">
			<?php settings_fields( 'ghc' ); ?>

			<h2><?php esc_html_e( 'Bandeau', 'golden-hornets-cookies' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ghc-titre"><?php esc_html_e( 'Titre', 'golden-hornets-cookies' ); ?></label></th>
					<td><input type="text" class="regular-text" id="ghc-titre" name="ghc_reglages[titre]" value="<?php echo esc_attr( $r['titre'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ghc-texte"><?php esc_html_e( 'Texte', 'golden-hornets-cookies' ); ?></label></th>
					<td>
						<textarea class="large-text" rows="3" id="ghc-texte" name="ghc_reglages[texte]" placeholder="<?php echo esc_attr( ghc_texte( array( 'texte' => '' ) + $r ) ); ?>"><?php echo esc_textarea( $r['texte'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Laissez vide pour un texte automatique, adapté aux catégories cochées ci-dessous.', 'golden-hornets-cookies' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ghc-page"><?php esc_html_e( 'Page d’information', 'golden-hornets-cookies' ); ?></label></th>
					<td>
						<?php
						wp_dropdown_pages(
							array(
								'id'                => 'ghc-page',
								'name'              => 'ghc_reglages[page]',
								'selected'          => (int) $r['page'], // phpcs:ignore WordPress.Security.EscapeOutput
								'show_option_none'  => esc_html__( 'Page de confidentialité de WordPress', 'golden-hornets-cookies' ),
								'option_none_value' => 0,
							)
						);
						?>
						<p class="description"><?php esc_html_e( 'Le bandeau renvoie vers cette page, par exemple « Données personnelles ». Le code court [gh_cookies] y affiche la liste des cookies et un bouton pour modifier ses choix.', 'golden-hornets-cookies' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ghc-duree"><?php esc_html_e( 'Durée de validité du choix', 'golden-hornets-cookies' ); ?></label></th>
					<td>
						<input type="number" class="small-text" min="1" max="13" id="ghc-duree" name="ghc_reglages[duree]" value="<?php echo esc_attr( $r['duree'] ); ?>"> <?php esc_html_e( 'mois', 'golden-hornets-cookies' ); ?>
						<p class="description"><?php esc_html_e( 'La CNIL recommande 6 mois, pour un accord comme pour un refus.', 'golden-hornets-cookies' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Modifier ses choix', 'golden-hornets-cookies' ); ?></th>
					<td>
						<label><input type="checkbox" name="ghc_reglages[bouton]" value="1" <?php checked( $r['bouton'] ); ?>> <?php esc_html_e( 'Afficher un bouton rond permanent en bas à gauche des pages', 'golden-hornets-cookies' ); ?></label>
						<p class="description"><?php esc_html_e( 'Pour le remplacer par un lien, ajoutez au menu du pied de page un lien personnalisé vers #gerer-cookies, puis décochez cette case. L’un des deux doit toujours être présent.', 'golden-hornets-cookies' ); ?></p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Catégories', 'golden-hornets-cookies' ); ?></h2>
			<p><?php esc_html_e( 'Cochez uniquement ce que le site utilise. Les services d’une catégorie décochée restent bloqués. Ajouter une catégorie redemande son choix à tout le monde.', 'golden-hornets-cookies' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Cookies nécessaires', 'golden-hornets-cookies' ); ?></th>
					<td><?php ghc_champ_cookies( 'necessaires', $r ); ?></td>
				</tr>
				<?php foreach ( ghc_categories() as $cle => $categorie ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $categorie['nom'] ); ?></th>
						<td>
							<p><label><input type="checkbox" name="ghc_reglages[actives][]" value="<?php echo esc_attr( $cle ); ?>" <?php checked( in_array( $cle, $r['actives'], true ) ); ?>> <?php esc_html_e( 'Proposer cette catégorie', 'golden-hornets-cookies' ); ?></label></p>
							<p class="description"><?php echo esc_html( $categorie['description'] ); ?></p>
							<?php ghc_champ_cookies( $cle, $r ); ?>
							<?php if ( current_user_can( 'unfiltered_html' ) ) : ?>
								<p><label for="ghc-scripts-<?php echo esc_attr( $cle ); ?>"><?php esc_html_e( 'Code à charger après accord (par exemple la balise Matomo ou Google Analytics)', 'golden-hornets-cookies' ); ?></label></p>
								<textarea class="large-text code" rows="4" id="ghc-scripts-<?php echo esc_attr( $cle ); ?>" name="ghc_reglages[scripts][<?php echo esc_attr( $cle ); ?>]"><?php echo esc_textarea( $r['scripts'][ $cle ] ?? '' ); ?></textarea>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>

			<h2><?php esc_html_e( 'Avancé', 'golden-hornets-cookies' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ghc-exemptes"><?php esc_html_e( 'Domaines affichés sans accord', 'golden-hornets-cookies' ); ?></label></th>
					<td>
						<textarea class="regular-text code" rows="3" id="ghc-exemptes" name="ghc_reglages[exemptes]"><?php echo esc_textarea( $r['exemptes'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Un domaine par ligne. À réserver aux services indispensables qui ne suivent pas les personnes, par exemple un formulaire de paiement.', 'golden-hornets-cookies' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Nouvelle demande', 'golden-hornets-cookies' ); ?></th>
					<td><label><input type="checkbox" name="ghc_reglages[redemander]" value="1"> <?php esc_html_e( 'Redemander son choix à tout le monde à l’enregistrement', 'golden-hornets-cookies' ); ?></label></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Champ de la liste des cookies d'une catégorie.
 *
 * @param string $cle Catégorie.
 * @param array  $r   Réglages.
 */
function ghc_champ_cookies( $cle, $r ) {
	?>
	<p><label for="ghc-cookies-<?php echo esc_attr( $cle ); ?>"><?php esc_html_e( 'Cookies présentés, un par ligne : nom | éditeur | utilité | durée', 'golden-hornets-cookies' ); ?></label></p>
	<textarea class="large-text code" rows="3" id="ghc-cookies-<?php echo esc_attr( $cle ); ?>" name="ghc_reglages[cookies][<?php echo esc_attr( $cle ); ?>]"><?php echo esc_textarea( $r['cookies'][ $cle ] ); ?></textarea>
	<?php
}
