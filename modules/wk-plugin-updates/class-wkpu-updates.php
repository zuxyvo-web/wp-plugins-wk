<?php
/**
 * This file handles the Webkul's plugins real time update notifications.
 *
 * @version 1.0.0
 *
 * @package WK Plugin Updates
 */

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKPU_Updates' ) ) {
	if ( ! class_exists( 'WKPU_Updates_Functions' ) ) {
		require_once __DIR__ . '/class-wkpu-updates-functions.php';
	}

	/**
	 * WKPU_Updates class.
	 */
	class WKPU_Updates extends WKPU_Updates_Functions {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Option key to store plugins data.
		 *
		 * @var string
		 */
		public static $option_key = '';

		/**
		 * Autoload constructor.
		 */
		public function __construct() {
			defined( 'WKPU_UPDATE_VERSION' ) || define( 'WKPU_UPDATE_VERSION', '1.4.1' );
			defined( 'WKPU_UPDATE_DIR_URL' ) || define( 'WKPU_UPDATE_DIR_URL', plugin_dir_url( __FILE__ ) );
			defined( 'WKPU_UPDATE_DIR_PATH' ) || define( 'WKPU_UPDATE_DIR_PATH', plugin_dir_path( __FILE__ ) );
			defined( 'WKPU_UPDATE_OPTION_NAME' ) || define( 'WKPU_UPDATE_OPTION_NAME', 'wkwc_pu_option' );
			defined( 'WKPU_UPDATE_OPTION_FREQUENCY' ) || define( 'WKPU_UPDATE_OPTION_FREQUENCY', DAY_IN_SECONDS );
			defined( 'WKPU_UPDATE_OPTION_DETAILS' ) || define( 'WKPU_UPDATE_OPTION_DETAILS', 'upd_ate' );
			defined( 'WKPU_UPDATE_REMOVE' ) || define( 'WKPU_UPDATE_REMOVE', '_del ' );
			defined( 'WKPU_UPDATE_OPTION' ) || define( 'WKPU_UPDATE_OPTION', 'opt_ion_' );
			defined( 'WKPU_UPDATE_DOMAIN' ) || define( 'WKPU_UPDATE_DOMAIN', '/domain-counter' );
			defined( 'WKPU_UPDATE_HOST' ) || define( 'WKPU_UPDATE_HOST', 'wp-tracking.vachak.com' );
			defined( 'WKPU_UPDATE_SCRIPT_VERSION' ) || define( 'WKPU_UPDATE_SCRIPT_VERSION', filectime( __FILE__ ) );

			$this->init_hooks();
		}

		/**
		 * Initiating hooks.
		 *
		 * @return void
		 */
		public function init_hooks() {
			self::$option_key = WKPU_UPDATE_OPTION_NAME . '_wk_plugins_data';

			add_action( 'init', array( $this, 'wkpu_updates_load_textdomain' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'wkpu_updates_admin_enqueue_scripts' ), 11 );
			add_action( 'wp_enqueue_scripts', array( $this, 'wkpu_updates_front_enqueue_scripts' ) );
			add_action( 'wkwc_after_wk_module_license_table', array( $this, 'wkpu_updates_show_envato_token_settings' ) );
			add_action( 'admin_init', array( $this, 'wkpu_updates_init_envato_token_settings' ) );
			add_action( 'install_plugins_pre_webkul', array( $this, 'wkpu_updates_webkul_plugin_install_callback' ) );
			add_action( 'plugins_loaded', array( $this, 'wkpu_updates_collect_webkul_plugins_every_day' ), 999 );
			add_action( 'pre_current_active_plugins', array( $this, 'wkpu_updates_plugins_meta_data' ) );

			add_filter( 'install_plugins_tabs', array( $this, 'wkpu_updates_add_plugin_install_tab' ) );
			add_filter( 'extra_plugin_headers', array( $this, 'wkpu_updates_extra_headers' ) );
			add_filter( 'plugin_row_meta', array( $this, 'wkpu_add_view_details_row_meta' ), 10, 2 );

			// Unset webkul's pro plugins from update check request.
			add_filter( 'http_request_args', array( $this, 'wkpu_updates_api_requests' ), 5, 2 );

			// Inject plugin updates into the response array.
			add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'wkpu_update_transient_plugins' ), 5 );
			add_filter( 'pre_set_transient_update_plugins', array( $this, 'wkpu_update_transient_plugins' ), 5 );

			// Inject plugin information into the API calls.
			add_filter( 'plugins_api', array( $this, 'wkpu_update_add_view_details_popup_info' ), 10, 3 );
			add_action( 'wp_footer', array( $this, 'wkpu_updates_front_footer_info' ) );

			add_action( 'init', array( $this, 'wkpu_updates_init_background_indexer' ), 110 );
			add_action( 'admin_notices', array( $this, 'wkpu_updates_maybe_show_notices' ) );
			add_action( 'upgrader_process_complete', array( $this, 'wkpu_updates_after_plugin_installed' ), 10, 2 );

			add_action( 'wp_ajax_wp_pcc_save_purchase_code', array( $this, 'wkwc_addons_pcc_save' ) );
			add_action( 'wp_ajax_wp_pcc_remove_purchase_code', array( $this, 'wkmp_pro_pcc_remove' ) );
		}

		/**
		 * Get Plugins data.
		 *
		 * @version 1.4.0
		 * @LWDT: 202510152000
		 *
		 * @return array existing plugin array.
		 */
		public static function wp_pcc_get_plugin_data() {
			$fields = array(
				'Name'       => 'Plugin Name',
				'Version'    => 'Version',
				'Plugin_Url' => 'Plugin URI',
				'Author'     => 'Author',
			);

			$active_plugins = get_option( 'active_plugins' );

			if ( is_multisite() ) {
				$active_plugins = array_merge( $active_plugins, array_flip( get_site_option( 'active_sitewide_plugins', array() ) ) );
			}

			$existing_plugin = array_filter(
				array_map(
					function ( $data ) use ( $fields ) {
							return array(
								'module' => get_file_data( WP_PLUGIN_DIR . '/' . $data, $fields ),
								'dir'    => $data,
							);
					},
					array_filter(
						$active_plugins,
						function ( $plugin ) use ( $fields ) {
							$plugin_data = get_file_data( WP_PLUGIN_DIR . '/' . $plugin, $fields );
							$author      = empty( $plugin_data['Author'] ) ? ( empty( $plugin_data['author'] ) ? '' : $plugin_data['author'] ) : $plugin_data['Author'];

							if ( ! empty( $plugin_data['Plugin_Url'] ) && 'webkul' === strtolower( $author ) ) {
								return $plugin;
							}
						}
					)
				),
				function ( $plugin_data ) {
					if ( empty( get_option( 'wp_pcc_' . str_replace( ' ', '_', strtolower( $plugin_data['module']['Name'] ) ) ) ) ) {
						return $plugin_data;
					}
				}
			);

			if ( ! empty( $existing_plugin ) ) {
				usort(
					$existing_plugin,
					function ( $a, $b ) {
						return floatval( $a['module']['Version'] ) < floatval( $b['module']['Version'] ) ? 1 : 0;
					}
				);
			}
			return ! empty( array_values( $existing_plugin )[0] ) ? array_values( $existing_plugin )[0] : array();
		}

		/**
		 * Add notice in admin side.
		 */
		public static function wkwc_add_script_notice() {
			$message = esc_html__( 'You are not authorized. Kindly remove the custom script and add the license key.', 'wkpu_updates' );
			self::wkwc_show_admin_notice( $message, 'error' );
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
	WKPU_Updates::get_instance();
}

if ( ! function_exists( 'wkwc_create_menu' ) ) {
	/**
	 * Create Module Menus.
	 *
	 * @param array   $menus_list Contains all menu.
	 * @param array   $class_obj Contains class object.
	 * @param boolean $is_class Contains contain structure is class based or function based.
	 *
	 * @LWDT: 202510151520
	 * @version 1.4.0
	 *
	 * @return void.
	 */
	function wkwc_create_menu( $menus_list, $class_obj, $is_class = true ) {
		$plugin_info = \WKPU_Updates::wp_pcc_get_plugin_data();
		$plugin_name = '';
		if ( ! empty( $plugin_info ) ) {
			$plugin_name = ! empty( $plugin_info['module']['Name'] ) ? $plugin_info['module']['Name'] : '';
		}

		if ( ! empty( $menus_list ) && ! empty( $class_obj ) ) {
			if ( ! empty( $menus_list ) ) {
				$validate_license = array( 'wkwc-addons-support-services', 'wkwc-addons-extensions', 'wkwc-addons-license', 'wkwc-addons', 'wkwp-addons-support-services', 'wkwp-addons-extensions', 'wkwp-addons-license', 'wkwp-addons', 'wc-pos-support-and-services', 'wc-pos-extensions', 'wc-pos-licence', 'wk-marketplace-license', 'wk-marketplace-extensions', 'wk-marketplace-support-services' );
				foreach ( $menus_list as $value ) {
					$callback_func = empty( $value['callback'] ) ? '' : $value['callback'];
					$callback      = empty( $callback_func ) ? '' : array( $class_obj, $callback_func );

					if ( ! in_array( $value['menu_slug'], $validate_license, true ) ) {
						if ( ! empty( $plugin_name ) ) {
							$callback = array( 'WKPU_Updates', 'wkwc_add_script_notice' );
						}
					}

					if ( ! $is_class && ! empty( $callback_func ) ) {
						$callback = $callback_func;
					}

					if ( empty( $value['parent_slug'] ) ) {
						$menu_arr           = array(
							! empty( $value['page_title'] ) ? $value['page_title'] : '',
							! empty( $value['menu_title'] ) ? $value['menu_title'] : '',
							! empty( $value['capability'] ) ? $value['capability'] : 'manage_options',
							$value['menu_slug'],
							$callback,
							! empty( $value['icon'] ) ? $value['icon'] : '',
							! empty( $value['position'] ) ? $value['position'] : 55,
						);
						$menu_screen_option = call_user_func_array( 'add_menu_page', $menu_arr );
						if ( ! empty( $value['screen_option_callback'] ) && $value['screen_option'] ) {
							add_action( 'load-' . $menu_screen_option, array( $class_obj, $value['screen_option_callback'] ) );
						}
					} else {
						$submenu_arr = array(
							$value['parent_slug'],
							! empty( $value['page_title'] ) ? $value['page_title'] : '',
							! empty( $value['menu_title'] ) ? $value['menu_title'] : '',
							! empty( $value['capability'] ) ? $value['capability'] : 'manage_options',
							$value['menu_slug'],
							$callback,
						);
						if ( ! empty( $value['position'] ) ) {
							$submenu_arr[] = $value['position'];
						}
						$submenu_screen_option = call_user_func_array( 'add_submenu_page', $submenu_arr );
						if ( ! empty( $value['screen_option_callback'] ) && $value['screen_option'] ) {
							add_action( 'load-' . $submenu_screen_option, array( $class_obj, $value['screen_option_callback'] ) );
						}
					}
				}
			}
		}
	}
}
