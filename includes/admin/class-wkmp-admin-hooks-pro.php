<?php
/**
 * Admin End Hooks.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Admin;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Templates\Admin as AdminTemplates;

if ( ! class_exists( 'WKMP_Admin_Hooks_Pro' ) ) {
	/**
	 * Admin hooks class
	 */
	class WKMP_Admin_Hooks_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Admin hooks constructor.
		 *
		 * @return void
		 */
		public function __construct() {
			$handler = WKMP_Admin_Functions_Pro::get_instance();

			add_action( 'admin_init', array( $handler, 'wkmp_pro_register_marketplace_options' ) );
			add_action( 'admin_menu', array( $handler, 'wkmp_pro_register_marketplace_menus' ), 9 );
			add_action( 'admin_enqueue_scripts', array( $handler, 'wkmp_pro_admin_scripts' ) );
			add_action( 'wkmp_save_seller_commission', array( $handler, 'wkmp_pro_update_seller_commission' ), 10, 2 );
			add_action( 'wkmp_seller_misc_settings_saved', array( $handler, 'wkmp_pro_seller_misc_settings_update' ), 10, 2 );
			add_action( 'wkmp_pro_assign_product_to_seller', array( $handler, 'wkmp_pro_assign_products_to_seller' ) );
			add_action( 'wcml_emails_options_to_translate', array( $handler, 'wkmp_pro_add_email_options_to_translate' ), 11 );
			add_action( 'admin_notices', array( $handler, 'wkmp_pro_maybe_show_addons_promotion_notices' ) );
			add_action( 'wkmp_after_seller_list_page_title', array( $handler, 'wkmp_pro_add_new_seller_button' ) );
			add_action( 'user_register', array( $handler, 'wkmp_pro_register_seller_from_admin' ), 10, 2 );
			add_action( 'added_existing_user', array( $handler, 'wkmp_pro_register_seller_from_admin' ), 10, 2 );
			add_action( 'wkmp_admin_after_assets_options', array( $handler, 'wkmp_pro_add_typography_settings' ) );
			add_action( 'wkmp_after_google_analytics_settings', array( $handler, 'wkmp_pro_add_seller_analytics_settings' ) );
			add_action( 'wkmp_after_default_commission_settings', array( $handler, 'wkmp_pro_add_deduct_discount_settings' ) );
			add_action( 'wkmp_admin_seller_product_option_settings', array( $handler, 'wkmp_pro_add_seller_product_flag_settings' ) );

			add_action( 'init', array( $handler, 'wkmp_pro_add_news_post_type' ) );
			add_action( 'after_plugin_row', array( $handler, 'wkmp_pro_display_notice_for_deleting_lite' ) );
			add_action( 'init', array( $handler, 'wkmp_pro_user_server' ), 1 );
			add_action( 'after_switch_theme', array( $handler, 'wkmp_pro_manage_seller_central_menu' ) );

			add_filter( 'wkmp_pro_show_filtered_sellers_products', array( $handler, 'wkmp_pro_add_seller_filter_data' ) );
			add_filter( 'wkmp_endpoint_settings_array', array( $handler, 'wkmp_pro_add_endpoint_settings' ) );
			add_filter( 'wkmp_pro_admin_product_settings', array( $handler, 'wkmp_pro_admin_product_update_settings' ) );
			add_filter( 'plugin_action_links_' . WKMP_PLUGIN_BASENAME, array( $handler, 'wkmp_pro_add_plugin_setting_links' ) );
			add_filter( 'wk_modules_admin_page_slugs', array( $handler, 'wkmp_pro_add_pro_menu_pages' ) );
			add_filter( 'admin_footer_text', array( $handler, 'wkmp_pro_admin_footer_text' ), 100 );
			add_filter( 'plugin_row_meta', array( $handler, 'wkmp_pro_plugin_show_row_meta' ), 10, 2 );
			add_filter( 'wkmp_admin_assets_settings_fields', array( $handler, 'wkmp_pro_add_more_assets_fields' ) );
			add_filter( 'woocommerce_screen_ids', array( $handler, 'wkmp_pro_set_wc_screen_ids' ) );
			add_filter( 'wkmp_admin_product_settings_fields', array( $handler, 'wkmp_pro_add_product_setting_fields' ) );
			add_filter( 'wkmp_admin_scripts_nonce_security', array( $handler, 'wkmp_pro_add_nonce_security' ) );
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
