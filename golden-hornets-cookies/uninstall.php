<?php
/**
 * Supprime les réglages quand l'extension est supprimée.
 *
 * @package GoldenHornetsCookies
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'ghc_reglages' );
