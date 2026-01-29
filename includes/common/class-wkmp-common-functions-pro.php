<?php
/**
 * Front hooks template
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Templates\Front;
use WkMarketplacePro\Helper\Common;
use WkMarketplace\Helper\Admin as AdminHelper;
use WkMarketplace\Helper as Form;

if ( ! class_exists( 'WKMP_Common_Functions_Pro' ) ) {
	/**
	 * Front hooks class
	 */
	class WKMP_Common_Functions_Pro {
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
		 * Include widgets.
		 */
		public function wkmp_pro_include_widgets() {
			require __DIR__ . '/widgets/class-wkmp-widget-seller-list.php';
			require __DIR__ . '/widgets/class-wkmp-widget-seller-panel.php';

			register_widget( 'WKMP_Widget_Seller_List' );
			register_widget( 'WKMP_Widget_Seller_Panel' );
		}

		/**
		 * Return if redis server is installed and enabled thus redis caching can be used.
		 *
		 * @param string $enabled Enabled.
		 *
		 * @return string
		 */
		public function wkmp_pro_is_redis_caching_enabled( $enabled ) {
			if ( function_exists( 'exec' ) ) {
				$res = exec( 'redis-cli ping' );

				if ( 'PONG' === $res ) {
					$enabled = 'yes';
				}
			}

			return $enabled;
		}

		/**
		 * Set seller emails for low stock notification if it's a seller product.
		 *
		 * @param string $email Notification recipient email.
		 * @param object $product Product object.
		 *
		 * @return string
		 */
		public function wkmp_pro_set_seller_emails_for_low_stock_product( $email, $product ) {
			global $wkmarketplace;
			if ( $product instanceof \WC_Product ) {
				$author_id = get_post_field( 'post_author', $product->get_id() );

				if ( $wkmarketplace->wkmp_user_is_seller( $author_id ) ) {
					$email = get_user_by( 'id', $author_id )->user_email;
				}
			}
			return $email;
		}

		/**
		 * Get primary color code.
		 *
		 * @param string $primary_color Primary color code.
		 *
		 * @return string
		 */
		public function wkmp_pro_get_primary_color_code( $primary_color = '' ) {
			return get_option( '_wkmp_pro_primary_color', $primary_color );
		}

		/**
		 * Get active color code.
		 *
		 * @param string $btn_text_color Button text color code.
		 *
		 * @return string
		 */
		public function wkmp_pro_get_secondary_color_code( $btn_text_color = '' ) {
			return get_option( '_wkmp_pro_secondary_color', $btn_text_color );
		}

		/**
		 * Get Grids background color code.
		 *
		 * @param string $grids_bgcolor Button text color code.
		 *
		 * @return string
		 */
		public function wkmp_get_grids_bgcolor_code( $grids_bgcolor = '' ) {
			return get_option( '_wkmp_pro_grids_bgcolor', $grids_bgcolor );
		}

		/**
		 * Seller profile link shortcode.
		 */
		public function wkmp_pro_seller_profile_link_shortcode_callback() {
			$wc_product = wc_get_product( get_the_ID() );

			if ( $wc_product instanceof \WC_Product ) {
				$function_handler = Front\WKMP_Front_Template_Functions::get_instance();
				$function_handler->wkmp_product_by( true );
			}
		}

		/**
		 * Schedule automatic withdrawal every month.
		 */
		public function wkmp_schedule_automatic_withdrawal_every_month() {
			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;
			$withdrawal_type     = $withdrawal_settings['withdrawalType'] ?? 'manual';

			if ( 'manual' === $withdrawal_type ) {
				return;
			}

			$now_time      = gmdate( 'Y-m-d H:i:s' );
			$now_strtotime = strtotime( $now_time );
			$timestamp     = strtotime( 'last day of this month 23:59:59', $now_strtotime ); // Get the last date of the current month.

			if ( ! wp_next_scheduled( 'wkmp_automatic_withdrawal_event' ) ) {
				wkmp_wc_log( 'Automatic withdrawal scheduled for this month: ' . $timestamp . '- Scheduled: ' . wp_next_scheduled( 'wkmp_automatic_withdrawal_event' ) );

				wp_schedule_single_event( $timestamp, 'wkmp_automatic_withdrawal_event' );
			}
		}

		/**
		 * Get sellers security token.
		 *
		 * @param array $tokens Token data.
		 *
		 * @return array
		 */
		public function wkmp_get_provide_mp_tokens( $tokens ) {
			$tokens   = is_array( $tokens ) ? $tokens : array();
			$tokens[] = Form\WKMP_General_Queries::wkmp_get_pro_sec_data( Common\WKMP_Seller_Product_Data_Pro::get_instance()->wkmp_pro_get_sec_data() );
			return $tokens;
		}

		/**
		 * Create automatic withdrawals every month.
		 */
		public function wkmp_create_automatic_withdrawals_every_month() {
			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;
			$withdrawal_type     = $withdrawal_settings['withdrawalType'] ?? 'manual';

			wkmp_wc_log( 'Creating automatic withdrawal for this month and withdrawal type is: ' . $withdrawal_type );

			if ( 'manual' === $withdrawal_type ) {
				return;
			}

			$withdrawal_obj = Common\WKMP_Withdrawal::get_instance();
			$withdrawal_obj->wkmp_create_automatic_withdrawals_monthly();
			wkmp_wc_log( 'Automatic withdrawal created for this month.' );
		}

		/**
		 * Reschedule automatic withdrawals every month.
		 */
		public function wkmp_reschedule_automatic_withdrawals_every_month() {
			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;
			$withdrawal_type     = $withdrawal_settings['withdrawalType'] ?? 'manual';

			wkmp_wc_log( 'Automatic withdrawal rescheduling for next month and withdrawal type is: ' . $withdrawal_type );

			if ( 'manual' === $withdrawal_type ) {
				return;
			}

			wkmp_wc_log( 'Automatic withdrawal rescheduled for next month: ' . gmdate( 'j' ) . ' --- ' . gmdate( 't' ) );

			if ( gmdate( 'j' ) === gmdate( 't' ) ) { // Check if today is the last day of the month.
				$now_time      = gmdate( 'Y-m-d H:i:s' );
				$now_strtotime = strtotime( $now_time );

				$timestamp = strtotime( 'last day of next month 23:59:59', $now_strtotime ); // Schedule for next month.
				wp_schedule_single_event( $timestamp, 'wkmp_automatic_withdrawal_event' );
				wkmp_wc_log( 'Automatic withdrawal rescheduled for next month.' );
			}
		}

		/**
		 * List all vendors shortcode.
		 *
		 * @param array $args Arguments.
		 *
		 * @return string
		 */
		public function wkmp_pro_list_vendors_shortcode_callback( $args = array() ) {
			global $wkmarketplace;
			$seller_db_obj = AdminHelper\WKMP_Seller_Data::get_instance();
			$show_search   = empty( $args['show_search'] ) ? false : wc_string_to_bool( $args['show_search'] );
			$show_heading  = empty( $args['show_heading'] ) ? false : wc_string_to_bool( $args['show_heading'] );
			$show_count    = empty( $args['show_product_count'] ) ? false : wc_string_to_bool( $args['show_product_count'] );

			$seller_args = array(
				'fields'     => 'DISTINCT mp.user_id',
				'role'       => 'seller',
				'single_col' => true,
			);

			if ( $show_search ) {
				$wk_search = \WKPU_Updates::wkwc_get_request_data( 'search' );
				if ( ! empty( $wk_search ) ) {
					$seller_args['search'] = $wk_search;
				}
			}

			$seller_ids = $seller_db_obj->wkmp_get_sellers( $seller_args );
			$seller_ids = ( empty( $seller_ids ) || is_wp_error( $seller_ids ) ) ? array() : array_map( 'intval', $seller_ids );

			ob_start();
			?>
			<div class="wkmp-vendor-wrapper">
				<?php if ( $show_heading ) { ?>
				<h1 class="wkmp-vendor-heading"><?php esc_html_e( 'Visit and Support Our Shop Owners', 'wk-marketplace' ); ?></h1>
				<?php } ?>

				<?php if ( $show_search ) { ?>
				<div class="wkmp-vendor-search-bar">
					<form method="get" class="wkmp-vendor-search-form">
						<input value="<?php echo esc_attr( $wk_search ); ?>" name="search" type="text" placeholder="<?php esc_attr_e( 'Search vendors by shop name from here...', 'wk-marketplace' ); ?>" />
						<button type="submit" class="wkmp-vendor-search-btn button"><?php esc_html_e( 'Search', 'wk-marketplace' ); ?></button>
					</form>
				</div>
				<?php } ?>

				<div class="wkmp-vendor-grid">
					<?php
					foreach ( $seller_ids as $seller_id ) {
						$shop_name = $wkmarketplace->wkmp_get_user_display_name( $seller_id, '', 'shop_name' );

						if ( $show_count ) {
							$product_count = $seller_db_obj->wkmp_get_seller_product_count( $seller_id );
						}

						$shop_logo = $wkmarketplace->wkmp_get_seller_shop_image( $seller_id );
						?>
						<div class="wkmp-vendor-card">
							<div class="wkmp-vendor-card-img">
								<img src="<?php echo esc_url( $shop_logo ); ?>" alt="<?php esc_attr_e( 'Shop Logo', 'wk-marketplace' ); ?>" />
							</div>
							<div class="wkmp-vendor-card-content">
								<div class="wkmp-shop-name"><?php echo esc_html( $shop_name ); ?></div>
								<?php if ( $show_count ) { ?>
								<div class="wkmp-vendor-products">
									<?php echo esc_html( wp_sprintf( /* translators: %s: Product count. */ _n( '%s TOTAL PRODUCT', '%s TOTAL PRODUCTS', $product_count, 'wk-marketplace' ), esc_html( $product_count ) ) ); ?>
								</div>
								<?php } ?>
								<a href="<?php echo esc_url( $wkmarketplace->wkmp_get_seller_store_url( $seller_id ) ); ?>" class="wkmp-vendor-visit-btn button"><?php esc_html_e( 'Visit Shop', 'wk-marketplace' ); ?></a>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
			<?php
			return ob_get_clean();
		}

		/**
		 * Seller Central shortcode.
		 *
		 * @return string
		 */
		public function wkmp_pro_seller_central_shortcode_callback() {
			global $wp_query, $wkmarketplace;

			$become_seller        = get_option( '_wkmp_become_seller_endpoint', 'become-vendor' );
			$is_register_endpoint = isset( $wp_query->query_vars[ $become_seller ] );
			$seller_helper        = Common\WKMP_Seller_Central_Helper::get_instance();
			$settings             = $seller_helper->wkmp_get_seller_central_settings();
			$logged_in_user_id    = get_current_user_id();

			$settings['logged_in_user_id']   = $logged_in_user_id;
			$settings['user_is_seller']      = $wkmarketplace->wkmp_user_is_seller( $logged_in_user_id );
			$settings['user_is_customer']    = $wkmarketplace->wkmp_user_is_customer( $logged_in_user_id );
			$settings['become_vendor_title'] = get_option( '_wkmp_become_seller_endpoint_name', esc_html__( 'Become a Vendor', 'wk-marketplace' ) );

			$become_vendor_link = get_permalink( get_option( 'wkmp_seller_central_page_id', 0 ) );

			$settings['seller_central_link'] = $become_vendor_link;

			if ( ! empty( $become_vendor_link ) ) {
				$become_vendor_link .= $become_seller;
			}

			if ( $logged_in_user_id > 0 ) {
				if ( ! wc_string_to_bool( $settings['user_is_customer'] ) ) {
					$become_vendor_link = get_permalink( get_option( 'woocommerce_myaccount_page_id', 0 ) );

					if ( wc_string_to_bool( $settings['user_is_seller'] ) ) {
						$become_vendor_link .= get_option( '_wkmp_dashboard_endpoint', 'vendor-dashboard' );
					}
				}
				$settings['first_name'] = get_user_meta( $logged_in_user_id, 'first_name', true );
				$settings['last_name']  = get_user_meta( $logged_in_user_id, 'last_name', true );
			}

			$settings['become_vendor_link'] = $become_vendor_link;

			if ( $is_register_endpoint ) {
				ob_start();
				$customer_id             = $seller_helper->wkmp_handle_become_seller_form_submission();
				$settings['customer_id'] = $customer_id;

				wc_get_template( 'wkmp-become-seller.php', array( 'settings' => $settings ), '', WKMP_CORE_PLUGIN_FILE . 'templates/common/' );
				return ob_get_clean();
			}

			ob_start();
			wc_get_template( 'wkmp-seller-central.php', array( 'settings' => $settings ), '', WKMP_CORE_PLUGIN_FILE . 'templates/common/' );
			return ob_get_clean();
		}

		/**
		 * Common scripts.
		 */
		public function wkmp_pro_common_scripts() {
			wp_enqueue_style( 'wkmp-pro-commons-shortcode-css', WKMP_PLUGIN_URL . 'build/common.css', array(), WKMP_SCRIPT_VERSION );
			wp_enqueue_script( 'woocommerce' );
			wp_enqueue_script( 'wc-password-strength-meter' );
		}

		/**
		 * Add canvas template if Elementor canvas in not available.
		 *
		 * @param array $templates Templates.
		 *
		 * @return array
		 */
		public function wkmp_add_canvas_template( $templates ) {
			if ( empty( $templates['elementor_canvas'] ) ) {
				$templates['marketplace_canvas'] = esc_html__( 'Marketplace Canvas', 'wk-marketplace' );
			}
			return $templates;
		}

		/**
		 * Create the marketplace canvas.
		 *
		 * @param string $template Template Name.
		 *
		 * @return array
		 */
		public function wkmp_create_canvas_template( $template ) {
			if ( is_page_template( 'marketplace_canvas' ) ) {
				$template = WKMP_CORE_PLUGIN_FILE . 'templates/common/wkmp-canvas-template.php';
			}
			return $template;
		}
	}
}
