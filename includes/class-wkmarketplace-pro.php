<?php
/**
 * Main Pro Class.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.4.0
 */

namespace WkMarketplacePro\Includes;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Includes;
use WkMarketplacePro\Helper;
use WkMarketplacePro\Helper\Common;

if ( ! class_exists( 'WKMarketplace_Pro' ) ) {
	/**
	 * Marketplace Main Pro Class.
	 */
	final class WKMarketplace_Pro {
		/**
		 * Instance variable.
		 *
		 * @var object
		 */
		protected static $wk = null;

		/**
		 * Sec data.
		 *
		 * @var $sec
		 */
		protected static $sec = null;

		/**
		 * General query helper.
		 *
		 * @var object
		 */
		protected $general_query;

		/**
		 * Dependency check property.
		 *
		 * @var bool $is_dependency_exists
		 */
		private $is_dependency_exists = true;

		/**
		 * The object is created from within the class itself only if the class has no instance.
		 *
		 * @return object|WKMarketplace|null
		 */
		public static function instance() {
			if ( is_null( self::$wk ) ) {
				self::$wk = new self();
			}

			self::$sec = 'pcc_';

			return self::$wk;
		}

		/**
		 * Marketplace Constructor.
		 */
		public function __construct() {
			/**
			 * Run dependency check to check if dependency available
			 */
			$this->do_dependency_check();

			if ( $this->is_dependency_exists ) {
				$this->wkmp_init_hooks();
				$this->general_query = Helper\WKMP_General_Queries_Pro::get_instance();
			}
		}

		/**
		 * DO dependency check.
		 *
		 * @return void
		 */
		public function do_dependency_check() {
			if ( ! wkmp_is_woocommerce_active() ) {
				$this->is_dependency_exists = false;
			}
		}

		/**
		 * Hook into actions and filters.
		 *
		 * @return void|bool
		 */
		public function wkmp_init_hooks() {
			add_action( 'plugins_loaded', array( $this, 'wkmp_pro_load_plugin' ), 11 );
			add_filter( 'wkmp_seller_wc_endpoints', array( $this, 'wkmp_pro_add_wc_seller_endpoints' ) );
		}

		/**
		 * Add Pro module endpoints.
		 *
		 * @param array $endpoints WC Seller endpoints.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_wc_seller_endpoints( $endpoints = array() ) {
			$endpoints['shippings']          = get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' );
			$endpoints['separate-dashboard'] = get_option( '_wkmp_admin_dashboard_endpoint', 'separate-dashboard' );
			$endpoints['admin-news']         = get_option( '_wkmp_admin_news_endpoint', 'admin-news' );

			return $endpoints;
		}

		/**
		 * Load plugin.
		 *
		 * @return void
		 */
		public function wkmp_pro_load_plugin() {
			Includes\WKMP_File_Handler_Pro::get_instance();
			add_action( 'before_woocommerce_init', array( $this, 'wkmp_pro_is_wc_hpos_blocks_compatible' ) );

			add_action( 'wkwc_addons_pcc_save_after_pcc_save', array( $this, 'wkmp_pro_maybe_create_missing_tables' ) );
		}

		/**
		 * Declares WooCommerce HPOS compatibility.
		 *
		 * @return void
		 */
		public function wkmp_pro_is_wc_hpos_blocks_compatible() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WKMP_FILE, true );
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', WKMP_FILE, true );
			}
		}

		/**
		 * Get the plugin url.
		 *
		 * @return string
		 */
		public function wkmp_pro_plugin_url() {
			return untrailingslashit( plugins_url( '/', WKMP_FILE ) );
		}

		/**
		 * Get the plugin path.
		 *
		 * @return string
		 */
		public function wkmp_pro_plugin_path() {
			return untrailingslashit( WKMP_PLUGIN_FILE );
		}

		/**
		 * May be create missing MP tables if it was not created during activation due to any reason (like fatal error on site)
		 *
		 * @hooked 'admin_init' Action hook.
		 */
		public function wkmp_pro_maybe_create_missing_tables() {
			$get_db_version = get_option( '_wkmp_pro_db_version', '0.0.0' );

			if ( version_compare( WKMP_PRO_DB_VERSION, $get_db_version, '>' ) ) {
				$schema_handler = WKMP_Install_Pro::get_instance();
				$schema_handler->wkmp_pro_create_schema();
			}
		}
	}
}
