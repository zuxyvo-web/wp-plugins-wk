<?php
/**
 * Vendor Invoices Frontend.
 *
 * @package Marketplace for WooCommerce
 *
 * @since 6.3.0
 */

namespace WkMarketplace\Includes\Front\Invoices;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Helper\Common;

if ( ! class_exists( 'WKMP_Vendor_Invoices_Front' ) ) {
	/**
	 * Vendor Invoices.
	 */
	class WKMP_Vendor_Invoices_Front {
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
			add_action( 'wp_enqueue_scripts', array( $this, 'wkmp_vendor_invoices_front_scripts' ) );
			add_action( 'woocommerce_order_details_before_order_table', array( $this, 'wkmp_vendor_invoices_display_to_customer' ) );
			add_action( 'wkmp_order_details_before_order_table', array( $this, 'wkmp_vendor_invoices_display_to_vendor' ) );
		}

		/**
		 * Enqueue front script.
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_front_scripts() {
			global $wkmarketplace, $wp;
			$query_vars = $wp->query_vars;

			if ( $wkmarketplace->wkmp_is_seller_page( $query_vars ) ) {
				wp_enqueue_script( 'wkmpsi-script', WKMP_PLUGIN_URL . 'build/assets/vendor_invoice.js', array(), WKMP_SCRIPT_VERSION, true );
			}
		}

		/**
		 * Display invoices at customer end.
		 *
		 * @param object $order Order Object.
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_display_to_customer( $order ) {
			$helper = Common\WKMP_Vendor_Invoices_Helper::get_instance();
			$args   = array( 'invoices' => $helper->wkmp_get_invoices_from_order( $order ) );

			wc_get_template( 'wkmp-vendor-invoice-customer-tmpl.php', $args, '', WKMP_CORE_PLUGIN_FILE . 'templates/front/seller/invoices/' );
		}

		/**
		 * Display invoices at seller end.
		 *
		 * @param object $order Order Object.
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_display_to_vendor( $order ) {
			if ( get_option( '_wkmpsi_allow_seller', 1 ) ) {
				$helper    = Common\WKMP_Vendor_Invoices_Helper::get_instance();
				$seller_id = get_current_user_id();

				$args = array(
					'order'     => $order,
					'seller_id' => $seller_id,
					'invoices'  => $helper->wkmp_get_invoices_from_order( $order, $seller_id ),
				);

				wc_get_template( 'wkmp-vendor-invoice-front-tmpl.php', $args, '', WKMP_CORE_PLUGIN_FILE . 'templates/front/seller/invoices/' );
			}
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
