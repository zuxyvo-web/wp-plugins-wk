<?php
/**
 * Vendor Invoices.
 *
 * @package Marketplace for WooCommerce
 *
 * @since 6.3.0
 */

namespace WkMarketplace\Includes\Admin\Invoices;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Helper\Common;

if ( ! class_exists( 'WKMP_Vendor_Invoices_Admin' ) ) {
	/**
	 * Vendor Invoices.
	 */
	class WKMP_Vendor_Invoices_Admin {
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
			add_action( 'admin_enqueue_scripts', array( $this, 'wkmp_vendor_invoices_admin_scripts' ) );
			add_action( 'wkmp_vendor_invoice_settings_content', array( $this, 'wkmp_vendor_invoices_content' ) );
			add_action( 'admin_init', array( $this, 'wkmp_vendor_invoices_register_settings' ) );
			add_action( 'add_meta_boxes', array( $this, 'wkmp_vendor_invoices_add_order_meta_box' ), 10, 2 );
		}

		/**
		 * Enqueue scripts.
		 */
		public function wkmp_vendor_invoices_admin_scripts() {
			$screen = get_current_screen();
			if ( ! empty( $screen->base ) && 'woocommerce_page_wc-orders' === $screen->base || 'marketplace_page_wkmp-seller-invoice' === $screen->base || 'marketplace_page_order-history' === $screen->base ) {
				wp_enqueue_script( 'wkmpsi-admin-script', WKMP_PLUGIN_URL . 'build/assets/vendor_invoice.js', array(), WKMP_SCRIPT_VERSION, false );
			}
		}

		/**
		 * Register Option settings
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_register_settings() {
			register_setting( 'wkmpsi-settings-group', '_wkmpsi_allow_seller' );
			register_setting( 'wkmpsi-settings-group', '_wkmpsi_attach_in_mail' );
			register_setting( 'wkmpsi-settings-group', '_wkmpsi_allowed_file_types' );
			register_setting( 'wkmpsi-settings-group', '_wkmpsi_allowed_file_size' );
		}

		/**
		 * Add meta boxes.
		 *
		 * @param string $post_type Post Type.
		 * @param object $order Order Object.
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_add_order_meta_box( $post_type, $order ) {
			if ( $order instanceof \WC_Order && ( 'woocommerce_page_wc-orders' === $post_type || 'shop_order' === $post_type ) ) {
				add_meta_box(
					'wkmp_vendor_invoices_order_meta_box',
					esc_html__( 'Seller Invoices', 'wk-marketplace' ),
					array( $this, 'wkmp_vendor_invoices_order_metabox_callback' ),
					$post_type,
					'normal',
					'high'
				);
			}
		}

		/**
		 * Add meta boxes.
		 *
		 * @param object $order Order Object.
		 *
		 * @return void
		 */
		public function wkmp_vendor_invoices_order_metabox_callback( $order ) {
			if ( $order instanceof \WC_Order ) {
				$helper = Common\WKMP_Vendor_Invoices_Helper::get_instance();
				$args   = array(
					'order'    => $order,
					'sellers'  => $helper->wkmp_get_vendors_from_order( $order ),
					'invoices' => $helper->wkmp_get_invoices_from_order( $order ),
				);

				wc_get_template( 'wkmp-vendor-invoice-tmpl.php', $args, '', WKMP_CORE_PLUGIN_FILE . 'templates/admin/seller/invoices/' );
			}
		}

		/**
		 * Render Vendor Invoices tab content.
		 */
		public function wkmp_vendor_invoices_content() {
			wc_get_template( 'wkmp-vendor-invoice-content.php', array(), '', WKMP_CORE_PLUGIN_FILE . 'templates/admin/seller/invoices/' );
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
