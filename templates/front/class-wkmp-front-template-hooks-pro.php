<?php
/**
 * Front template hooks.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Templates\Front;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Front_Template_Hooks_Pro' ) ) {
	/**
	 * Template hooks.
	 */
	class WKMP_Front_Template_Hooks_Pro {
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
			$function_handler = WKMP_Front_Template_Functions_Pro::get_instance();

			add_action( 'wp_footer', array( $function_handler, 'wkmp_pro_front_footer_templates' ) );

			add_action( 'wk_mkt_add_register_field', array( $function_handler, 'wkmp_pro_maybe_show_signup_term_checkbox' ) );
			add_action( 'wkmp_after_seller_user_profile_data', array( $function_handler, 'wkmp_pro_show_become_seller_button' ) );
			add_action( 'woocommerce_account_dashboard', array( $function_handler, 'wkmp_pro_show_become_seller_link_on_my_account' ) );

			add_action( 'wkmp_after_single_product_seller_label', array( $function_handler, 'wkmp_pro_add_fulfillment_label_report_product' ) );

			$seller_id   = get_current_user_id();
			$seller_user = get_user_by( 'ID', $seller_id );

			if ( is_a( $seller_user, 'WP_User' ) && in_array( 'wk_marketplace_seller', $seller_user->roles, true ) ) {
				add_action( 'wkmp_after_seller_shop_logo_image', array( $function_handler, 'wkmp_pro_seller_show_fulfillment_image' ), 10, 2 );
				add_action( 'wkmp_after_add_attribute_button', array( $function_handler, 'wkmp_pro_add_existing_attribute_options' ), 10, 2 );
				add_action( 'wkmp_create_product_attribute_terms_select', array( $function_handler, 'wkmp_pro_create_select_attribute_terms' ), 10, 3 );
				add_action( 'wkmp_before_seller_product_list', array( $function_handler, 'wkmp_pro_create_seller_product_filters' ), 10, 2 );
				add_action( 'wkmp_before_seller_orders_list', array( $function_handler, 'wkmp_pro_add_seller_order_filters' ), 10, 2 );
				add_action( 'wkmp_before_product_variations', array( $function_handler, 'wkmp_pro_add_default_variation_selection' ) );

				if ( ! empty( $fulfillment_enabled ) ) {
					add_action( 'wkmp_after_product_status_settings', array( $function_handler, 'wkmp_pro_add_product_fulfillment_settings' ), 10, 2 );
				}

				add_filter( 'wkmp_seller_order_total_discount_html', array( $function_handler, 'wkmp_pro_show_discount_deduct_from' ), 10, 2 );
			}

			// Customer Account menu.
			add_filter( 'the_title', array( $function_handler, 'wkmp_pro_endpoint_title' ) );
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
