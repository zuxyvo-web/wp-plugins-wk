<?php
/**
 * Front hooks template
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Common_Hooks_Pro' ) ) {
	/**
	 * Front hooks clasṣ
	 *
	 * Class WKMP_Common_Hooks_Pro
	 *
	 * @package WkMarketplace\Includes\Common
	 */
	class WKMP_Common_Hooks_Pro {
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
			$function_handler = WKMP_Common_Functions_Pro::get_instance();
			add_action( 'widgets_init', array( $function_handler, 'wkmp_pro_include_widgets' ) );
			add_action( 'init', array( $function_handler, 'wkmp_schedule_automatic_withdrawal_every_month' ) );
			add_action( 'wkmp_automatic_withdrawal_event', array( $function_handler, 'wkmp_create_automatic_withdrawals_every_month' ) );
			add_action( 'wkmp_automatic_withdrawal_event', array( $function_handler, 'wkmp_reschedule_automatic_withdrawals_every_month' ) );

			add_filter( 'wkwc_caching_redis_enabled', array( $function_handler, 'wkmp_pro_is_redis_caching_enabled' ) );
			add_filter( 'woocommerce_email_recipient_low_stock', array( $function_handler, 'wkmp_pro_set_seller_emails_for_low_stock_product' ), 10, 2 );
			add_filter( 'woocommerce_email_recipient_no_stock', array( $function_handler, 'wkmp_pro_set_seller_emails_for_low_stock_product' ), 10, 2 );

			add_filter( 'wkmp_active_color_code', array( $function_handler, 'wkmp_pro_get_primary_color_code' ) );
			add_filter( 'wkmp_graph_dataset_color_code', array( $function_handler, 'wkmp_pro_get_secondary_color_code' ) );
			add_filter( 'wkmp_grids_bgcolor_code', array( $function_handler, 'wkmp_get_grids_bgcolor_code' ) );
			add_filter( 'wkmp_api_get_token_request_tokens', array( $function_handler, 'wkmp_get_provide_mp_tokens' ) );
			add_filter( 'theme_page_templates', array( $function_handler, 'wkmp_add_canvas_template' ), 99 );
			add_filter( 'template_include', array( $function_handler, 'wkmp_create_canvas_template' ), 99 );

			add_action( 'wp_enqueue_scripts', array( $function_handler, 'wkmp_pro_common_scripts' ), 11 );

			add_shortcode( 'wkmp_seller_profile_link', array( $function_handler, 'wkmp_pro_seller_profile_link_shortcode_callback' ) );
			add_shortcode( 'wkmp-vendors-list', array( $function_handler, 'wkmp_pro_list_vendors_shortcode_callback' ) );
			add_shortcode( 'seller_central', array( $function_handler, 'wkmp_pro_seller_central_shortcode_callback' ) );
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
