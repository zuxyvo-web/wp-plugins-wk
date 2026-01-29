<?php
/**
 * Seller Central Admin End.
 *
 * @package Marketplace for WooCommerce
 *
 * @since 6.3.0
 */

namespace WkMarketplace\Includes\Admin\Seller_Central;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Central_Admin' ) ) {
	/**
	 * Seller Central Admin.
	 */
	class WKMP_Seller_Central_Admin {
		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			add_action( 'wkmp_seller_central_settings_content', array( $this, 'wkmp_seller_central_content' ) );
		}

		/**
		 * Seller Central Content.
		 */
		public function wkmp_seller_central_content() {
			echo '<div class="wrap wkmp-seller-central-settings" id="wkmp_seller_central_settings"></div>';
		}

		/**
		 * Ensures only one instance of this class is loaded or can be loaded.
		 *
		 * @return object
		 */
		public static function get_instance() {
			if ( ! static::$instance ) {
				static::$instance = new self();
			}
			return static::$instance;
		}
	}
}
