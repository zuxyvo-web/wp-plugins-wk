<?php
/**
 * Front hooks template.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Separate_Dashboard;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Backend_Hooks' ) ) {
	/**
	 * Class for backend seller dashboard.
	 */
	class WKMP_Seller_Backend_Hooks {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 *
		 * WKMP_Seller_Backend_Hooks constructor.
		 */
		public function __construct() {
			$function_handler = WKMP_Seller_Backend_Functions::get_instance();

			add_action( 'admin_menu', array( $function_handler, 'wkmp_seller_admin_menu' ) );
			add_action( 'admin_head', array( $function_handler, 'wkmp_hide_publish_button' ) );
			add_action( 'current_screen', array( $function_handler, 'wkmp_remove_tools_access' ) );
			add_action( 'woocommerce_show_addons_page', '__return_false' );
			add_action( 'admin_notices', array( $function_handler, 'wkmp_show_deprecated_notices' ) );

			add_filter( 'parse_query', array( $function_handler, 'wkmp_products_admin_filter_query' ) );
			add_filter( 'get_terms_args', array( $function_handler, 'wkmp_override_get_terms_args' ), 10, 2 );
			add_filter( 'product_type_selector', array( $function_handler, 'wkmp_seller_product_type_selector' ) );
			add_filter( 'views_edit-product', array( $function_handler, 'wkmp_manage_seller_product_count' ) );
			add_filter( 'woocommerce_admin_features', array( $function_handler, 'wkmp_hide_marketing_menu' ) );
			add_filter( 'set-screen-option', array( $function_handler, 'wkmp_set_backend_screen' ), 10, 3 );
			add_filter( 'admin_body_class', array( $function_handler, 'wkmp_add_separate_dashboard_class' ) );
			add_filter( 'views_edit-post', array( $function_handler, 'wkmp_manage_seller_post_count' ) );
			add_filter( 'product_type_selector', array( $function_handler, 'wkmp_pro_seller_backend_allowed_product_types' ) );

			if ( current_user_can( 'wk_marketplace_seller' ) ) {
				show_admin_bar( false );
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
