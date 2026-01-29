<?php
/**
 * Front hooks template
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */
namespace WkMarketplacePro\Includes\Front;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Templates\Front\Seller;
use WkMarketplacePro\Templates\Front as FrontTemplates;

if ( ! class_exists( 'WKMP_Front_Hooks_Pro' ) ) {
	/**
	 * Front hooks class.
	 *
	 * Class WKMP_Front_Hooks
	 *
	 * @package WkMarketplace\Includes\Front
	 */
	class WKMP_Front_Hooks_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor.
		 */
		public function __construct() {
			$seller_id   = get_current_user_id();
			$seller_user = get_user_by( 'ID', $seller_id );

			$template_handler = FrontTemplates\WKMP_Front_Template_Functions_Pro::get_instance();
			$function_handler = new WKMP_Front_Functions_Pro( $template_handler );

			add_action( 'wp_enqueue_scripts', array( $function_handler, 'wkmp_pro_front_scripts' ) );

			add_action( 'wp_head', array( $function_handler, 'wkmp_pro_add_ga_script' ) );
			add_action( 'woocommerce_checkout_order_processed', array( $function_handler, 'wkmp_pro_collect_order_data_for_ga' ), 10, 3 );
			add_action( 'woocommerce_store_api_checkout_order_processed', array( $function_handler, 'wkmp_pro_collect_store_api_order_data_for_ga' ) );

			if ( is_a( $seller_user, 'WP_User' ) && in_array( 'wk_marketplace_seller', $seller_user->roles, true ) ) {
				$seller_template = Seller\WKMP_Seller_Template_Functions_Pro::get_instance();
				$shippings       = get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' );

				add_action( 'woocommerce_account_' . $shippings . '_endpoint', array( $seller_template, 'wkmp_pro_shippings_content' ) );
				add_action( 'wkmp_after_seller_product_update', array( $function_handler, 'wkmp_pro_update_product_meta' ), 10, 3 );
				add_action( 'wkmp_after_payment_information_field', array( $function_handler, 'wkmp_pro_seller_show_fulfillment_analytics' ) );
				add_action( 'woocommerce_before_single_product', array( $function_handler, 'wkmp_pro_show_not_purchasable_notice' ) );
				add_action( 'template_redirect', array( $function_handler, 'wkmp_pro_show_shipping_update_notice' ) );

				$hide_from_sellers = (array) get_option( '_wkmp_pro_hide_news_from_sellers', array() );

				if ( ! in_array( $seller_id, array_map( 'intval', $hide_from_sellers ), true ) ) {
					$admin_news = get_option( '_wkmp_admin_news_endpoint', 'admin-news' );
					add_action( 'woocommerce_account_' . $admin_news . '_endpoint', array( $seller_template, 'wkmp_pro_admin_news' ) );
				}

				add_filter( 'wkmp_pro_woocommerce_account_menu_options', array( $function_handler, 'wkmp_pro_seller_my_account_menu_items' ) );
				add_filter( 'wkmp_pro_wc_account_menu_items', array( $function_handler, 'wkmp_pro_seller_add_admin_dashboard_menu' ) );
				add_filter( 'wkmp_seller_profile_update_data', array( $function_handler, 'wkmp_pro_seller_data_add_additional_settings' ) );
				add_filter( 'woocommerce_is_purchasable', array( $function_handler, 'wkmp_pro_make_own_product_non_purchasable' ), 10, 2 );
			}

			add_filter( 'wkmp_wc_seller_front_endpoints', array( $function_handler, 'wkmp_pro_add_seller_front_endpoints' ) );
			add_filter( 'wkmp_calculate_seller_product_commission', array( $function_handler, 'wkmp_pro_calculate_deduct_discount_from' ) );

			$show_legacy = apply_filters( 'wkmp_show_legacy_seller_profile_view', true );

			if ( ! $show_legacy ) {
				add_filter( 'wkmp_seller_collection_pagination_links', array( $function_handler, 'wkmp_pro_seller_collection_pagination_links' ) );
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
