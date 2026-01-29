<?php
/**
 * Plugin Name: Marketplace for WooCommerce
 * Plugin URI: https://codecanyon.net/item/wordpress-woocommerce-marketplace-plugin/19214408
 * Description: This plugin converts the WooCommerce store into multi-vendor store. Using this plugin, the seller can manage the inventory, shipment, seller profile page, seller collection page and much more.
 * Version: 6.4.0
 * Author: Webkul
 * Author URI: https://webkul.com
 * Text Domain: wk-marketplace
 * Domain Path: /languages
 *
 * Requires at least: 6.7
 * Requires PHP: 7.4
 * WC requires at least: 9.8
 * WC tested up to: 10.3
 *
 * Store URI: https://store.webkul.com/woocommerce-multivendor-marketplace.html
 * Blog URI: https://webkul.com/blog/wordpress-woocommerce-marketplace/
 *
 * Requires Plugins: woocommerce
 *
 * WPML Compatible: yes
 * Multisite Compatible: yes
 * WKPU_Updates: 1.4.1
 * WKLWDT: 202510311645
 *
 * @package Marketplace for WooCommerce
 */

//phpcs:ignore WordPress.Files.FileName.InvalidClassFileName

/**
 * Marketplace for woocommerce core file.
 */
defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplacePro\Includes;

// Define Constants.
defined( 'WKMP_FILE' ) || define( 'WKMP_FILE', __FILE__ );
defined( 'WKMP_PLUGIN_FILE' ) || define( 'WKMP_PLUGIN_FILE', plugin_dir_path( __FILE__ ) );
defined( 'WKMP_PLUGIN_URL' ) || define( 'WKMP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
defined( 'WKWC_UPDATE_OPTION' ) || define( 'WKWC_UPDATE_OPTION', 'opt_ion_' );
defined( 'WKMP_SCRIPT_VERSION' ) || define( 'WKMP_SCRIPT_VERSION', '6.4.0' );
defined( 'WKMP_PRO_DB_VERSION' ) || define( 'WKMP_PRO_DB_VERSION', '1.0.3' ); // 1.0.3: For adding withdrawal table.
defined( 'MARKETPLACE_VERSION' ) || define( 'MARKETPLACE_VERSION', '6.4.0' );
defined( 'WKMP_PLUGIN_BASENAME' ) || define( 'WKMP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
defined( 'WKMP_WK_CACHING_VERSION' ) || define( 'WKMP_WK_CACHING_VERSION', '1.1.3' );

if ( ! function_exists( 'wkmp_deactivate_lite_plugin' ) ) {
	/**
	 * Deactivating lite plugin.
	 */
	function wkmp_deactivate_lite_plugin() {
		if ( defined( 'WKMP_LITE_PLUGIN_BASENAME' ) ) {
			deactivate_plugins( WKMP_LITE_PLUGIN_BASENAME );
		}
	}
	add_action( 'admin_init', 'wkmp_deactivate_lite_plugin' );
}

if ( ! function_exists( 'wkmp_load_plugin_text_domain' ) ) {
	/**
	 * Load plugin text domain.
	 *
	 * @return void
	 */
	function wkmp_load_plugin_text_domain() {
		load_plugin_textdomain( 'wk-marketplace', false, plugin_basename( __DIR__ ) . '/languages' );
	}
	add_action( 'init', 'wkmp_load_plugin_text_domain' );
}

// Class Marketplace for addon support.
if ( ! class_exists( 'Marketplace' ) ) {
	/**
	 * Marketplace class.
	 */
	final class Marketplace {
		/**
		 * Marketplace Constructor.
		 */
		public function __construct() {
			require_once WKMP_PLUGIN_FILE . 'includes/class-wkmp-autoload-pro.php';
			add_action( 'plugins_loaded', array( $this, 'wkmp_load_core' ), 9 );

			require_once WKMP_PLUGIN_FILE . '/class-wk-caching-core-loader.php';

			add_action( 'plugins_loaded', array( 'WK_Caching_Core_Loader', 'include_core' ), - 1 );
		}

		/**
		 * Loading text domain.
		 *
		 * @return void
		 */
		public function wkmp_load_core() {
			require_once WKMP_PLUGIN_FILE . 'core/wkmp-core.php';
			Includes\WKMarketplace_Pro::instance();
		}
	}

	new Marketplace();
}

if ( ! function_exists( 'wkmp_allow_sellers_to_translate' ) ) {
	/**
	 * Allow seller to translate the products.
	 *
	 * @param array $capability Vendor capability.
	 *
	 * @return array
	 */
	function wkmp_allow_sellers_to_translate( $capability ) {
		global $wpdb;
		$capability        = is_array( $capability ) ? $capability : array();
		$translate_allowed = get_option( '_wkmp_wcml_allow_product_translate', false );
		$user_id           = 0;

		if ( ! $translate_allowed ) {
			$user_id           = get_current_user_id();
			$translate_allowed = get_user_meta( $user_id, '_wkmp_wcml_allow_product_translate', true );
		}

		if ( $translate_allowed ) {
			$capability['vendor_capability'] = 'wk_marketplace_seller';
		} else {
			$sellers = array();
			if ( $user_id > 0 ) {
				$sellers[] = get_user_by( 'ID', $user_id );
			} else {
				$sellers = get_users( array( 'role' => 'wk_marketplace_seller' ) );
			}

			foreach ( $sellers as $seller ) {
				if ( is_a( $seller, 'WP_User' ) ) {
					$seller->remove_cap( 'translate' );
					delete_user_meta( $seller->ID, $wpdb->prefix . 'language_pairs' );
				}
			}
		}

		return $capability;
	}
	add_filter( 'wcml_vendor_addon_configuration', 'wkmp_allow_sellers_to_translate' );
}

if ( ! function_exists( 'wkmppro_add_submodules' ) ) {
	/**
	 * Add submodules.
	 *
	 * @param array $modules Submodules.
	 *
	 * @return array
	 */
	function wkmppro_add_submodules( $modules = array() ) {
		$modules = empty( $modules ) ? array() : $modules;

		if ( ! array_key_exists( 'wkpu_updates', $modules ) ) {
			$modules['wkpu_updates'] = array(
				'version' => 'WKPU_Updates',
				'file'    => 'wk-plugin-updates/class-wkpu-updates.php',
			);
		}

		return $modules;
	}

	add_filter( 'wkwc_modify_modules_list', 'wkmppro_add_submodules' );
}

/**
 * Register block settings for seller flags.
 */
function wkmp_register_block_settings() {
	$default = array(
		'enabled'               => false,
		'flagText'              => __( 'Report Vendor', 'wk-marketplace' ),
		'guestCanFlag'          => false,
		'reasonRequired'        => false,
		'acceptOtherReason'     => false,
		'otherFieldPlaceHolder' => '',
	);

	$schema = array(
		'type'       => 'object',
		'properties' => array(
			'enabled'               => array( 'type' => 'boolean' ),
			'flagText'              => array( 'type' => 'string' ),
			'guestCanFlag'          => array( 'type' => 'boolean' ),
			'reasonRequired'        => array( 'type' => 'boolean' ),
			'acceptOtherReason'     => array( 'type' => 'boolean' ),
			'otherFieldPlaceHolder' => array( 'type' => 'string' ),
		),
	);

	register_setting(
		'wkmp_pro_seller_flag_group',
		'wkmp_pro_seller_flag_settings',
		array(
			'type'         => 'object',
			'default'      => $default,
			'show_in_rest' => array( 'schema' => $schema ),
		)
	);

	register_setting(
		'wkmp_pro_product_flag_group',
		'wkmp_pro_product_flag_settings',
		array(
			'type'         => 'object',
			'default'      => $default,
			'show_in_rest' => array( 'schema' => $schema ),
		)
	);

	register_setting(
		'wkmp_seller_withdrawal_group',
		'wkmp_seller_withdrawal_settings',
		array(
			'type'         => 'object',
			'default'      => array(
				'enabled'        => false,
				'limit'          => 0,
				'withdrawalType' => 'manual',
				'bank'           => false,
				'paypal'         => false,
				'upi'            => false,
				'bankFix'        => 0,
				'bankPercent'    => 0,
				'paypalFix'      => 0,
				'paypalPercent'  => 0,
				'upiFix'         => 0,
				'upiPercent'     => 0,
			),
			'show_in_rest' => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'enabled'        => array( 'type' => 'boolean' ),
						'limit'          => array( 'type' => 'float' ),
						'withdrawalType' => array( 'type' => 'string' ),
						'bank'           => array( 'type' => 'boolean' ),
						'paypal'         => array( 'type' => 'boolean' ),
						'upi'            => array( 'type' => 'boolean' ),
						'bankFix'        => array( 'type' => 'float' ),
						'bankPercent'    => array( 'type' => 'float' ),
						'paypalFix'      => array( 'type' => 'float' ),
						'paypalPercent'  => array( 'type' => 'float' ),
						'upiFix'         => array( 'type' => 'float' ),
						'upiPercent'     => array( 'type' => 'float' ),
					),
				),
			),
		),
	);
}

add_action( 'init', 'wkmp_register_block_settings' );
