<?php
/**
 * Admin End Functions
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Admin;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Helper;
use WkMarketplace\Helper\Common as HelperCommon; // Core common helper class.
use WkMarketplace\Templates\Admin as AdminTemplates;
use WkMarketplace\Helper as Form;
use WkMarketplacePro\Helper\Common;
use WkMarketplace\Includes;

if ( ! class_exists( 'WKMP_Admin_Functions_Pro' ) ) {
	/**
	 * Admin hooks class
	 */
	class WKMP_Admin_Functions_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Tabs.
		 *
		 * @var $sec
		 */
		protected static $tabs = array();

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			self::$tabs = array( 'wk-marketplace', 'wk-marketplace-products', 'wk-marketplace-feedback', 'wk-marketplace-queries', 'wk-marketplace-settings', 'wk-marketplace-notifications', 'wk-marketplace-news' );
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

		/**
		 * Register Options
		 *
		 * @return void
		 */
		public function wkmp_pro_register_marketplace_options() {
			$general_settings = apply_filters(
				'wkmp_general_settings_group',
				array(
					'_wkmp_auto_approve_seller',
					'_wkmp_separate_seller_dashboard',
					'wkmp_shipping_option',
					'wkmp_seller_terms_page_id',
					'_wkmp_pro_deduct_discount_from',
					'_wkmp_default_fixed_commission',
					'_wkmp_vendor_myaccount_registration',
				)
			);

			register_setting( 'wkmp-product-settings-group', '_wkmp_allow_seller_to_publish' );

			foreach ( $general_settings as $general_setting ) {
				register_setting( 'wkmp-general-settings-group', $general_setting );
			}

			$analytics_settings = apply_filters(
				'wkmp_analytics_group_settings',
				array(
					'_wkmp_enable_google_analytics',
					'_wkmp_google_account_number',
					'_wkmp_pro_seller_analytics_allowed',
					'_wkmp_pro_enable_ga_event_view_item',
					'_wkmp_pro_enable_ga_purchase_event',
					'_wkmp_pro_analytics_debug',
				)
			);

			foreach ( $analytics_settings as $analytics_setting ) {
				register_setting( 'wkmp-google-analytics-settings-group', $analytics_setting );
			}

			$endpoint_settings = apply_filters(
				'wkmp_endpoint_settings',
				array(
					'_wkmp_dashboard_endpoint',
					'_wkmp_product_list_endpoint',
					'_wkmp_add_product_endpoint',
					'_wkmp_edit_product_endpoint',
					'_wkmp_order_history_endpoint',
					'_wkmp_transaction_endpoint',
					'_wkmp_withdrawal_endpoint',
					'_wkmp_notification_endpoint',
					'_wkmp_shipping_endpoint',
					'_wkmp_become_seller_endpoint',
					'_wkmp_admin_dashboard_endpoint',
					'_wkmp_profile_endpoint',
					'_wkmp_shop_follower_endpoint',
					'_wkmp_asktoadmin_endpoint',
					'_wkmp_seller_product_endpoint',
					'_wkmp_store_endpoint',
					'_wkmp_feedbacks_endpoint',
					'_wkmp_add_feedback_endpoint',
					'_wkmp_favorite_seller_endpoint',
					'_wkmp_admin_news_endpoint',
				)
			);

			foreach ( $endpoint_settings as $value ) {
				register_setting( 'wkmp-endpoint-settings-group', $value, array( $this, 'wkmp_pro_save_wc_endpoints' ) );
			}

			$endpoint_name_settings = apply_filters(
				'wkmp_endpoint_name_settings',
				array(
					'_wkmp_dashboard_endpoint_name',
					'_wkmp_product_list_endpoint_name',
					'_wkmp_add_product_endpoint_name',
					'_wkmp_edit_product_endpoint_name',
					'_wkmp_order_history_endpoint_name',
					'_wkmp_transaction_endpoint_name',
					'_wkmp_withdrawal_endpoint_name',
					'_wkmp_profile_endpoint_name',
					'_wkmp_shipping_endpoint_name',
					'_wkmp_become_seller_endpoint_name',
					'_wkmp_admin_dashboard_endpoint_name',
					'_wkmp_notification_endpoint_name',
					'_wkmp_shop_follower_endpoint_name',
					'_wkmp_asktoadmin_endpoint_name',
					'_wkmp_seller_product_endpoint_name',
					'_wkmp_store_endpoint_name',
					'_wkmp_feedbacks_endpoint_name',
					'_wkmp_add_feedback_endpoint_name',
					'_wkmp_favorite_seller_endpoint_name',
					'_wkmp_admin_news_endpoint_name',
				)
			);

			foreach ( $endpoint_name_settings as $value ) {
				register_setting( 'wkmp-endpoint-settings-group', $value );
			}

			$news_settings = apply_filters(
				'wkmp_pro_admin_news_settings_group',
				array(
					'_wkmp_pro_hide_news_from_sellers',
					'_wkmp_pro_show_news_from_date',
				)
			);

			foreach ( $news_settings as $news_setting ) {
				register_setting( 'wkmp-pro-admin-news-group', $news_setting );
			}

			register_setting( 'wkmp-product-settings-group', '_wkmp_pro_product_fulfillment_image', array( $this, 'wkmp_update_fulfillment_image' ) );
		}

		/**
		 * Admin end scripts.
		 *
		 * @param string $admin_page Amin page.
		 *
		 * @return void
		 */
		public function wkmp_pro_admin_scripts( $admin_page ) {
			$page_name   = \WKPU_Updates::wkwc_get_request_data( 'page' );
			$plugin_data = \WKPU_Updates::wp_pcc_get_plugin_data();

			wp_enqueue_script( 'wkmp-pro-admin-script', WKMP_PLUGIN_URL . 'build/assets/admin.js', array( 'wp-editor', 'wc-components' ), WKMP_SCRIPT_VERSION, true );

			wp_localize_script(
				'wkmp-pro-admin-script',
				'wkmp_pro_obj',
				array(
					'ajaxurl'       => admin_url( 'admin-ajax.php' ),
					'site_endpoint' => site_url(),
					'rest_url'      => esc_url_raw( rest_url() ),
					'nonce'         => wp_create_nonce( 'wp_rest' ),
				)
			);

			if ( get_option( '_wkmp_separate_seller_dashboard', false ) && get_user_meta( get_current_user_id(), 'wkmp_seller_backend_dashboard', true ) ) {
				$oid         = \WKPU_Updates::wkwc_get_request_data( 'oid', array( 'filter' => 'int' ) );
				$action_name = \WKPU_Updates::wkwc_get_request_data( 'action' );

				if ( is_admin() && $this->wkmp_pro_is_backend_seller_page( $page_name ) ) {
					wp_enqueue_style( 'wkmp-front-style-css', WKMP_PLUGIN_URL . 'build/front.css', array(), WKMP_SCRIPT_VERSION );
					wp_enqueue_style( 'wkmp-front-style', WKMP_PLUGIN_URL . 'build/style.css', array(), WKMP_SCRIPT_VERSION );
					wp_enqueue_style( 'wkmp-backend-style', WKMP_PLUGIN_URL . 'build/assets/backend.css', array(), WKMP_SCRIPT_VERSION );
					wp_register_script( 'jquery', '//code.jquery.com/jquery-2.2.4.min.js', array(), WKMP_SCRIPT_VERSION, true );
					wp_enqueue_script( 'jquery' );
					wp_enqueue_script( 'google_chart', 'https://www.gstatic.com/charts/loader.js', array(), WKMP_SCRIPT_VERSION, false );
					wp_enqueue_script( 'mp_chart_script', '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js', array(), WKMP_SCRIPT_VERSION, false );
				}

				if ( ( 'order-history' === $page_name && 'view' === $action_name && $oid > 0 ) || 'seller-profile' === $page_name ) {
					wp_enqueue_script( 'wc-select', plugins_url() . '/woocommerce/assets/js/select2/select2.min.js', array(), WKMP_SCRIPT_VERSION, true );
					wp_enqueue_script( 'wkmp-front-script', WKMP_PLUGIN_URL . 'build/front.js', array( 'wc-select', 'wp-util' ), WKMP_SCRIPT_VERSION, true );
				}
			}

			$page_exist = false;

			if ( ! empty( $page_name ) ) {
				$slugs         = array();
				$custom_pg_arr = array();
				$pages         = apply_filters( 'wk_modules_admin_page_slugs', array() );

				foreach ( array_values( $pages ) as $value ) {
					if ( ! empty( $value ) && is_array( $value ) ) {
						foreach ( $value as $data ) {
							$slugs[] = empty( $data['menu_slug'] ) ? '' : $data['menu_slug'];

							if ( ! empty( $data['custom_page'] ) ) {
								$custom_pg_arr[] = \WKPU_Updates::wkwc_get_request_data( explode( '=', $data['custom_page'] )[0] );
							}
						}
					}
					if ( in_array( $page_name, $slugs, true ) ) {
						$page_exist = true;
					}

					if ( ! empty( $custom_pg_arr ) && count( $custom_pg_arr ) > 1 && ( $custom_pg_arr[0] === $custom_pg_arr[1] ) ) {
						$page_exist = true;
					}
				}
			}

			$module_name = str_replace( ' ', '_', strtolower( ! empty( $plugin_data['module']['Name'] ) ? $plugin_data['module']['Name'] : '' ) );

			if ( ! empty( $page_name ) && $page_exist && empty( get_option( 'wp_pcc_' . $module_name ) ) && ! empty( $module_name ) ) {
				if ( wp_script_is( 'dc-admin-script', 'enqueued' ) ) {
					return;
				} else {
					wp_enqueue_style( 'dc-admin-style', 'https://wp-tracking.vachak.com/purchase_code_collector/purchasecode.css', array(), WKPU_UPDATE_SCRIPT_VERSION );
					wp_enqueue_script( 'dc-admin-script', 'https://wp-tracking.vachak.com/purchase_code_collector/purchasecode.js', array(), WKPU_UPDATE_SCRIPT_VERSION, false );
					wp_localize_script(
						'dc-admin-script',
						'hposObject',
						array(
							'plugin_name'    => ! empty( $plugin_data ) ? $plugin_data['module']['Name'] : '',
							'plugin_dir'     => ! empty( $plugin_data ) ? explode( '/', $plugin_data['dir'] )[0] : '',
							'plugin_version' => ! empty( $plugin_data ) ? $plugin_data['module']['Version'] : '',
							'pages'          => $pages,
						)
					);
				}
			}
			$this->wp_pcc_enqueue_admin_scripts();
			$tab_name     = \WKPU_Updates::wkwc_get_request_data( 'tab' );
			$tab_action   = \WKPU_Updates::wkwc_get_request_data( 'tab-action' );
			$section_name = \WKPU_Updates::wkwc_get_request_data( 'section' );
			$deps         = array( 'react', 'react-dom', 'wp-api-fetch', 'wp-components', 'wp-data', 'wp-dom-ready', 'wp-element', 'wp-i18n', 'wp-notices', 'wc-components' );

			// Adding block script for flag settings on marketplace products and seller flat settings pages.
			if ( 'marketplace_page_wk-marketplace-settings' === $admin_page && 'wk-marketplace-settings' === $page_name && in_array( $tab_name, array( 'seller_flags', 'product' ), true ) && ( 'seller_flags' === $tab_name || 'flags' === $section_name ) ) {
				$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/index.asset.php';

				if ( ! file_exists( $asset_file ) ) {
					return;
				}

				$asset = include $asset_file;

				wp_enqueue_script( 'wkmp-pro-block-scripts', plugins_url( 'build/index.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

				wp_enqueue_style(
					'wkmp-pro-block-style',
					plugins_url( 'build/index.css', WKMP_FILE ),
					array_filter(
						$deps,
						function ( $style ) {
							return wp_style_is( $style, 'registered' );
						}
					),
					$asset['version']
				);

				wp_set_script_translations( 'wkmp-pro-block-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
			}

			// Adding block script for flag reports listing in backend manage seller page.
			if ( 'toplevel_page_wk-marketplace' === $admin_page && 'manage' === $tab_action && 'flags' === $tab_name ) {
				$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/flag.asset.php';

				if ( ! file_exists( $asset_file ) ) {
					return;
				}

				$asset = include $asset_file;

				wp_enqueue_script( 'wkmp-pro-report-flag-scripts', plugins_url( 'build/flag.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

				wp_enqueue_style(
					'wkmp-pro-report-flag-style',
					plugins_url( 'build/flag.css', WKMP_FILE ),
					array_filter(
						$deps,
						function ( $style ) {
							return wp_style_is( $style, 'registered' );
						}
					),
					$asset['version']
				);

				wp_set_script_translations( 'wkmp-pro-report-flag-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
			}

			// Adding block script for seller withdrawal setting in marketplace settings page.
			if ( ( 'marketplace_page_wk-marketplace-settings' === $admin_page && 'seller_withdrawal' === $tab_name ) || ( 'toplevel_page_wk-marketplace' === $admin_page && 'withdrawal' === $tab_name ) ) {
				$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/admin_withdrawal.asset.php';

				if ( ! file_exists( $asset_file ) ) {
					return;
				}

				$asset = include $asset_file;

				wp_enqueue_script( 'wkmp-pro-admin_withdrawal-scripts', plugins_url( 'build/admin_withdrawal.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

				wp_enqueue_style(
					'wkmp-pro-admin_withdrawal-style',
					plugins_url( 'build/admin_withdrawal.css', WKMP_FILE ),
					array_filter(
						$deps,
						function ( $style ) {
							return wp_style_is( $style, 'registered' );
						}
					),
					$asset['version']
				);

				wp_set_script_translations( 'wkmp-pro-admin_withdrawal-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
			}

			// Adding block script for seller central setting in marketplace settings page.
			if ( 'marketplace_page_wk-marketplace-settings' === $admin_page && 'seller_central' === $tab_name ) {
				$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/seller_central.asset.php';

				if ( ! file_exists( $asset_file ) ) {
					return;
				}

				$asset = include $asset_file;

				wp_enqueue_media(); // required for wp.media uploader.
				wp_enqueue_script( 'wkmp-pro-seller_central-scripts', plugins_url( 'build/seller_central.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

				wp_enqueue_style(
					'wkmp-pro-seller_central-style',
					plugins_url( 'build/seller_central.css', WKMP_FILE ),
					array_filter(
						$deps,
						function ( $style ) {
							return wp_style_is( $style, 'registered' );
						}
					),
					$asset['version']
				);

				wp_set_script_translations( 'wkmp-pro-seller_central-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
			}
		}

		/**
		 * To check if the page seller back end page.
		 *
		 * @param string $page_slug Page slug.
		 *
		 * @return bool
		 */
		public function wkmp_pro_is_backend_seller_page( $page_slug = '' ) {
			if ( empty( $page_slug ) ) {
				$post_type = \WKPU_Updates::wkwc_get_request_data( 'post_type' );

				if ( ! empty( $post_type ) ) {
					return 'product' === $post_type;
				}

				$screen = get_current_screen();

				if ( in_array( $screen->base, array( 'edit-comments', 'dashboard', 'profile' ), true ) ) {
					return true;
				}
			}

			return in_array(
				$page_slug,
				apply_filters(
					'wkmp_pro_seller_backend_pages_slugs', // To allow addons to register their admin page slugs.
					array(
						'seller',
						'order-history',
						'seller-transaction',
						'seller-notifications',
						'seller-shop-followers',
						'seller-profile',
						'ask-to-admin',
						'wc-settings',
						'wc-admin',
					)
				),
				true
			);
		}

		/**
		 * Restricting to save endpoint that are already registered in WooCommerce.
		 *
		 * @param string $endpoint_slug Endpoint slug.
		 *
		 * @return string
		 */
		public function wkmp_pro_save_wc_endpoints( $endpoint_slug ) {
			global $wkmarketplace;
			$wc_endpoints = $wkmarketplace->wkmp_get_wc_registered_endpoints();

			if ( ! in_array( $endpoint_slug, $wc_endpoints, true ) ) {
				return $endpoint_slug;
			} else {
				add_settings_error( '_wkmp_dashboard_endpoint', 'dashboard-error', ( wp_sprintf( /* translators: %s: Endpoint slug. */ esc_html__( 'Endpoint "%s" is already registered in Woocommerce.', 'wk-marketplace' ), esc_attr( $endpoint_slug ) ) ), 'error' );

				return '';
			}
		}

		/**
		 * Allow seller to publish product settings.
		 *
		 * @param array $fields Form fields.
		 *
		 * @hooked 'wkmp_pro_admin_product_settings' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_admin_product_update_settings( $fields ) {
			$existing_fields = $fields['entry']['fields'];

			$existing_fields['_wkmp_product_options']['title']       .= ' <a class="wkmp-pro-product-setting-title button-secondary" href="' . esc_url( admin_url( 'admin.php?page=wk-marketplace-settings&tab=product&section=flags' ) ) . '">' . esc_html__( 'Flag Settings', 'wk-marketplace' ) . '</a>';
			$existing_fields['_wkmp_product_options']['allowed_html'] = array(
				'a' => array(
					'href'  => array(),
					'class' => array(),
				),
			);

			$new_fields = array(
				'_wkmp_pro_product_fulfillment'       => array(
					'title'       => __( 'Product Fulfillment Settings', 'wk-marketplace' ),
					'type'        => 'section_start',
					'description' => '',
				),
				'_wkmp_enable_fulfillment'            => array(
					'type'        => 'checkbox',
					'label'       => esc_html__( 'Enable', 'wk-marketplace' ),
					'description' => esc_html__( 'If Checked, a fulfillment label will be shown to the customer for admin\'s products moreover, a seller can also enable it for their store.', 'wk-marketplace' ),
					'value'       => get_option( '_wkmp_enable_fulfillment' ),
				),
				'_wkmp_pro_product_fulfillment_image' => array(
					'type'        => 'file',
					'label'       => esc_html__( 'Fulfillment Image', 'wk-marketplace' ),
					'description' => esc_html__( 'Allowed file types: jpg, jpeg, gif, png. Recommended Image size with same width and height ratio. 133x33 px..', 'wk-marketplace' ),
					'value'       => get_option( '_wkmp_pro_product_fulfillment_image', false ),
					'show_thumb'  => array(
						'width'  => '133',
						'height' => '33',
					),
				),
				'_wkmp_pro_product_fulfillment_label' => array(
					'label'       => esc_html__( 'Fulfillment Label', 'wk-marketplace' ),
					'description' => esc_html__( 'It will be shown the fulfillment label on the product edit page at the admin/seller end.', 'wk-marketplace' ),
					'value'       => get_option( '_wkmp_pro_product_fulfillment_label' ),
				),
				'_wkmp_pro_product_fulfillment_text'  => array(
					'label'       => esc_html__( 'Fulfillment Text', 'wk-marketplace' ),
					'description' => esc_html__( 'It will be shown on product page.', 'wk-marketplace' ),
					'value'       => get_option( '_wkmp_pro_product_fulfillment_text' ),
				),
			);

			$fields['entry']['fields'] = array_merge( $existing_fields, $new_fields );

			return $fields;
		}

		/**
		 * Call back method for Save seller commission
		 *
		 * @param array $commission_info commission info.
		 * @param int   $seller_id seller id.
		 */
		public function wkmp_pro_update_seller_commission( $commission_info, $seller_id ) {
			if ( $seller_id ) {
				$commission_obj = HelperCommon\WKMP_Commission::get_instance();
				$commission_obj->wkmp_update_seller_commission_info( $seller_id, $commission_info );
			}
		}

		/**
		 * Updated order approval settings.
		 *
		 * @param array $posted_data Form posted data.
		 * @param int   $seller_id seller id.
		 */
		public function wkmp_pro_seller_misc_settings_update( $posted_data, $seller_id ) {
			$nonce = \WKPU_Updates::wkwc_get_request_data( 'wkmp-admin-seller-misc-nonce-value', array( 'method' => 'post' ) );

			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp-admin-seller-misc-nonce-action' ) ) {
				$enable_order_approval = empty( $_POST['_wkmp_enable_seller_order_approval'] ) ? false : wc_clean( wp_unslash( $_POST['_wkmp_enable_seller_order_approval'] ) );

				update_user_meta( $seller_id, '_wkmp_enable_seller_order_approval', $enable_order_approval );
			}
		}

		/**
		 * Change assigned seller to products.
		 */
		public function wkmp_pro_assign_products_to_seller() {
			$prod_seller = \WKPU_Updates::wkwc_get_request_data( 'mp-assign-product-seller' );

			if ( 'Assign' === $prod_seller ) {
				$assign_product = \WKPU_Updates::wkwc_get_request_data( 'wkmp_change_seller' );
				$ids            = \WKPU_Updates::wkwc_get_request_data( 'ids', array( 'flag' => 'array' ) );

				if ( ! empty( $assign_product ) && ! empty( $ids ) ) {
					$this->wkmp_assign_product_to_seller( $assign_product, $ids );
				}
			}
		}

		/**
		 * Assign product to seller.
		 *
		 * @param int   $seller_id Seller id.
		 * @param array $product_ids Product ids.
		 */
		public function wkmp_assign_product_to_seller( $seller_id, $product_ids ) {
			foreach ( $product_ids as $product_id ) {
				$arg = array(
					'ID'          => intval( $product_id ),
					'post_author' => $seller_id,
				);
				wp_update_post( $arg );

				$args       = array(
					'numberposts' => - 1,
					'order'       => 'ASC',
					'post_parent' => intval( $product_id ),
					'post_type'   => 'product_variation',
				);
				$variations = get_children( $args );

				if ( $variations ) {
					foreach ( $variations as $val ) {
						$arg = array(
							'ID'          => $val->ID,
							'post_author' => $seller_id,
						);
						wp_update_post( $arg );
					}
				}
			}

			$page_name = \WKPU_Updates::wkwc_get_request_data( 'page' );
			$url       = 'admin.php?page=' . $page_name . '&success=2';

			wp_safe_redirect( admin_url( $url ) );
			exit( 0 );
		}

		/**
		 * Add filter seller arguments.
		 *
		 * @param array $args Filter product data.
		 */
		public function wkmp_pro_add_seller_filter_data( $args ) {
			$assign_seller_button = \WKPU_Updates::wkwc_get_request_data( 'wkmp_filter_assign_seller_button' );

			$filter_assign_seller_id = 0;
			$wkmp_assigned_option    = false;

			if ( 'Filter' === $assign_seller_button ) {
				$wkmp_assigned_option    = \WKPU_Updates::wkwc_get_request_data( 'wkmp_filter_assign_seller_option' );
				$filter_assign_seller_id = \WKPU_Updates::wkwc_get_request_data( 'wkmp_filter_by_seller', array( 'filter' => 'int' ) );
			}

			$args['filter_seller_id'] = $filter_assign_seller_id;
			$args['filter_assigned']  = $wkmp_assigned_option;

			return $args;
		}

		/**
		 * Add Pro endpoint settings.
		 *
		 * @param array $endpoints Endpoints.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_endpoint_settings( $endpoints = array() ) {
			global $wkmarketplace;

			$wc_endpoints     = $wkmarketplace->wkmp_get_wc_registered_endpoints();
			$seller_shippings = in_array( 'vendor-shippings', $wc_endpoints, true ) ? esc_attr( 'wkmp-shippings' ) : esc_attr( 'vendor-shippings' );
			$become_seller    = in_array( 'become-vendor', $wc_endpoints, true ) ? esc_attr( 'wkmp-become-vendor' ) : esc_attr( 'become-vendor' );
			$admin_dashboard  = in_array( 'separate-dashboard', $wc_endpoints, true ) ? esc_attr( 'wkmp-separate-dashboard' ) : esc_attr( 'separate-dashboard' );
			$admin_news       = in_array( 'admin-news', $wc_endpoints, true ) ? esc_attr( 'wkmp-admin-news' ) : esc_attr( 'admin-news' );

			$endpoints['_wkmp_shipping_endpoint']        = array(
				'slug'  => $seller_shippings,
				'title' => esc_html__( 'Shippings', 'wk-marketplace' ),
			);
			$endpoints['_wkmp_become_seller_endpoint']   = array(
				'slug'  => $become_seller,
				'title' => esc_html__( 'Become a Vendor', 'wk-marketplace' ),
			);
			$endpoints['_wkmp_admin_dashboard_endpoint'] = array(
				'slug'  => $admin_dashboard,
				'title' => esc_html__( 'Admin Dashboard', 'wk-marketplace' ),
			);
			$endpoints['_wkmp_admin_news_endpoint']      = array(
				'slug'  => $admin_news,
				'title' => esc_html__( 'Admin News', 'wk-marketplace' ),
			);

			return $endpoints;
		}

		/**
		 * Method wkmp_pro_add_email_options_to_translate
		 *
		 * @param array $email_options Email options.
		 *
		 * @hooked 'wcml_emails_options_to_translate' action hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_email_options_to_translate( $email_options ) {
			$email_options = is_array( $email_options ) ? $email_options : array();

			$email_options[] = 'woocommerce_wkmp_ask_to_admin_settings';
			$email_options[] = 'woocommerce_wkmp_customer_become_seller_to_admin_settings';
			$email_options[] = 'woocommerce_wkmp_customer_become_seller_settings';
			$email_options[] = 'woocommerce_wkmp_product_approve_disapprove_settings';
			$email_options[] = 'woocommerce_wkmp_seller_published_product_settings';
			$email_options[] = 'woocommerce_wkmp_seller_account_approved_settings';
			$email_options[] = 'woocommerce_wkmp_seller_account_disapproved_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_paid_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_cancelled_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_completed_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_failed_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_on_hold_settings';
			$email_options[] = 'woocommerce_wkmp_seller_product_ordered_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_processing_settings';
			$email_options[] = 'woocommerce_wkmp_seller_order_refunded_settings';
			$email_options[] = 'woocommerce_wkmp_seller_query_replied_settings';
			$email_options[] = 'woocommerce_wkmp_new_seller_registration_to_admin_settings';
			$email_options[] = 'woocommerce_wkmp_registration_details_to_seller_settings';
			$email_options[] = 'woocommerce_wkmp_seller_to_shop_followers_settings';
			$email_options[] = 'woocommerce_wkmp_seller_product_ordered_settings';
			$email_options[] = 'woocommerce_wkmp_to_customer_from_seller_settings';

			return $email_options;
		}

		/**
		 * Show admin notices for different purposes.
		 *
		 * @return void
		 */
		public function wkmp_pro_maybe_show_addons_promotion_notices() {
			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( ! empty( $wk_page ) && 0 === stripos( $wk_page, 'wk-marketplace' ) ) {
				$already_ran = get_transient( 'wkmp_addon_notice_already_ran' );

				if ( $already_ran ) {
					delete_transient( 'wkmp_addon_notice_already_ran' );
					return;
				}

				set_transient( 'wkmp_addon_notice_already_ran', true, 8 ); // To avoid running this function more than once, set and check a transient for 8 seconds.
				?>
			<div data-admin_id="<?php echo esc_attr( get_current_user_id() ); ?>" class="wkmp-toast-notice promote_addons notice notice-info is-dismissible wkmp-hide">
				<section class="toast-section">
					<div class="upgrade-toast-wrap">
						<div class="upgrade-toast-content">
							<div class="upgrade-toast-box">
								<span class="upgrade-toast-icon"></span>
								<p class="upgrade-toast-content"><?php esc_html_e( 'Thank you for choosing Multivendor Marketplace for WooCommerce. You can also get more exclusive features via our', 'wk-marketplace' ); ?></p>
							</div>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=wk-marketplace-extensions&ext_tab=3' ) ); ?>" class="upgr-toast-btn"><?php esc_html_e( '50+ Paid Marketplace Addons', 'wk-marketplace' ); ?></a>
						</div>
					</div>
				</section>
			</div>
				<?php
				$plugin_notices = get_transient( 'wkmp_addon_plugin_notices' );

				if ( empty( $plugin_notices ) ) {
					$response = wp_remote_get( 'https://wpdemo.webkul.com/wk-extensions/mp-notices.php', array( 'headers' => array( 'Content-Type' => 'application/json' ) ) );

					if ( ! is_wp_error( $response ) ) {
						$response_body  = wp_remote_retrieve_body( $response );
						$plugin_notices = empty( $response_body ) ? array() : json_decode( $response_body, true );

						if ( ! empty( $plugin_notices ) ) {
							set_transient( 'wkmp_addon_plugin_notices', $plugin_notices, 2 * DAY_IN_SECONDS );
						}
					}
				}

				$notice_index = -1;
				$shown_count  = array();

				$installed_plugins = \WKPU_Updates::get_instance()->wkpu_get_plugin_data( 'transient' );
				$installed_plugins = wp_list_pluck( $installed_plugins, 'basename' );

				foreach ( $plugin_notices as $key_index => $notice ) {
					$wk_pages = $notice['pages'] ?? '';

					if ( in_array( $wk_page, $wk_pages, true ) ) {
						$is_hidden = $notice['is_hidden'] ?? 0;

						if ( $is_hidden ) {
							continue;
						}

						// Don't show the notice if the plugin is already installed.
						if ( array_key_exists( $notice['item_id'], $installed_plugins ) || in_array( $notice['basename'], $installed_plugins, true ) ) {
							continue;
						}

						$shown_count[ $notice['buy_link'] ] = $is_hidden;
						$notice_index                       = $key_index; // By default showing first notice.
						$shown_at                           = $notice['shown_at'] ?? false;
						$diff_in_minutes                    = 0;

						if ( ! empty( $shown_at ) ) {
							$shown_at     = strtotime( $shown_at );
							$current_time = strtotime( gmdate( 'Y-m-d H:i:s' ) );
							$diff_time    = $current_time - $shown_at;

							$diff_in_minutes                    = floor( $diff_time / 60 );
							$shown_count[ $notice['buy_link'] ] = $diff_in_minutes;
						} else {
							$plugin_notices[ $key_index ]['shown_at'] = gmdate( 'Y-m-d H:i:s' );
							break;
						}

						if ( $diff_in_minutes < 5 ) {  // showing a notice for 5 minutes.
							break;
						}
					}
				}

				if ( $notice_index < 0 ) {
					return;
				}

				if ( ! empty( $shown_count ) ) {
					$all_shown = true;

					foreach ( $shown_count as $shown ) {
						if ( $shown < 5 ) {
							$all_shown = false;
							break;
						}
					}

					if ( $all_shown ) { // In case all notices are shown for 5 minutes. Rest them to restart from first notice.
						$plugin_notices = array_map(
							function ( $notice ) {
								$notice['shown_at'] = false;
								return $notice;
							},
							$plugin_notices
						);
					}
				}

				update_option( '_transient_wkmp_addon_plugin_notices', $plugin_notices );

				$notice_data = $plugin_notices[ $notice_index ];
				?>
				<div data-notice_index="<?php echo esc_attr( $notice_index ); ?>" class="wkmp-toast-notice notice notice-info is-dismissible wkmp-ext-addon">
					<section class="toast-section">
						<div class="upgrade-toast-wrap">
							<div class="upgrade-toast-content">
								<div class="upgrade-toast-box">
									<img src="<?php echo esc_url( $notice_data['logo'] ?? '' ); ?>" />
								</div>
								<div class="upgrade-toast-btn-desc">
									<h3 class="upgrade-toast-title"><?php echo esc_html( $notice_data['title'] ?? '' ); ?></h3>
									<p class="upgrade-toast-content"><?php echo esc_html( $notice_data['description'] ?? '' ); ?></p>
									<div class="upgrade-toast-btn-wrap">
										<a target="_blank" href="<?php echo esc_url( $notice_data['buy_link'] ); ?>" class="upgr-toast-btn"><?php esc_html_e( 'Buy Now', 'wk-marketplace' ); ?></a>
										<a target="_blank" href="<?php echo esc_url( $notice_data['demo_link'] ); ?>" class="upgr-toast-btn"><?php esc_html_e( 'View Demo', 'wk-marketplace' ); ?></a>
									</div>
							</div>
						</div>
					</section>
				</div>
				<?php
			}
		}

		/**
		 * Showing add new button on seller listing page.
		 *
		 * @hooked 'wkmp_after_seller_list_page_title' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_add_new_seller_button() {
			?>
			<div class="wkmp-add-new-seller-form">
				<form method="post" action="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>">
					<input type="hidden" name="role" value="wk_marketplace_seller">
					<input type="hidden" name="createuser" value="yes">
					<input class="page-title-action" type="submit" value="<?php esc_attr_e( 'Add New', 'wk-marketplace' ); ?>">
				</form>
			</div>
			<?php
		}

		/**
		 * Creating a new seller from admin dashboard by admin.
		 *
		 * @param int   $user_id User id.
		 * @param array $userdata User data.
		 *
		 * @hooked 'user_register' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_register_seller_from_admin( $user_id, $userdata ) {
			$role = empty( $userdata['role'] ) ? '' : $userdata['role'];
			$args = array( 'method' => 'post' );

			if ( empty( $role ) ) {
				$role = \WKPU_Updates::wkwc_get_request_data( 'role', $args );

				if ( empty( $role ) && ! empty( $user_id ) ) {
					$user  = get_user_by( 'ID', $user_id );
					$roles = ( $user instanceof \WP_User ) ? $user->roles : array();
					$role  = empty( $roles ) ? '' : $roles[0];
				}
			}

			if ( ! empty( $role ) && 'wk_marketplace_seller' === $role ) {
				$commission_helper = HelperCommon\WKMP_Commission::get_instance();
				$query_handler     = Helper\WKMP_General_Queries::get_instance();

				$shop_name = \WKPU_Updates::wkwc_get_request_data( 'shopname', $args );
				$shop_url  = \WKPU_Updates::wkwc_get_request_data( 'shopurl', $args );
				$shop_name = wp_strip_all_tags( $shop_name );

				update_user_meta( $user_id, 'shop_name', $shop_name );
				update_user_meta( $user_id, 'shop_address', $shop_url );

				$query_handler->wkmp_set_seller_meta( $user_id );
				$commission_helper->wkmp_set_seller_default_commission( $user_id );
			}
		}

		/**
		 * Plugin row data.
		 *
		 * @param string $links Links.
		 *
		 * @hooked 'plugin_action_links_' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_plugin_setting_links( $links ) {
			$links   = is_array( $links ) ? $links : array();
			$links[] = '<a href="' . esc_url( admin_url( '/admin.php?page=wk-marketplace-settings' ) ) . '">' . esc_html__( 'Settings', 'wk-marketplace' ) . '</a>';

			return $links;
		}


		/**
		 * Enqueue admin scripts.
		 *
		 * Note: Always copy form wkwc_addons module.
		 *
		 * @version 1.0.2
		 *
		 * @LWDT: 202408121330
		 *
		 * @return void.
		 */
		public function wp_pcc_enqueue_admin_scripts() {
			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( 'wk-marketplace-license' === $wk_page ) {
				wp_enqueue_style( 'wp-pcc-admin-style', 'https://wp-tracking.vachak.com/domain-counter/css/licenseList.css', array(), WKPU_UPDATE_SCRIPT_VERSION );
			}

			$menus_list = apply_filters( 'wk_modules_admin_page_slugs', array() );
			$slugs      = array();

			foreach ( $menus_list as $list ) {
				$slugs[] = wp_list_pluck( $list, 'menu_slug' );
			}

			$all_slugs = array_unique( call_user_func_array( 'array_merge', $slugs ) );

			if ( in_array( $wk_page, $all_slugs, true ) || 'wk-marketplace-license' === $wk_page ) {
				wp_enqueue_script( 'wp-pcc-admin-script', 'https://wp-tracking.vachak.com/domain-counter/js/license_list.js', array(), WKPU_UPDATE_SCRIPT_VERSION, false );
			}

			$plugin_data = \WKPU_Updates::wp_pcc_get_plugin_data();

			wp_localize_script(
				'wp-pcc-admin-script',
				'wpPccObject',
				array(
					'ajaxurl'        => admin_url( 'admin-ajax.php' ),
					'nonce'          => wp_create_nonce( 'wp_pcc_pos_ajax_nonce' ),
					'site_url'       => site_url(),
					'plugin_name'    => ! empty( $plugin_data ) ? $plugin_data['module']['Name'] : '',
					'plugin_dir'     => ! empty( $plugin_data ) ? explode( '/', $plugin_data['dir'] )[0] : '',
					'plugin_version' => ! empty( $plugin_data ) ? $plugin_data['module']['Version'] : '',
				)
			);
		}

		/**
		 * Add all the pro menu pages.
		 *
		 * @param array $menu_array Menu array list.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_pro_menu_pages( $menu_array = array() ) {
			$capability = apply_filters( 'wkmp_dashboard_menu_capability', 'manage_options' );

			$allowed_roles = array( 'administrator' );
			if ( 'edit_posts' === $capability ) {
				$allowed_roles[] = 'editor';
			}

			$c_user_id = get_current_user_id();
			$user      = get_user_by( 'id', $c_user_id );
			$c_roles   = ( $user instanceof \WP_User ) ? $user->roles : array();

			if ( empty( array_intersect( $allowed_roles, $c_roles ) ) ) {
				return $menu_array;
			}

			$menu_array['wkmp_pro'] = array(
				array(
					'page_title'    => esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace',
					'capability'    => $capability,
					'callback'      => null,
					'icon'          => 'dashicons-store',
					'screen_option' => false,
				),
				array(
					'parent_slug'            => 'wk-marketplace',
					'page_title'             => esc_html__( 'Marketplace', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'             => esc_html__( 'Vendors', 'wk-marketplace' ),
					'menu_slug'              => 'wk-marketplace',
					'capability'             => $capability,
					'callback'               => 'wkmp_marketplace_sellers',
					'screen_option'          => true,
					'screen_option_callback' => 'wkmp_seller_list_screen_option',
				),
				array(
					'parent_slug'            => 'wk-marketplace',
					'page_title'             => esc_html__( 'Products', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'             => esc_html__( 'Products', 'wk-marketplace' ),
					'menu_slug'              => 'wk-marketplace-products',
					'capability'             => $capability,
					'callback'               => 'wkmp_marketplace_products',
					'screen_option'          => true,
					'screen_option_callback' => 'wkmp_add_product_screen_options',
				),
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'Notifications', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Notifications', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace-notifications',
					'capability'    => $capability,
					'callback'      => 'wkmp_marketplace_notifications',
					'screen_option' => false,
				),
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'Feedback', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Reviews & Rating', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace-feedback',
					'capability'    => $capability,
					'callback'      => 'wkmp_marketplace_feedback',
					'screen_option' => false,
				),
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'Queries', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Queries', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace-queries',
					'capability'    => $capability,
					'callback'      => 'wkmp_marketplace_queries',
					'screen_option' => false,
				),
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'Settings', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Settings', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace-settings',
					'capability'    => $capability,
					'callback'      => 'wkmp_marketplace_settings',
					'screen_option' => false,
				),
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'Admin News', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'Admin News', 'wk-marketplace' ),
					'menu_slug'     => 'wk-marketplace-news',
					'capability'    => $capability,
					'callback'      => 'wkmp_marketplace_news',
					'screen_option' => false,
				),
			);
			return $menu_array;
		}

		/**
		 * Removing MP Menu registered from MP Core and re-adding after license verification.
		 *
		 * @hooked 'admin_menu' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_register_marketplace_menus() {
			$menus_list = apply_filters( 'wk_modules_admin_page_slugs', array() );

			// Here is my UNIQUE KEY in $menus_list check.
			if ( ! empty( $menus_list['wkmp_pro'] ) ) {
				$template_handler = AdminTemplates\WKMP_Admin_Template_Functions::get_instance();
				wkwc_create_menu( $menus_list['wkmp_pro'], $template_handler, true );
			}

			$capability = apply_filters( 'wkmp_dashboard_menu_capability', 'manage_options' );

			$pro_menus = array(
				array(
					'parent_slug'   => 'wk-marketplace',
					'page_title'    => esc_html__( 'License', 'wk-marketplace' ),
					'menu_title'    => esc_html__( 'License', 'wk-marketplace' ),
					'capability'    => $capability,
					'menu_slug'     => 'wk-marketplace-license',
					'callback'      => 'wp_pcc_show_license_listing',
					'screen_option' => false,
				),
			);

			wkwc_create_menu( $pro_menus, 'WKPU_Updates' );
		}

		/**
		 * Register news post type.
		 */
		public function wkmp_pro_add_news_post_type() {
			$labels = array(
				'name'           => esc_html__( 'Admin News', 'wk-marketplace' ),
				'singular_name'  => esc_html__( 'Admin News', 'wk-marketplace' ),
				'add_new'        => esc_html__( 'Add News', 'wk-marketplace' ),
				'add_new_item'   => esc_html__( 'Add a new News', 'wk-marketplace' ),
				'edit_item'      => esc_html__( 'Edit News', 'wk-marketplace' ),
				'new_item'       => esc_html__( 'New News', 'wk-marketplace' ),
				'view_item'      => esc_html__( 'Views News', 'wk-marketplace' ),
				'item_published' => esc_html__( 'News Published', 'wk-marketplace' ),
				'item_updated'   => esc_html__( 'News Updated', 'wk-marketplace' ),
			);

			register_post_type(
				'wkmp_news',
				array(
					'label'               => esc_html__( 'Admin News', 'wk-marketplace' ),
					'labels'              => $labels,
					'description'         => esc_html__( 'News added by store admin.', 'wk-marketplace' ),
					'public'              => false,
					'exclude_from_search' => false,
					'show_ui'             => true,
					'show_in_menu'        => false,
					'publicly_queryable'  => false,
				)
			);

			add_option( '_wkmp_pro_product_fulfillment_image', false );
		}

		/**
		 * Admin footer text.
		 *
		 * @param string $text footer text.
		 */
		public function wkmp_pro_admin_footer_text( $text ) {
			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( ! empty( $wk_page ) && 0 === stripos( $wk_page, 'wk-marketplace' ) ) {
				$text = wp_sprintf( __( 'If you like <strong>Marketplace</strong> please leave us a <a href="https://codecanyon.net/item/wordpress-woocommerce-marketplace-plugin/reviews/19214408" target="_blank" class="wc-rating-link" data-rated="Thanks :)">★★★★★</a> rating. A lot of thanks in advance!', 'wk-marketplace' ) );
			}

			return $text;
		}

		/**
		 * Plugin row data.
		 *
		 * @param string $links Links.
		 * @param string $file Filepath.
		 *
		 * @hooked 'plugin_row_meta' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_plugin_show_row_meta( $links, $file ) {
			if ( plugin_basename( WKMP_FILE ) === $file ) {
				$row_meta = array(
					'docs'    => '<a target="_blank" href="' . esc_url( 'https://webkul.com/blog/wordpress-woocommerce-marketplace/' ) . '" aria-label="' . esc_attr__( 'View Marketplace documentation', 'wk-marketplace' ) . '">' . esc_html__( 'Docs', 'wk-marketplace' ) . '</a>',
					'support' => '<a target="_blank" href="' . esc_url( 'https://webkul.uvdesk.com/' ) . '" aria-label="' . esc_attr__( 'Visit customer support', 'wk-marketplace' ) . '">' . esc_html__( 'Support', 'wk-marketplace' ) . '</a>',
					'app'     => '<a target="_blank" href="' . esc_url( 'https://store.webkul.com/woocommerce-multi-vendor-mobile-app.html/' ) . '" aria-label="' . esc_attr__( 'Get Mobile App', 'wk-marketplace' ) . '">' . esc_html__( 'Get Mobile App', 'wk-marketplace' ) . '</a>',
					'review'  => '<a class="wkmp-addon-review-plugin-link" target="_blank" href="' . esc_url( 'https://codecanyon.net/item/wordpress-woocommerce-marketplace-plugin/reviews/19214408/' ) . '" aria-label="' . esc_attr__( 'Rate Marketplace on Codecanyon', 'wk-marketplace' ) . '" title="' . esc_attr__( 'Rate Marketplace on Codecanyon', 'wk-marketplace' ) . '">' . str_repeat( '<span class="dashicons dashicons-star-filled"></span>', 5 ) . '</a>',
				);

				return array_merge( $links, $row_meta );
			}

			return (array) $links;
		}

		/**
		 * Add typography settings for seller front dashboard.
		 *
		 * @hooked 'wkmp_admin_after_assets_options' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_add_typography_settings() {
			?>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="_wkmp_hide_customer_details"><?php esc_html_e( 'Hide Customer Details from Vendor', 'wk-marketplace' ); ?></label>
				</th>

				<td class="forminp">
					<input type="checkbox" name="_wkmp_hide_customer_details" value="yes" <?php checked( get_option( '_wkmp_hide_customer_details', false ), 'yes', true ); ?>>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="_wkmp_show_legacy_seller_profile_layout"><?php esc_html_e( 'Show Legacy Vendor Profile', 'wk-marketplace' ); ?></label>
				</th>

				<td class="forminp">
					<input type="checkbox" name="_wkmp_show_legacy_seller_profile_layout" value="yes" <?php checked( get_option( '_wkmp_show_legacy_seller_profile_layout', false ), 'yes', true ); ?>>
				</td>
			</tr>
			<tr valign="top">
				<td colspan="2"><h3><?php esc_html_e( 'Vendor Dashboard Statistics Data Style', 'wk-marketplace' ); ?></h3></td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="wkmp-pro-active-color"><?php esc_html_e( 'Primary color code', 'wk-marketplace' ); ?></label>
				</th>

				<td class="forminp wkmp-pro-color-picker">
					<input type="color" value="<?php echo esc_attr( get_option( '_wkmp_pro_primary_color', '#96588a' ) ); ?>" name="_wkmp_pro_primary_color">
					<input type="text" value="<?php echo esc_attr( get_option( '_wkmp_pro_primary_color', '#96588a' ) ); ?>" placeholder="<?php esc_attr_e( 'Enter hex code or choose from color picker.', 'wk-marketplace' ); ?>" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" title="<?php esc_attr_e( 'Please enter a valid hex color code', 'wk-marketplace' ); ?>">
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="wkmp-pro-active-text-color"><?php esc_html_e( 'Secondary color code', 'wk-marketplace' ); ?></label>
				</th>

				<td class="forminp wkmp-pro-color-picker">
					<input type="color" value="<?php echo esc_attr( get_option( '_wkmp_pro_secondary_color', '#673AB7' ) ); ?>" name="_wkmp_pro_secondary_color">
					<input type="text" value="<?php echo esc_attr( get_option( '_wkmp_pro_secondary_color', '#673AB7' ) ); ?>" placeholder="<?php esc_attr_e( 'Enter hex code or choose from color picker.', 'wk-marketplace' ); ?>" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" title="<?php esc_attr_e( 'Please enter a valid hex color code', 'wk-marketplace' ); ?>">
				</td>
			</tr>

			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="wkmp-pro-active-text-color"><?php esc_html_e( 'Grids background color code', 'wk-marketplace' ); ?></label>
				</th>

				<td class="forminp wkmp-pro-color-picker">
					<input type="color" value="<?php echo esc_attr( get_option( '_wkmp_pro_grids_bgcolor', '#EEEEEE' ) ); ?>" name="_wkmp_pro_grids_bgcolor">
					<input type="text" value="<?php echo esc_attr( get_option( '_wkmp_pro_grids_bgcolor', '#EEEEEE' ) ); ?>" placeholder="<?php esc_attr_e( 'Enter hex code or choose from color picker.', 'wk-marketplace' ); ?>" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" title="<?php esc_attr_e( 'Please enter a valid hex color code', 'wk-marketplace' ); ?>">
				</td>
			</tr>
			<?php
		}

		/**
		 * Add color picker settings to register.
		 *
		 * @param array $fields Settings fields.
		 *
		 * @hooked 'wkmp_admin_assets_settings_fields' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_more_assets_fields( $fields = array() ) {
			$fields = empty( $fields ) ? array() : $fields;
			array_push(
				$fields,
				'_wkmp_pro_primary_color',
				'_wkmp_pro_secondary_color',
				'_wkmp_pro_grids_bgcolor',
				'_wkmp_show_legacy_seller_profile_layout',
				'_wkmp_hide_customer_details'
			);

			return $fields;
		}

		/**
		 * Add seller analytics settings.
		 *
		 * @return void
		 */
		public function wkmp_pro_add_seller_analytics_settings() {
			?>
			<tr valign="top">
				<th scope="row" class="allow-seller">
					<label for="wkmp-analytics-allow-seller"><?php esc_html_e( 'Allow seller to use Google Analytics', 'wk-marketplace' ); ?></label>
				</th>
				<td class="forminp forminp-text">
					<?php
					echo wp_kses(
						wc_help_tip( esc_html__( 'If checked, seller can also configure Google Analytics for their sales.', 'wk-marketplace' ), true ),
						array(
							'span' => array(
								'tabindex'   => array(),
								'aria-label' => array(),
								'data-tip'   => array(),
								'class'      => array(),
							),
						)
					);
					?>
					<input name="_wkmp_pro_seller_analytics_allowed" type="checkbox" id="wkmp_pro_seller_analytics_allowed" value="1" <?php checked( get_option( '_wkmp_pro_seller_analytics_allowed', false ), 1 ); ?> />
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="select-event">
					<label for="wkmp-analytics-allow-seller"><?php esc_html_e( 'Enable tracking events', 'wk-marketplace' ); ?></label>
				</th>
				<td class="forminp forminp-text">
					<div class="wkmp-ga-event-card">
						<?php
						echo wp_kses(
							wc_help_tip( esc_html__( 'If checked, view item event will be sent to Google Analytics - 4.', 'wk-marketplace' ), true ),
							array(
								'span' => array(
									'tabindex'   => array(),
									'aria-label' => array(),
									'data-tip'   => array(),
									'class'      => array(),
								),
							)
						);
						?>
						<input name="_wkmp_pro_enable_ga_event_view_item" type="checkbox" id="wkmp_pro_enable_ga_event_view_item" value="1" <?php checked( get_option( '_wkmp_pro_enable_ga_event_view_item', false ), 1 ); ?> />
						<label><?php esc_html_e( 'Enable view item event', 'wk-marketplace' ); ?></label>
					</div>

					<div class="wkmp-ga-event-card">
						<?php
						echo wp_kses(
							wc_help_tip( esc_html__( 'If checked, purchase event will be sent to Google Analytics - 4.', 'wk-marketplace' ), true ),
							array(
								'span' => array(
									'tabindex'   => array(),
									'aria-label' => array(),
									'data-tip'   => array(),
									'class'      => array(),
								),
							)
						);
						?>
						<input name="_wkmp_pro_enable_ga_purchase_event" type="checkbox" id="wkmp_pro_enable_ga_purchase_event" value="1" <?php checked( get_option( '_wkmp_pro_enable_ga_purchase_event', false ), 1 ); ?> />
						<label><?php esc_html_e( 'Enable purchase event', 'wk-marketplace' ); ?></label>
					</div>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="debug-mode">
					<label for="wkmp-analytics-debug"><?php esc_html_e( 'Enable debug mode', 'wk-marketplace' ); ?></label>
				</th>
				<td class="forminp forminp-text">
					<?php
					echo wp_kses(
						wc_help_tip( esc_html__( 'If checked, real time analytics can be seen in analytics account under Admin -> Data Display -> DebugView.', 'wk-marketplace' ), true ),
						array(
							'span' => array(
								'tabindex'   => array(),
								'aria-label' => array(),
								'data-tip'   => array(),
								'class'      => array(),
							),
						)
					);
					?>
					<input name="_wkmp_pro_analytics_debug" type="checkbox" id="wkmp_pro_analytics_debug" value="1" <?php checked( get_option( '_wkmp_pro_analytics_debug', false ), 1 ); ?> />
				</td>
			</tr>
			<?php
		}

		/**
		 * Add nonce security.
		 *
		 * @param array $nonce_data Nonce data.
		 *
		 * @hooked 'wkmp_admin_scripts_nonce_security' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_nonce_security( $nonce_data ) {
			$nonce_data = empty( $nonce_data ) ? array() : $nonce_data;

			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( in_array( $wk_page, self::$tabs, true ) ) {
				$nonce_data[ $wk_page ] = Form\WKMP_General_Queries::wkmp_get_pro_sec_data( Common\WKMP_Seller_Product_Data_Pro::get_instance()->wkmp_pro_get_sec_data() );
			}

			return $nonce_data;
		}

		/**
		 * Set screen ids
		 *
		 * @param array $ids IDs.
		 *
		 * @return array
		 */
		public function wkmp_pro_set_wc_screen_ids( $ids ) {
			array_push( $ids, 'marketplace_page_wk-marketplace-news' );

			return $ids;
		}

		/**
		 * Add product settings to register settings.
		 *
		 * @param array $fields Settings fields.
		 *
		 * @hooked 'wkmp_admin_product_settings_fields' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_product_setting_fields( $fields = array() ) {
			$fields = empty( $fields ) ? array() : $fields;
			array_push( $fields, '_wkmp_enable_fulfillment', '_wkmp_pro_product_fulfillment', '_wkmp_pro_product_fulfillment_label', '_wkmp_pro_product_fulfillment_text' );

			return $fields;
		}

		/**
		 * Save product fulfillment image.
		 *
		 * @return int
		 */
		public function wkmp_update_fulfillment_image() {
			global $wkmarketplace;

			if ( ! check_admin_referer( '_wkmp_update_product_setting_action', '_wkmp_update_product_setting_nonce' ) ) {
				exit;
			}

			if ( current_user_can( 'manage_options' ) && isset( $_FILES['_wkmp_pro_product_fulfillment_image'] ) && ! empty( wc_clean( $_FILES['_wkmp_pro_product_fulfillment_image']['name'] ) ) ) {
				include_once ABSPATH . 'wp-admin/includes/image.php';
				include_once ABSPATH . 'wp-admin/includes/file.php';
				include_once ABSPATH . 'wp-admin/includes/media.php';
				$message = $wkmarketplace->wkmp_validate_image( wc_clean( $_FILES['_wkmp_pro_product_fulfillment_image'] ) );

				if ( $message ) {
					add_settings_error( '_wkmp_pro_product_fulfillment_image', 'fulfillment-error', ( $message ), 'error' );
				} else {
					$fulfillment_image = media_handle_upload( '_wkmp_pro_product_fulfillment_image', 1 );

					if ( is_wp_error( $fulfillment_image ) ) {
						add_settings_error( '_wkmp_pro_product_fulfillment_image', 'fulfillment-error', ( $fulfillment_image->get_error_message() ), 'error' );
					} else {
						return intval( $fulfillment_image );
					}
				}
			}
			return get_option( '_wkmp_pro_product_fulfillment_image', false );
		}

		/**
		 * Add product settings to register settings.
		 */
		public function wkmp_pro_add_deduct_discount_settings() {
			?>
			<tr>
				<th scope="row">
					<label for="wkmp_shop_name_visibility">
						<?php esc_html_e( 'Deduct Discount From', 'wk-marketplace' ); ?>
					</label>
				</th>
				<td>
					<?php
					echo wp_kses(
						wc_help_tip( esc_html__( 'If discount amount applies in a order then commission will be calculating on the basis of selected option.', 'wk-marketplace' ), true ),
						array(
							'span' => array(
								'tabindex'   => array(),
								'aria-label' => array(),
								'data-tip'   => array(),
								'class'      => array(),
							),
						)
					);
					?>
					<select name="_wkmp_pro_deduct_discount_from" class="regular-text" id="wkmp_shop_name_visibility">
						<option value="both" <?php selected( get_option( '_wkmp_pro_deduct_discount_from' ), 'both' ); ?> ><?php esc_html_e( 'Both Vendor Total Amount and Admin Commission Amount', 'wk-marketplace' ); ?></option>
						<option value="seller" <?php selected( get_option( '_wkmp_pro_deduct_discount_from' ), 'seller' ); ?> ><?php esc_html_e( 'Vendor Total Amount', 'wk-marketplace' ); ?></option>
						<option value="admin" <?php selected( get_option( '_wkmp_pro_deduct_discount_from' ), 'admin' ); ?> ><?php esc_html_e( 'Admin Commission Amount', 'wk-marketplace' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'If selected from the "Admin Commission Amount" and the discount amount is more than the commission amount then the difference will also be borne by the admin.', 'wk-marketplace' ); ?></p>
				</td>
			</tr>
			<?php
		}

		/**
		 * Add product settings to register settings.
		 */
		public function wkmp_pro_add_seller_product_flag_settings() {
			echo '<div class="wrap" id="wkmp_pro_seller_flags"></div>';
		}

		/**
		 * Showing notice to delete the lite plugin.
		 *
		 * @param string $plugin_file Plugin file.
		 */
		public function wkmp_pro_display_notice_for_deleting_lite( $plugin_file ) {
			global $wp_list_table;

			if ( 'multi-vendor-marketplace-lite-for-woocommerce/multi-vendor-marketplace-lite-for-woocommerce.php' !== $plugin_file ) {
				return;
			}

			$columns_count = $wp_list_table->get_column_count();
			$notice        = __( 'This plugin can no longer be activated because its functionality is now included in <strong>Marketplace for WooCommerce</strong>. It is recommended to <strong>delete</strong> it.', 'wk-marketplace' );
			echo '<tr class="plugin-update-tr"><td colspan="' . esc_attr( $columns_count ) . '" class="plugin-update"><div class="update-message notice inline notice-error notice-alt"><p>' . wp_kses_post( $notice ) . '</p></div></td></tr>';
		}

		/**
		 * Verify domain.
		 */
		public function wkmp_pro_user_server() {
			if ( empty( call_user_func_array( 'get_transient', array( 'wkmodule' ) ) ) || ! fnmatch( str_replace( ' ', '*', ' wkmduly ' ), call_user_func_array( 'get_transient', array( 'wkmodule' ) ) ) || strlen( call_user_func_array( 'get_transient', array( 'wkmodule' ) ) ) !== 24 ) {
				call_user_func_array( array( \WKPU_Updates::get_instance(), 'wkpu_manage_license_process' ), array() );
			}
		}

		/**
		 * Manage seller central menu.
		 */
		public function wkmp_pro_manage_seller_central_menu() {
			$schema_handler = Includes\WKMP_Install::get_instance();
			$schema_handler->wkmp_create_seller_central_menu();
		}
	}
}
