<?php
/**
 * Plugin Name:       Golden Hornets – Cookies
 * Plugin URI:        https://github.com/jeremieP/gh-wp-version
 * Description:       Bandeau de consentement aux cookies aux couleurs du thème Golden Hornets : accepter, refuser ou personnaliser, blocage des contenus externes et des traceurs avant accord.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Tested up to:      7.2
 * Requires PHP:      7.4
 * Author:            Golden Hornets
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       golden-hornets-cookies
 *
 * @package GoldenHornetsCookies
 */

defined( 'ABSPATH' ) || exit;

define( 'GHC_VERSION', '1.0.0' );
define( 'GHC_FICHIER', __FILE__ );
define( 'GHC_COOKIE', 'ghc_consentement' );

require __DIR__ . '/inc/reglages.php';
require __DIR__ . '/inc/services.php';
require __DIR__ . '/inc/blocage.php';
require __DIR__ . '/inc/affichage.php';
require __DIR__ . '/inc/api.php';

if ( is_admin() ) {
	require __DIR__ . '/inc/admin.php';
}
