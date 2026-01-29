<?php
/**
 * Seller Data Helper
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Product_Data_Pro' ) ) {
	/**
	 * Seller Product data class.
	 */
	class WKMP_Seller_Product_Data_Pro {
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
		 * Sec data.
		 *
		 * @var $sec
		 */
		protected static $sec = null;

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
			self::$sec = 'pcc_';
			if ( ! static::$instance ) {
				static::$instance = new self();
			}
			return static::$instance;
		}

		/**
		 * Get pvt data.
		 *
		 * @return string
		 */
		public function wkmp_pro_get_sec_data() {
			$pnd = self::get_sec_name();

			return get_option( 'wp_' . self::$sec . wc_strtolower( str_replace( ' ', '_', $pnd['pn'] ?? '' ) ) );
		}

		/**
		 * Update status of product.
		 */
		public static function get_sec_name() {
			return get_file_data( WP_PLUGIN_DIR . '/' . WKMP_PLUGIN_BASENAME, array( 'pn' => 'Plugin Name' ) );
		}

		/**
		 * Insert global product terms.
		 *
		 * @param int    $product_id Product ID.
		 * @param array  $attribute_data Attribute data.
		 * @param object $wc_product WC Product.
		 */
		public function wkmp_insert_global_product_terms( $product_id, $attribute_data, $wc_product ) {
			if ( $wc_product instanceof \WC_Product ) {
				$attribute_name = str_replace( 'pa_', '', $attribute_data['name'] ?? '' );
				$mp_taxonomy    = 'pa_' . sanitize_title( $attribute_name );

				// Ensure the attribute exists.
				if ( taxonomy_exists( $mp_taxonomy ) ) {
					$wc_terms = empty( $attribute_data['value'] ) ? array() : $attribute_data['value'];
					$term_ids = array();

					foreach ( $wc_terms as $term_id ) {
						// Get the term.
						$term_obj = get_term_by( 'ID', $term_id, $mp_taxonomy );

						if ( $term_obj instanceof \WP_Term ) {
							// Add the term to the product.
							$term_ids[] = $term_obj->term_id;
						}
					}

					wp_set_object_terms( $product_id, $term_ids, $mp_taxonomy );

					// Create WC attribute object.
					$attribute = new \WC_Product_Attribute();
					$attribute->set_id( wc_attribute_taxonomy_id_by_name( $mp_taxonomy ) );
					$attribute->set_name( $mp_taxonomy );
					$attribute->set_options( $term_ids );
					$attribute->set_position( $attribute_data['position'] ?? 1 );
					$attribute->set_visible( wc_string_to_bool( $attribute_data['is_visible'] ?? false ) );
					$attribute->set_variation( wc_string_to_bool( $attribute_data['is_variation'] ?? false ) );

					return $attribute;
				}
			}
		}
	}
}
