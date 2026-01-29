<?php
/**
 * General queries class
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Helper;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Helper as CoreHelper;

if ( ! class_exists( 'WKMP_General_Queries_Pro' ) ) {
	/**
	 * General queries class
	 */
	class WKMP_General_Queries_Pro extends CoreHelper\WKMP_General_Queries {
		/**
		 * DB Variable
		 *
		 * @var object
		 */
		protected $wpdb;

		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor
		 */
		public function __construct() {
			global $wpdb;
			$this->wpdb = $wpdb;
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

		/**
		 * Get discount deducted from.
		 *
		 * @param int $seller_id Seller id.
		 * @param int $order_id Oder id.
		 */
		public function wkmp_get_deduct_discount_from( $seller_id, $order_id ) {
			$wpdb_obj = $this->wpdb;
			return $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT `meta_value` FROM {$wpdb_obj->prefix}mporders_meta WHERE seller_id = %d AND order_id = %d AND meta_key = 'deduct_discount_from'", $seller_id, $order_id ) );
		}
	}
}
