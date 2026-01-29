<?php
/**
 * API Hooks.
 *
 * @package Marketplace for WooCommerce
 */

namespace WkMarketplacePro\Includes\Common\API;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Pro_Api_Hooks' ) ) {
	/**
	 * API Hook class
	 */
	class WKMP_Pro_Api_Hooks {
		/**
		 * The single instance of the class.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 *  Hooks constructor
		 */
		public function __construct() {
			add_action( 'rest_api_init', array( $this, 'wkmp_pro_manage_api_endpoint' ) );
		}

		/**
		 * Manage api endpoint.
		 *
		 * @return void
		 */
		public function wkmp_pro_manage_api_endpoint() {
			$version     = '1';
			$namespace   = 'wkmp_pro_api/v' . $version;
			$api_fun_obj = WKMP_Pro_Api_Functions::get_instance();

			register_rest_route(
				$namespace,
				'/get_flag_settings/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_get_flag_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);

			register_rest_route(
				$namespace,
				'/set_flag_settings/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_save_flag_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);

			register_rest_route(
				$namespace,
				'/save_flag/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_save_seller_flag' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_admin_api_calls' ),
					'args'                => array(),
				)
			);

			register_rest_route(
				$namespace,
				'/get_flags/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_get_seller_flag_reasons' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_admin_api_calls' ),
					'args'                => array(),
				)
			);

			register_rest_route(
				$namespace,
				'/report_flag/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_update_report_flag' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_guest_api_calls' ),
					'args'                => array(),
				)
			);

			register_rest_route(
				$namespace,
				'/get_flag_reports/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_get_flag_reports' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/get_seller_products/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_get_seller_products' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_guest_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/save_rating/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_pro_add_review' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_subscriber_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/save_method/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_manage_payment_method' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_seller_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/get_seller_orders/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_get_seller_orders' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_seller_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/get_withdrawal_settings/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_get_withdrawal_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/set_withdrawal_settings/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_set_withdrawal_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/calc_withdrawal/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_calc_withdrawal_charges' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_seller_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/request_withdrawal/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_create_withdrawal_request' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_seller_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/request_token/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_get_token_request' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_guest_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/get_seller_transactions_withdrawals/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_get_seller_withdrawal_transactions' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_seller_admin_editor_common_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/approve_withdrawal/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_approve_withdrawal_request' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_pro_admin_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/get_seller_central_settings/',
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_get_seller_central_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);
			register_rest_route(
				$namespace,
				'/set_seller_central_settings/',
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $api_fun_obj, 'wkmp_api_set_seller_central_settings' ),
					'permission_callback' => array( $api_fun_obj, 'wkmp_editor_api_calls' ),
					'args'                => array(),
				)
			);
		}

		/**
		 * This is a singleton page, access the single instance just using this method.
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
