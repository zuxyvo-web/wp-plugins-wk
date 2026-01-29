<?php
/**
 * Core module for WK Marketplace main file.
 *
 * @package Marketplace for WooCommerce
 */

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Includes;

// Define Constants.
defined( 'WKMP_CORE_PLUGIN_FILE' ) || define( 'WKMP_CORE_PLUGIN_FILE', plugin_dir_path( __FILE__ ) );
// 5.4.3 For altering the mporders table add column 'fixed_commission_applied'.
// 5.4.5 For adding seller central page.
defined( 'WKMP_CORE_DB_VERSION' ) || define( 'WKMP_CORE_DB_VERSION', '5.4.5' );

$uploads = wp_upload_dir();
$wk_path = $uploads['basedir'] . '/wkmp_uploads/';

if ( ! file_exists( $wk_path ) ) {
	wp_mkdir_p( $wk_path, 0777 );
}

defined( 'WKMP_UPLOAD_PATH' ) || define( 'WKMP_UPLOAD_PATH', $wk_path );

require_once __DIR__ . '/includes/class-wkmp-autoload.php';

if ( ! function_exists( 'wkmp_wc_log' ) ) {
	/**
	 * Adding log for debugging.
	 *
	 * @param mixed  $message Message string or array.
	 * @param array  $context Additional parameter, like file name 'source'.
	 * @param string $level One of the following:
	 *     'emergency': System is unusable.
	 *     'alert': Action must be taken immediately.
	 *     'critical': Critical conditions.
	 *     'error': Error conditions.
	 *     'warning': Warning conditions.
	 *     'notice': Normal but significant condition.
	 *     'info': Informational messages.
	 *     'debug': Debug-level messages.
	 *
	 * @return void
	 */
	function wkmp_wc_log( $message, $context = array(), $level = 'info' ) {
		$context           = is_array( $context ) ? $context : array();
		$context['source'] = $context['source'] ?? 'wk-mp';
		\WKPU_Updates::log( $message, $context, $level );
	}
}

// For global availability object.
$GLOBALS['wkmarketplace'] = Includes\WKMarketplace::instance();
