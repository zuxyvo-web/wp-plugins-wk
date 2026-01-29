<?php
/**
 * Main Class.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

namespace WkMarketplace\Includes;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use stdClass;
use WkMarketplace\Includes;
use WkMarketplace\Helper;

if ( ! class_exists( 'WKMarketplace' ) ) {
	/**
	 * Marketplace Main Class.
	 */
	final class WKMarketplace {
		/**
		 * Instance variable.
		 *
		 * @var object
		 */
		protected static $wk = null;

		/**
		 * Seller page slug
		 *
		 * @var string
		 */
		public $seller_page_slug;

		/**
		 * Seller url
		 *
		 * @var string
		 */
		public $seller_url;

		/**
		 * Seller Endpoints.
		 *
		 * @var array
		 */
		public $endpoints = array();

		/**
		 * WC Endpoints.
		 *
		 * @var array
		 */
		public $wc_endpoints = array();

		/**
		 * General query helper.
		 *
		 * @var object
		 */
		protected $general_query;

		/**
		 * Dependency check property.
		 *
		 * @var bool Dependency check property
		 */
		private $is_dependency_exists = true;

		/**
		 * The object is created from within the class itself only if the class has no instance.
		 *
		 * @return object|WKMarketplace|null
		 */
		public static function instance() {
			if ( is_null( self::$wk ) ) {
				self::$wk = new self();
			}

			return self::$wk;
		}

		/**
		 * Marketplace Constructor.
		 */
		public function __construct() {
			/**
			 * Load dependency classes like woo-functions.php
			 */
			$this->load_dependencies_support();

			/**
			 * Run dependency check to check if dependency available
			 */
			$this->do_dependency_check();

			if ( ! $this->is_dependency_exists ) {
				add_action( 'admin_notices', array( $this, 'wkmp_show_wc_not_installed_notice' ) );
			} else {
				$this->wkmp_init_hooks();
				$this->general_query    = Helper\WKMP_General_Queries::get_instance();
				$this->seller_page_slug = $this->general_query->wkmp_get_seller_page_slug();
			}
		}

		/**
		 * Load dependencies support.
		 *
		 * @return void
		 */
		public function load_dependencies_support() {
			/** Setting up WooCommerce Dependency Classes */
			require_once __DIR__ . '/woo-includes/woo-functions.php';
		}

		/**
		 * Do dependency check.
		 *
		 * @return void
		 */
		public function do_dependency_check() {
			if ( ! wkmp_is_woocommerce_active() ) {
				$this->is_dependency_exists = false;
			}
		}

		/**
		 * Hook into actions and filters.
		 *
		 * @return void|bool
		 */
		public function wkmp_init_hooks() {
			add_action( 'plugins_loaded', array( $this, 'wkmp_load_plugin' ) );
			add_action( 'wp_login', array( $this, 'wkmp_seller_login' ), 10, 2 );
			add_action( 'admin_init', array( $this, 'wkmp_maybe_create_missing_tables' ), 990 );
			add_action( 'admin_menu', array( $this, 'wkmp_remove_home_menu_wc_admin' ), 990 );
		}

		/**
		 * Load plugin.
		 *
		 * @return void|bool
		 */
		public function wkmp_load_plugin() {
			$this->endpoints = apply_filters(
				'wkmp_seller_wc_endpoints',
				array(
					'dashboard'        => get_option( '_wkmp_dashboard_endpoint', 'vendor-dashboard' ),
					'product-list'     => get_option( '_wkmp_product_list_endpoint', 'vendor-products' ),
					'add-product'      => get_option( '_wkmp_add_product_endpoint', 'vendor-add-product' ),
					'edit-product'     => get_option( '_wkmp_edit_product_endpoint', 'vendor-edit-product' ),
					'order-history'    => get_option( '_wkmp_order_history_endpoint', 'vendors-orders' ),
					'transactions'     => get_option( '_wkmp_transaction_endpoint', 'vendor-transactions' ),
					'profile'          => get_option( '_wkmp_profile_endpoint', 'vendor-profile' ),
					'notifications'    => get_option( '_wkmp_notification_endpoint', 'vendor-notifications' ),
					'shop-followers'   => get_option( '_wkmp_shop_follower_endpoint', 'vendor-shop-followers' ),
					'asktoadmin'       => get_option( '_wkmp_asktoadmin_endpoint', 'vendor-asktoadmin' ),
					'seller_product'   => get_option( '_wkmp_seller_product_endpoint', 'vendor-products' ),
					'seller_store'     => get_option( '_wkmp_store_endpoint', 'vendor-store' ),
					'seller_feedbacks' => get_option( '_wkmp_feedbacks_endpoint', 'vendor-feedbacks' ),
					'add_feedback'     => get_option( '_wkmp_add_feedback_endpoint', 'add-feedback' ),
					'favorite_seller'  => get_option( '_wkmp_favorite_seller_endpoint', 'favorite-vendors' ),
					'withdrawal'       => get_option( '_wkmp_withdrawal_endpoint', 'vendor-withdrawal' ),
				)
			);

			Includes\WKMP_File_Handler::get_instance();
		}

		/**
		 * Show wc not installed notice.
		 *
		 * @return void
		 */
		public function wkmp_show_wc_not_installed_notice() {
			$plugin = defined( 'WC_PLUGIN_BASENAME' ) ? WC_PLUGIN_BASENAME : 'woocommerce/woocommerce.php';

			$activate_wc_url = wp_nonce_url( 'plugins.php?action=activate&amp;plugin=' . $plugin . '&amp;plugin_status=all&amp;paged=1&amp;s', 'activate-plugin_' . $plugin );
			$message         = wp_sprintf( /* Translators: %1$s Marketplace Plugin Name, %2$s: Woocommerce Activation link, %3$s: Closing anchor. */ esc_html__( '%1$s plugin depends on the latest version of WooCommerce. %2$s Click Here to Activate it Now %3$s', 'wk-marketplace' ), '<b>Marketplace for WooCommerce</b>', '<a href=' . esc_url( $activate_wc_url ) . '>', '<a>' );

			if ( ! wkmp_is_woocommerce_installed() ) {
				$install_wc_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ), 'install-plugin_woocommerce' );

				$message = wp_sprintf( /* Translators: %1$s Marketplace Plugin Name, %2$s: Woocommerce Install link, %3$s: Closing anchor. */ esc_html__( '%1$s plugin depends on the latest version of WooCommerce. %2$s Click Here to Install it Now %3$s', 'wk-marketplace' ), '<b>Marketplace for WooCommerce</b>', '<a href=' . esc_url( $install_wc_url ) . '>', '<a>' );
			}

			\WKPU_Updates::wkwc_show_admin_notice( $message, 'error' );
		}

		/**
		 * Seller login.
		 *
		 * @param string $user_login User login name.
		 * @param object $user WP_User object.
		 *
		 * @hooked 'wp_login' action hook.
		 */
		public function wkmp_seller_login( $user_login, $user ) {
			if ( in_array( 'wk_marketplace_seller', $user->roles, true ) ) {
				$current_dash = get_user_meta( $user->ID, 'wkmp_seller_backend_dashboard', true );
				if ( get_user_meta( $user->ID, 'show_admin_bar_front', true ) ) {
					update_user_meta( $user->ID, 'show_admin_bar_front', false );
				}

				if ( ! empty( $current_dash ) ) {
					$this->wkmp_add_role_cap( $user->ID );
					$this->seller_url = esc_url( admin_url( 'admin.php?page=seller' ) );
				} else {
					$this->wkmp_remove_role_cap( $user->ID );
					$this->seller_url = apply_filters( 'wkmp_seller_login_redirect_url', esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . get_option( '_wkmp_dashboard_endpoint', 'vendor-dashboard' ) ) );
					update_user_meta( $user->ID, 'wkmp_seller_backend_dashboard', null );
				}
				add_filter( 'login_redirect', array( $this, 'wkmp_redirect_seller' ), 10 );
			}
		}

		/**
		 * Redirect seller.
		 *
		 * @return string
		 */
		public function wkmp_redirect_seller() {
			return $this->seller_url;
		}

		/**
		 * Add cap.
		 *
		 * @param int $user_id User id.
		 */
		public function wkmp_add_role_cap( $user_id ) {
			$user = get_user_by( 'ID', $user_id );

			if ( $user instanceof \WP_User ) {
				$user->add_cap( 'manage_woocommerce' );
				$user->add_cap( 'edit_others_shop_orders' );
				$user->add_cap( 'read_product' );
				$user->add_cap( 'edit_product' );
				$user->add_cap( 'delete_product' );
				$user->add_cap( 'edit_products' );
				$user->add_cap( 'publish_products' );
				$user->add_cap( 'read_private_products' );
				$user->add_cap( 'delete_products' );
				$user->add_cap( 'edit_published_products' );
				$user->add_cap( 'assign_product_terms' );
			}
		}

		/**
		 * Remove cap.
		 *
		 * @param int $user_id User id.
		 */
		public function wkmp_remove_role_cap( $user_id ) {
			$user = get_user_by( 'ID', $user_id );

			if ( $user instanceof \WP_User ) {
				$user->remove_cap( 'manage_woocommerce' );
				$user->remove_cap( 'edit_others_shop_orders' );
				$user->remove_cap( 'read_product' );
				$user->remove_cap( 'delete_products' );
				$user->remove_cap( 'edit_published_products' );
				$user->remove_cap( 'assign_product_terms' );
			}
		}

		/**
		 * Check User is Seller.
		 *
		 * @param int $user_id User ID.
		 *
		 * @return bool
		 */
		public function wkmp_user_is_seller( $user_id ) {
			$seller_user_id = 0;

			if ( ! empty( get_user_by( 'ID', $user_id ) ) ) {
				$seller_user_id = $this->general_query->wkmp_check_if_seller( $user_id );
			}

			return ( $seller_user_id > 0 );
		}

		/**
		 * Check current page is seller.
		 *
		 * @param array $query_vars Query vars.
		 *
		 * @return bool
		 */
		public function wkmp_is_seller_page( $query_vars = array() ) {
			global $wp;

			$query_vars = empty( $query_vars ) ? $wp->query_vars : $query_vars;
			$query_vars = empty( $query_vars ) ? array() : $query_vars;

			if ( is_page( $this->seller_page_slug ) ) {
				return true;
			}

			if ( ! empty( $query_vars ) && ( count( array_intersect( $query_vars, $this->endpoints ) ) > 0 || count( array_intersect( array_keys( $query_vars ), $this->endpoints ) ) > 0 ) ) {
				return true;
			}

			return apply_filters( 'wkmp_wcml_is_seller_page', false );
		}

		/**
		 * Get seller id by shop address.
		 *
		 * @param String $shop_address Shop Address.
		 *
		 * @return int
		 */
		public function wkmp_get_seller_id_by_shop_address( $shop_address ) {
			return $this->general_query->wkmp_get_seller_id_by_shop_address( $shop_address );
		}

		/**
		 * Get seller id by shop name.
		 *
		 * @param string $shop_name Shop Name.
		 *
		 * @return int
		 */
		public function wkmp_get_seller_id_by_shop_name( $shop_name ) {
			return $this->general_query->wkmp_get_seller_id_by_shop_name( $shop_name );
		}

		/**
		 * Get Seller Information by ID.
		 *
		 * @param int $seller_id Seller ID.
		 *
		 * @return object
		 */
		public function wkmp_get_seller_info( $seller_id ) {
			$seller_info = array();

			if ( $this->wkmp_user_is_seller( $seller_id ) ) {
				$seller_info = new stdClass();
				$info        = get_user_by( 'ID', $seller_id );
				$meta        = get_user_meta( $seller_id, '', true );

				$seller_info        = $info->data;
				$seller_info->caps  = isset( $info->caps ) ? $info->caps : array();
				$seller_info->roles = isset( $info->roles ) ? $info->roles : array();

				foreach ( $meta as $key => $value ) {
					$seller_info->$key = $value[0];
				}

				$banner_id    = empty( $seller_info->_thumbnail_id_shop_banner ) ? 0 : $seller_info->_thumbnail_id_shop_banner;
				$shop_logo_id = empty( $seller_info->_thumbnail_id_company_logo ) ? 0 : $seller_info->_thumbnail_id_company_logo;
				$avatar_id    = empty( $seller_info->_thumbnail_id_avatar ) ? 0 : $seller_info->_thumbnail_id_avatar;

				$seller_info->shop_logo   = $this->wkmp_get_seller_shop_image( $seller_id, array( 'image_id' => $shop_logo_id ) );
				$seller_info->shop_banner = $this->wkmp_get_seller_shop_image(
					$seller_id,
					array(
						'type'     => 'banner',
						'image_id' => $banner_id,
					)
				);

				$seller_info->avatar_image = $this->wkmp_get_seller_shop_image(
					$seller_id,
					array(
						'type'     => 'avatar',
						'image_id' => $avatar_id,
					)
				);

				// Adding generic shop_name if it is empty.
				if ( empty( $seller_info->shop_name ) ) {
					$seller_info->shop_name = wp_sprintf( /* translators: %d: Seller id. */ esc_html__( 'Vendor %d', 'wk-marketplace' ), $seller_id );
				}

				// Adding generic shop_url if it is empty.
				if ( empty( $seller_info->shop_address ) ) {
					$seller_info->shop_address = $info->user_login;
				}

				$seller_info = $this->wkmp_add_seller_missing_fields( $seller_info );
			}

			return $seller_info;
		}

		/**
		 * Get the Pagination
		 *
		 * @param int    $total Total items.
		 * @param int    $page Which page.
		 * @param int    $limit How many items display on single page.
		 * @param string $url Page URL.
		 *
		 * @return array $data Pagination info
		 */
		public function wkmp_get_pagination( $total, $page, $limit, $url ) {
			$data = array();
			$url .= '/page/{page}';

			$pagination        = WKMP_Pagination::get_instance();
			$pagination->total = $total;
			$pagination->page  = $page;
			$pagination->limit = $limit;
			$pagination->url   = $url;

			$data['pagination'] = $pagination->wkmp_render();

			$data['results'] = '<p class="wkmp-result-count">' . sprintf( /* translators: %d total, %d limit, %d offset. */ esc_html__( 'Showing %1$d to %2$d of %3$d (%4$d Pages)', 'wk-marketplace' ), ( $total ) ? ( ( $page - 1 ) * $limit ) + 1 : 0, ( ( ( $page - 1 ) * $limit ) > ( $total - $limit ) ) ? $total : ( ( ( $page - 1 ) * $limit ) + $limit ), $total, ceil( $total / $limit ) ) . '</p>';

			return $data;
		}

		/**
		 * To get first admin user id. It will return smallest admin user id on the site.
		 *
		 * @return int
		 */
		public function wkmp_get_first_admin_user_id() {
			// Find and return first admin user id.
			$first_admin_user_id = 0;
			$admin_users         = get_users(
				array(
					'role'    => 'administrator',
					'orderby' => 'ID',
					'order'   => 'ASC',
					'number'  => 1,
				)
			);

			if ( count( $admin_users ) > 0 && $admin_users[0] instanceof \WP_User ) {
				$first_admin_user_id = $admin_users[0]->ID;
			}

			return $first_admin_user_id;
		}

		/**
		 * May be create missing MP tables if it was not created during activation due to any reason (like fatal error on site)
		 *
		 * @hooked 'admin_init' Action hook.
		 */
		public function wkmp_maybe_create_missing_tables() {
			$get_db_version = get_option( '_wkmp_db_version', '0.0.0' );

			if ( version_compare( WKMP_CORE_DB_VERSION, $get_db_version, '>' ) ) {
				$schema_handler = WKMP_Install::get_instance();
				$schema_handler->wkmp_create_schema();
			}
		}

		/**
		 * Check User is Customer.
		 *
		 * @param int $customer_id User ID.
		 *
		 * @return bool
		 */
		public function wkmp_user_is_customer( $customer_id ) {
			$response = false;

			if ( $customer_id > 0 ) {
				$customer_user = get_user_by( 'ID', $customer_id );
				$cust_roles    = ( $customer_user instanceof \WP_User && isset( $customer_user->roles ) ) ? $customer_user->roles : array();
				$allowed_roles = array( 'customer', 'subscriber' );

				if ( count( array_intersect( $allowed_roles, $cust_roles ) ) > 0 && ! in_array( 'wk_marketplace_seller', $cust_roles, true ) && ! $this->wkmp_user_is_pending_seller( $customer_id ) ) {
					$response = true;
				}
			}

			return $response;
		}

		/**
		 * To check if current page belongs to WooCommerce pages.
		 *
		 * @return false
		 */
		public function wkmp_is_woocommerce_page() {
			if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_wc_endpoint_url() || is_product_tag() || is_checkout_pay_page() || is_view_order_page() || is_edit_account_page() || is_order_received_page() ) {
				return true;
			}

			return false;
		}

		/**
		 * Remove 'Home' menu from WooCommerce if seller backend dashboard.
		 *
		 * @hooked 'admin_menu' action hook.
		 *
		 * @return void
		 */
		public function wkmp_remove_home_menu_wc_admin() {
			$seller_id = get_current_user_id();
			if ( $this->wkmp_user_is_seller( $seller_id ) ) {
				remove_submenu_page( 'woocommerce', 'wc-admin' );

				if ( 'disabled' === get_option( 'woocommerce_ship_to_countries', false ) ) {
					remove_submenu_page( 'woocommerce', 'wc-settings' );
				}
			}
		}

		/**
		 * Check if User is pending seller to approve.
		 *
		 * @param int $customer_id User ID.
		 *
		 * @return bool
		 */
		public function wkmp_user_is_pending_seller( $customer_id = 0 ) {
			$response    = false;
			$customer_id = ( $customer_id > 0 ) ? $customer_id : get_current_user_id();

			if ( $customer_id > 0 ) {
				$seller_id = $this->general_query->wkmp_get_pending_seller_id( $customer_id );
				$response  = ( $seller_id > 0 );
			}

			return $response;
		}

		/**
		 * To get common table data for seller separate dashboard and and front order history.
		 *
		 * @param array $filter_data Filter data.
		 *
		 * @return array
		 */
		public function wkmp_get_seller_order_table_data( $filter_data ) {
			$table_data = $this->general_query->wkmp_get_seller_order_data( $filter_data );

			return apply_filters( 'wkmp_seller_order_table_data', $table_data );
		}

		/**
		 * Get parsed seller info.
		 *
		 * @param int   $seller_id Seller id.
		 * @param array $posted_data Posted data.
		 *
		 * @return array
		 */
		public function wkmp_get_parsed_seller_info( $seller_id, $posted_data = array() ) {
			$seller_info = array();

			$field_keys = apply_filters(
				'wkmp_seller_default_meta_fields',
				array(
					'wkmp_username',
					'wkmp_seller_email',
					'wkmp_first_name',
					'wkmp_last_name',
					'wkmp_shop_name',
					'wkmp_shop_url',
					'wkmp_about_shop',
					'wkmp_shop_address_1',
					'wkmp_shop_address_2',
					'wkmp_shop_city',
					'wkmp_shop_postcode',
					'wkmp_shop_phone',
					'wkmp_shop_country',
					'wkmp_shop_state',
					'wkmp_payment_details',
					'wkmp_display_banner',
					'wkmp_avatar_id',
					'wkmp_logo_id',
					'wkmp_banner_id',
					'wkmp_avatar_file',
					'wkmp_logo_file',
					'wkmp_banner_file',
					'wkmp_facebook',
					'wkmp_instagram',
					'wkmp_twitter',
					'wkmp_linkedin',
					'wkmp_youtube',
				)
			);

			foreach ( $field_keys as $field_key ) {
				$seller_info[ $field_key ] = '';
			}

			if ( $this->wkmp_user_is_seller( $seller_id ) ) {
				$seller_user_obj = get_user_by( 'ID', $seller_id );
				$user_meta       = get_user_meta( $seller_id );

				$shop_slug = $this->wkmp_get_seller_store_address( $seller_id );

				$seller_info['wkmp_seller_id']       = $seller_id;
				$seller_info['wkmp_first_name']      = empty( $posted_data['wkmp_first_name'] ) ? ( empty( $user_meta['first_name'][0] ) ? '' : $user_meta['first_name'][0] ) : $posted_data['wkmp_first_name'];
				$seller_info['wkmp_last_name']       = empty( $posted_data['wkmp_last_name'] ) ? ( empty( $user_meta['last_name'][0] ) ? '' : $user_meta['last_name'][0] ) : $posted_data['wkmp_last_name'];
				$seller_info['wkmp_shop_name']       = empty( $posted_data['wkmp_shop_name'] ) ? ( empty( $user_meta['shop_name'][0] ) ? '' : $user_meta['shop_name'][0] ) : $posted_data['wkmp_shop_name'];
				$seller_info['wkmp_shop_url']        = empty( $posted_data['wkmp_shop_url'] ) ? $shop_slug : $posted_data['wkmp_shop_url'];
				$seller_info['wkmp_about_shop']      = empty( $posted_data['wkmp_about_shop'] ) ? ( empty( $user_meta['about_shop'][0] ) ? '' : $user_meta['about_shop'][0] ) : $posted_data['wkmp_about_shop'];
				$seller_info['wkmp_shop_address_1']  = empty( $posted_data['wkmp_shop_address_1'] ) ? ( empty( $user_meta['billing_address_1'][0] ) ? '' : $user_meta['billing_address_1'][0] ) : $posted_data['wkmp_shop_address_1'];
				$seller_info['wkmp_shop_address_2']  = empty( $posted_data['wkmp_shop_address_2'] ) ? ( empty( $user_meta['billing_address_2'][0] ) ? '' : $user_meta['billing_address_2'][0] ) : $posted_data['wkmp_shop_address_2'];
				$seller_info['wkmp_shop_city']       = empty( $posted_data['wkmp_shop_city'] ) ? ( empty( $user_meta['billing_city'][0] ) ? '' : $user_meta['billing_city'][0] ) : $posted_data['wkmp_shop_city'];
				$seller_info['wkmp_shop_postcode']   = empty( $posted_data['wkmp_shop_postcode'] ) ? ( empty( $user_meta['billing_postcode'][0] ) ? '' : $user_meta['billing_postcode'][0] ) : $posted_data['wkmp_shop_postcode'];
				$seller_info['wkmp_shop_phone']      = empty( $posted_data['wkmp_shop_phone'] ) ? ( empty( $user_meta['billing_phone'][0] ) ? '' : $user_meta['billing_phone'][0] ) : $posted_data['wkmp_shop_phone'];
				$seller_info['wkmp_shop_country']    = empty( $posted_data['wkmp_shop_country'] ) ? ( empty( $user_meta['billing_country'][0] ) ? '' : $user_meta['billing_country'][0] ) : $posted_data['wkmp_shop_country'];
				$seller_info['wkmp_shop_state']      = empty( $posted_data['wkmp_shop_state'] ) ? ( empty( $user_meta['billing_state'][0] ) ? '' : $user_meta['billing_state'][0] ) : $posted_data['wkmp_shop_state'];
				$seller_info['wkmp_payment_details'] = empty( $posted_data['wkmp_payment_details'] ) ? ( empty( $user_meta['mp_seller_payment_details'][0] ) ? '' : $user_meta['mp_seller_payment_details'][0] ) : $posted_data['wkmp_payment_details'];
				$seller_info['wkmp_display_banner']  = empty( $posted_data['wkmp_display_banner'] ) ? ( empty( $user_meta['shop_banner_visibility'][0] ) ? '' : $user_meta['shop_banner_visibility'][0] ) : $posted_data['wkmp_display_banner'];

				$seller_info['wkmp_facebook']  = empty( $posted_data['wkmp_facebook'] ) ? ( empty( $user_meta['social_facebook'][0] ) ? '' : $user_meta['social_facebook'][0] ) : $posted_data['wkmp_facebook'];
				$seller_info['wkmp_instagram'] = empty( $posted_data['wkmp_instagram'] ) ? ( empty( $user_meta['social_instagram'][0] ) ? '' : $user_meta['social_instagram'][0] ) : $posted_data['wkmp_instagram'];
				$seller_info['wkmp_twitter']   = empty( $posted_data['wkmp_twitter'] ) ? ( empty( $user_meta['social_twitter'][0] ) ? '' : $user_meta['social_twitter'][0] ) : $posted_data['wkmp_twitter'];
				$seller_info['wkmp_linkedin']  = empty( $posted_data['wkmp_linkedin'] ) ? ( empty( $user_meta['social_linkedin'][0] ) ? '' : $user_meta['social_linkedin'][0] ) : $posted_data['wkmp_linkedin'];
				$seller_info['wkmp_youtube']   = empty( $posted_data['wkmp_youtube'] ) ? ( empty( $user_meta['social_youtube'][0] ) ? '' : $user_meta['social_youtube'][0] ) : $posted_data['wkmp_youtube'];

				$seller_info['wkmp_seller_email'] = empty( $posted_data['wkmp_seller_email'] ) ? ( empty( $seller_user_obj->user_email ) ? '' : $seller_user_obj->user_email ) : $posted_data['wkmp_seller_email'];
				$seller_info['wkmp_username']     = empty( $posted_data['wkmp_username'] ) ? ( empty( $seller_user_obj->user_login ) ? '' : $seller_user_obj->user_login ) : $posted_data['wkmp_username'];

				$seller_info['wkmp_avatar_id'] = empty( $user_meta['_thumbnail_id_avatar'][0] ) ? ( empty( $posted_data['wkmp_avatar_id'] ) ? '' : $posted_data['wkmp_avatar_id'] ) : $user_meta['_thumbnail_id_avatar'][0];
				$seller_info['wkmp_logo_id']   = empty( $user_meta['_thumbnail_id_company_logo'][0] ) ? ( empty( $posted_data['wkmp_logo_id'] ) ? '' : $posted_data['wkmp_logo_id'] ) : $user_meta['_thumbnail_id_company_logo'][0];
				$seller_info['wkmp_banner_id'] = empty( $user_meta['_thumbnail_id_shop_banner'][0] ) ? ( empty( $posted_data['wkmp_banner_id'] ) ? '' : $posted_data['wkmp_banner_id'] ) : $user_meta['_thumbnail_id_shop_banner'][0];

				$seller_info['wkmp_logo_file']   = $this->wkmp_get_seller_shop_image( $seller_id, array( 'image_id' => $seller_info['wkmp_logo_id'] ) );
				$seller_info['wkmp_avatar_file'] = $this->wkmp_get_seller_shop_image(
					$seller_id,
					array(
						'type'     => 'user',
						'image_id' => $seller_info['wkmp_avatar_id'],
					)
				);
				$seller_info['wkmp_banner_file'] = $this->wkmp_get_seller_shop_image(
					$seller_id,
					array(
						'type'     => 'banner',
						'size'     => array( 750, 320 ),
						'image_id' => $seller_info['wkmp_banner_id'],
					)
				);
			}

			return apply_filters( 'wkmp_return_parsed_seller_info', $seller_info, $seller_id, $posted_data );
		}

		/**
		 * Returning WC registered endpoints.
		 *
		 * @return array
		 */
		public function wkmp_get_wc_registered_endpoints() {
			$this->wc_endpoints = apply_filters(
				'wkmp_wc_registered_endpoints',
				array(
					'dashboard',
					get_option( 'woocommerce_myaccount_orders_endpoint', 'orders' ),
					get_option( 'woocommerce_myaccount_downloads_endpoint', 'downloads' ),
					get_option( 'woocommerce_myaccount_edit_address_endpoint', 'edit-address' ),
					get_option( 'woocommerce_myaccount_payment_methods_endpoint', 'payment-methods' ),
					get_option( 'woocommerce_myaccount_edit_account_endpoint', 'edit-account' ),
					get_option( 'woocommerce_logout_endpoint', 'customer-logout' ),
					get_option( 'woocommerce_checkout_pay_endpoint', 'order-pay' ),
					get_option( 'woocommerce_checkout_order_received_endpoint', 'order-received' ),
					get_option( 'woocommerce_myaccount_view_order_endpoint', 'view-order' ),
					get_option( 'woocommerce_myaccount_lost_password_endpoint', 'lost-password' ),
					get_option( 'woocommerce_myaccount_add_payment_method_endpoint', 'add-payment-method' ),
					get_option( 'woocommerce_myaccount_delete_payment_method_endpoint', 'delete-payment-method' ),
					get_option( 'woocommerce_myaccount_set_default_payment_method_endpoint', 'set-default-payment-method' ),
				)
			);
			return $this->wc_endpoints;
		}

		/**
		 * Get seller store URL.
		 *
		 * @param  int $seller_id Seller id.
		 *
		 * @return string
		 */
		public function wkmp_get_seller_store_url( $seller_id ) {
			$show_new_store = apply_filters( 'wkmp_show_new_seller_store_url', false, $seller_id );
			$url            = get_permalink( get_page_by_path( $this->seller_page_slug ) );

			if ( empty( $show_new_store ) ) {
				$url .= get_option( '_wkmp_store_endpoint', 'vendor-store' ) . '/';
			}

			$shopurl_visibility = get_option( 'wkmp_shop_url_visibility', 'required' );
			$no_slug            = true;
			$shop_slug          = $this->wkmp_get_seller_store_address( $seller_id );

			if ( 'remove' !== $shopurl_visibility ) {
				if ( ! empty( $shop_slug ) ) {
					$url    .= $shop_slug;
					$no_slug = false;
				}
			}

			if ( $no_slug ) {
				$url .= $seller_id;
			}

			return apply_filters( 'wkmp_update_seller_profile_url', $url, $seller_id, $shop_slug );
		}

		/**
		 * Get seller store slug.
		 *
		 * @param  int $seller_id Seller id.
		 *
		 * @return string
		 */
		public function wkmp_get_seller_store_address( $seller_id ) {
			$shop_slug = get_user_meta( $seller_id, 'shop_address', true );
			if ( empty( $shop_slug ) ) {
				$seller_user = get_user_by( 'ID', $seller_id );
				$shop_slug   = empty( $seller_user->user_login ) ? $seller_id : $seller_user->user_login;
			}

			return apply_filters( 'wkmp_seller_shop_slug', $shop_slug, $seller_id );
		}

		/**
		 * Get display name of a user.
		 *
		 * @param int           $user_id User id.
		 * @param object|string $user User object.
		 * @param string        $display_type Name display type e.g. 'full'|'nick,'store_name'.
		 * @param string        $default_name Default name.
		 *
		 * @return string
		 */
		public function wkmp_get_user_display_name( $user_id = 0, $user = '', $display_type = 'full', $default_name = '' ) {
			$display_name = empty( $default_name ) ? __( 'Anonymous User', 'wk-marketplace' ) : $default_name;
			$user_id      = ( empty( $user_id ) && ! $user instanceof \WP_User ) ? get_current_user_id() : $user_id;

			if ( empty( $user ) || ( ! empty( $user ) && ! $user instanceof \WP_User ) && $user_id > 0 ) {
				$user = get_user_by( 'ID', $user_id );
			}

			if ( is_a( $user, 'WP_User' ) ) {
				if ( 'nick' === $display_type ) {
					$display_name = empty( $user->user_nicename ) ? $user->display_name : $user->user_nicename;
				} elseif ( 'email' === $display_type ) {
					$display_name = $user->user_email;
				} elseif ( 'shop_name' === $display_type ) {
					$display_name = get_the_author_meta( 'shop_name', $user_id );
				} else {
					$display_name  = empty( $user->first_name ) ? get_the_author_meta( 'first_name', $user_id ) : $user->first_name;
					$display_name .= empty( $display_name ) ? '' : ( empty( $user->last_name ) ? ' ' . get_the_author_meta( 'last_name', $user_id ) : ' ' . $user->last_name );
					$display_name  = empty( $display_name ) ? $user->display_name : $display_name;
					$display_name  = empty( $display_name ) ? $user->user_nicename : $display_name;
					$display_name  = empty( $display_name ) ? $user->user_login : $display_name;
				}
			}

			return apply_filters( 'wkmp_get_user_display_name', $display_name, $user_id );
		}

		/**
		 * Get seller default data.
		 *
		 * @param object $seller_info Seller info.
		 *
		 * @return object
		 */
		public function wkmp_add_seller_missing_fields( $seller_info ) {
			if ( empty( $seller_info ) ) {
				$seller_info = new stdClass();
			}

			$default_info_keys = array(
				'billing_address_1',
				'billing_address_2',
				'billing_city',
				'billing_company',
				'billing_country',
				'billing_state',
				'billing_email',
				'billing_phone',
				'shipping_address_1',
				'shipping_address_2',
				'shipping_city',
				'shipping_company',
				'shipping_country',
				'shipping_state',
				'shop_name',
				'shop_banner_visibility',
				'shop_address',
				'about_shop',
				'social_facebook',
				'social_instagram',
				'social_linkedin',
				'social_twitter',
				'social_youtube',
			);

			foreach ( $default_info_keys as $key ) {
				if ( ! isset( $seller_info->{$key} ) ) {
					$seller_info->{$key} = '';
				}
			}

			return $seller_info;
		}

		/**
		 * Log function for debugging.
		 *
		 * @param mixed  $message Message string or array.
		 * @param array  $context Additional parameter, like file name 'source'.
		 * @param string $level One of the following:
		 *     'emergency': System is unusable.
		 *     'alert': Action must be taken immediately.
		 *     'critical': Critical conditions.
		 *     'error': Error conditions.
		 *     'warning': Warning conditions.
		 *     'notice': Normal but significant condition.
		 *     'info': Informational messages.
		 *     'debug': Debug-level messages.
		 */
		public function log( $message, $context = array(), $level = 'info' ) {
			if ( function_exists( 'wkmp_wc_log' ) ) {
				wkmp_wc_log( $message, $context, $level );
			}
		}

		/**
		 * Display All settings tabs for addons.
		 *
		 * @param array  $tabs Setting tabs.
		 * @param string $title Page title.
		 * @param string $icon Module icon.
		 *
		 * @since 5.3.0
		 */
		public function create_settings_tabs( $tabs = array(), $title = '', $icon = '' ) {
			\WKPU_Updates::wkpu_create_setting_tabs( $tabs, $title, $icon );
		}

		/**
		 * Validate image.
		 *
		 * @param array $file File.
		 *
		 * @return string
		 */
		public function wkmp_validate_image( $file ) {
			$img_error = '';

			if ( isset( $file['size'] ) && $file['size'] > wp_max_upload_size() ) {
				$img_error = esc_html__( 'File size too large ', 'wk-marketplace' ) . '[ <= ' . number_format( wp_max_upload_size() / 1048576 ) . ' MB ]';
			}

			$file_type = $this->wkmp_get_mime_type( $file );

			$allowed_types = array(
				'image/png',
				'image/jpeg',
				'image/jpg',
				'image/webp',
				'image/gif',
			);

			if ( ! $img_error && ! in_array( $file_type, $allowed_types, true ) ) {
				$img_error = esc_html__( 'Upload valid image only', 'wk-marketplace' ) . '[ png, jpeg, jpg, webp, gif ]';
			}

			return $img_error;
		}

		/**
		 * Custom Mime type content function if extension not installed on server.
		 * Or php version not supporting this function.
		 * Or issue due to incorrect php.ini file on client site.
		 *
		 * @param array $filename File name.
		 *
		 * @return string
		 */
		public function wkmp_get_mime_type( $filename ) {
			$mime_types = array(
				// Images.
				'png'  => 'image/png',
				'webp' => 'image/webp',
				'jpe'  => 'image/jpeg',
				'jpeg' => 'image/jpeg',
				'jpg'  => 'image/jpeg',
				'gif'  => 'image/gif',
				'bmp'  => 'image/bmp',
				'ico'  => 'image/vnd.microsoft.icon',
				'tiff' => 'image/tiff',
				'tif'  => 'image/tiff',
				'svg'  => 'image/svg+xml',
				'svgz' => 'image/svg+xml',
			);

			$file_name = empty( $filename['tmp_name'] ) ? '' : $filename['tmp_name'];
			$value     = empty( $file_name ) ? array() : explode( '.', $file_name );

			if ( is_iterable( $value ) && count( $value ) < 2 ) {
				$file_name = empty( $filename['name'] ) ? '' : $filename['name'];
				$value     = empty( $file_name ) ? array() : explode( '.', $file_name );
			}

			$ext = strtolower( array_pop( $value ) );

			if ( array_key_exists( $ext, $mime_types ) ) {
				return $mime_types[ $ext ];
			} elseif ( function_exists( 'finfo_open' ) && file_exists( $file_name ) ) {
				$finfo    = finfo_open( FILEINFO_MIME );
				$mimetype = finfo_file( $finfo, $file_name );
				finfo_close( $finfo );
				return $mimetype;
			}

			return 'application/octet-stream';
		}

		/**
		 * Returning formatted html.
		 *
		 * @param float $total Total amount.
		 * @param bool  $show_thousand Show thousand.
		 *
		 * @return string
		 */
		public function get_formatted_price_html( $total, $show_thousand = true ) {
			$currency_pos    = get_option( 'woocommerce_currency_pos' );
			$currency        = get_woocommerce_currency_symbol();
			$formatted_total = number_format( $total, 2 );

			if ( $show_thousand && $total > 1000 ) {
				$formatted_total = number_format( $total / 1000, 2 ) . 'K';
			}

			$html = '';

			if ( 'left' === $currency_pos || 'left_space' === $currency_pos ) {
				$html .= '<sup>' . esc_html( $currency ) . '</sup>';
				$html .= ( 'left_space' === $currency_pos ) ? '&nbsp;' : '';
				$html .= esc_html( $formatted_total );
			} else {
				$html .= esc_html( $formatted_total );
				$html .= ( 'right_space' === $currency_pos ) ? '&nbsp;' : '';
				$html .= '<sup>' . esc_html( $currency ) . '</sup>';
			}

			return $html;
		}

		/**
		 * Get seller shop address.
		 *
		 * @param int    $seller_id Seller id.
		 * @param object $seller_info Seller info.
		 *
		 * @return string
		 */
		public function wkmp_get_seller_shop_full_address( $seller_id, $seller_info = '' ) {
			if ( empty( $seller_info ) ) {
				$seller_info = $this->wkmp_get_seller_info( $seller_id );
			}
			$address  = empty( $seller_info->billing_address_1 ) ? '' : $seller_info->billing_address_1;
			$address .= empty( $seller_info->billing_address_2 ) ? '' : ' ' . $seller_info->billing_address_2;
			$address .= empty( $seller_info->billing_city ) ? '' : ' ' . $seller_info->billing_city;
			$address .= empty( $seller_info->billing_state ) ? '' : '<br>' . $seller_info->billing_state;
			$address .= empty( $seller_info->billing_country ) ? '' : ' (' . $seller_info->billing_country . ')';
			$address .= empty( $seller_info->billing_postcode ) ? '' : ' ' . $seller_info->billing_postcode;

			return $address;
		}

		/**
		 * Get seller shop related images.
		 *
		 * @param int   $seller_id Seller id.
		 * @param array $args Image Args.
		 * type: Image Type -> user, shop, banner.
		 * size: Image size. full, thumbnail.
		 * image_id: Image attachment id.
		 *
		 * @return string
		 */
		public function wkmp_get_seller_shop_image( $seller_id, $args = array() ) {
			$image_id = ! empty( $args['image_id'] ) ? $args['image_id'] : '';
			$type     = ! empty( $args['type'] ) ? $args['type'] : 'shop';
			$size     = ! empty( $args['size'] ) ? $args['size'] : 'full';

			if ( empty( $image_id ) ) {
				$meta_key = ( 'user' === $type ) ? '_thumbnail_id_avatar' : '_thumbnail_id_company_logo';
				$meta_key = ( 'banner' === $type ) ? '_thumbnail_id_shop_banner' : $meta_key;
				$image_id = get_user_meta( $seller_id, $meta_key, true );
			}

			if ( ! empty( $image_id ) ) {
				$image_src = wp_get_attachment_image_src( $image_id, $size );
				$image_src = ( ! empty( $image_src ) && is_array( $image_src ) && count( $image_src ) > 0 ) ? $image_src[0] : '';

				if ( ! empty( $image_src ) ) {
					return $image_src;
				}
			}

			$image_name = ( 'user' === $type ) ? 'generic-male' : 'shop-logo';
			$image_name = ( 'banner' === $type ) ? 'mp-banner' : $image_name;

			return WKMP_PLUGIN_URL . 'assets/images/' . $image_name . '.png';
		}
	}
}
