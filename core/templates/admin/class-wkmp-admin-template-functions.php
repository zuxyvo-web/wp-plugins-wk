<?php
/**
 * Admin template Functions.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

namespace WkMarketplace\Templates\Admin;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Templates\Admin\Seller;
use WkMarketplace\Templates\Admin\Product;
use WkMarketplace\Templates\Admin\Notification;
use WkMarketplace\Templates\Admin\Feedback;
use WkMarketplace\Templates\Admin\Queries;
use WkMarketplace\Templates\Admin\Settings;
use WkMarketplace\Helper as Form;
use WkMarketplace\Helper\Admin as AdminHelper;

if ( ! class_exists( 'WKMP_Admin_Template_Functions' ) ) {
	/**
	 * Admin template class
	 */
	class WKMP_Admin_Template_Functions {
		/**
		 * Form field builder
		 *
		 * @var object
		 */
		protected $form_helper;

		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 *
		 * WKMP_Admin_Template_Functions constructor.
		 */
		public function __construct() {
			$this->form_helper = Form\WKMP_Form_Field_Builder::get_instance();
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
		 * Marketplace Vendors.
		 *
		 * @return void
		 */
		public function wkmp_marketplace_sellers() {
			Seller\WKMP_Seller_Templates_Handler::get_instance();
		}

		/**
		 * Product listing callback.
		 *
		 * @return void
		 */
		public function wkmp_marketplace_products() {
			$obj_product = Product\WKMP_Admin_Product::get_instance();
			$wk_page     = \WKPU_Updates::wkwc_get_request_data( 'page' );
			$success     = \WKPU_Updates::wkwc_get_request_data( 'success', array( 'filter' => 'int' ) );
			?>
			<h1><?php esc_html_e( 'Product List', 'wk-marketplace' ); ?></h1>

			<p class="description"><?php esc_html_e( 'List of all Shop Vendors Products associated with the Marketplace.', 'wk-marketplace' ); ?></p>

			<?php
			if ( in_array( $success, array( 1, 2, 404 ), true ) ) {
				$message      = esc_html__( 'Please select atleast one product.', 'wk-marketplace' );
				$notice_class = 'notice-error';
				if ( 404 !== $success ) {
					$message      = ( $success > 1 ) ? esc_html__( 'Product assigned successfully.', 'wk-marketplace' ) : esc_html__( 'Product trashed successfully. You can restore them from woocommerce product page.', 'wk-marketplace' );
					$notice_class = 'notice-success';
				}
				?>
				<div class="notice wkmp-admin-notice is-dismissible <?php echo esc_attr( $notice_class ); ?>">
					<p><?php echo esc_html( $message ); ?></p>
				</div>
				<?php
			}
			?>
			<form method="get" class="<?php echo esc_attr( $wk_page ); ?>">
				<input type="hidden" name="page" value="<?php echo esc_attr( $wk_page ); ?>"/>
				<?php
				$obj_product->prepare_items();
				$obj_product->search_box( esc_html__( 'Search Products', 'wk-marketplace' ), 'search-box-id' );
				$obj_product->display();
				?>
			</form>
			<?php
		}

		/**
		 * Notification callback
		 *
		 * @return void
		 */
		public function wkmp_marketplace_notifications() {
			Notification\WKMP_Notification_Templates_Handler::get_instance();
		}

		/**
		 * Reviews & rating callback
		 *
		 * @return void
		 */
		public function wkmp_marketplace_feedback() {
			$obj_feedback = Feedback\WKMP_Admin_Feedback::get_instance();

			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );
			$success = \WKPU_Updates::wkwc_get_request_data( 'success', array( 'filter' => 'int' ) );
			?>
			<h1><?php esc_html_e( 'Manage Feedback', 'wk-marketplace' ); ?></h1>
			<?php
			if ( in_array( $success, array( 1, 2, 3, 404 ), true ) ) {
				$message      = esc_html__( 'Please select atleast one feedback.', 'wk-marketplace' );
				$notice_class = 'notice-error';
				if ( 404 !== $success ) {
					$message      = ( $success > 1 ) ? esc_html__( 'Feedback has been disapproved successfully.', 'wk-marketplace' ) : esc_html__( 'Feedback has been approved successfully.', 'wk-marketplace' );
					$message      = ( $success > 2 ) ? esc_html__( 'Feedback has been deleted successfully.', 'wk-marketplace' ) : $message;
					$notice_class = 'notice-success';
				}
				?>
				<div class="notice wkmp-admin-notice is-dismissible <?php echo esc_attr( $notice_class ); ?>">
					<p><?php echo esc_html( $message ); ?></p>
				</div>
				<?php
			}
			?>
			<form method="get" class="<?php echo esc_attr( $wk_page ); ?>">
				<input type="hidden" name="page" value="<?php echo esc_attr( $wk_page ); ?>"/>
				<?php
				$obj_feedback->prepare_items();
				$obj_feedback->search_box( esc_html__( 'Search', 'wk-marketplace' ), 'search-box-id' );
				$obj_feedback->display();
				?>
			</form>
			<?php
		}

		/**
		 * Queries callback
		 *
		 * @return void
		 */
		public function wkmp_marketplace_queries() {
			$obj_queries = Queries\WKMP_Admin_Queries::get_instance();
			$wk_page     = \WKPU_Updates::wkwc_get_request_data( 'page' );

			$transient = get_transient( 'wkmp_deleted_queries_transient' );
			$result    = get_transient( 'wkmp_seller_query_replied_result' );
			?>
			<h1><?php esc_html_e( 'Queries List', 'wk-marketplace' ); ?></h1>
			<?php

			if ( ! empty( $result['message'] ) ) {
				\WKPU_Updates::wkwc_show_admin_notice( $result['message'], $result['type'] ?? 'error' );
			}

			if ( ! empty( $transient ) && in_array( intval( $transient['success'] ), array( 1, 404 ), true ) ) {
				$message      = esc_html__( 'Please select at least one query.', 'wk-marketplace' );
				$notice_class = 'notice-error';
				if ( 404 !== intval( $transient['success'] ) ) {
					$message      = esc_html__( 'Vendor queries has been deleted successfully.', 'wk-marketplace' );
					$notice_class = 'notice-success';
				}
				?>
				<div class="notice wkmp-admin-notice is-dismissible <?php echo esc_attr( $notice_class ); ?>">
					<p><?php echo esc_html( $message ); ?></p>
				</div>
				<?php
				delete_transient( 'wkmp_deleted_queries_transient' );
			}
			?>
			<form method="get" class="<?php echo esc_attr( $wk_page ); ?>">
				<input type="hidden" name="page" value="<?php echo esc_attr( $wk_page ); ?>"/>
				<?php
				$obj_queries->prepare_items();
				$obj_queries->search_box( esc_html__( 'Search', 'wk-marketplace' ), 'search-box-id' );
				$obj_queries->display();
				?>
			</form>
			<?php
		}

		/**
		 * Callback for Admin new menu item.
		 */
		public function wkmp_marketplace_news() {
			$form_helper    = Form\WKMP_Form_Field_Builder::get_instance();
			$seller_data    = AdminHelper\WKMP_Seller_Data::get_instance();
			$sellers        = $seller_data->wkmp_get_sellers( array( 'fields' => 'DISTINCT mp.user_id, u.display_name' ) );
			$seller_options = array_combine( wp_list_pluck( $sellers, 'user_id' ), wp_list_pluck( $sellers, 'display_name' ) );
			$wk_page        = \WKPU_Updates::wkwc_get_request_data( 'page' );
			?>
			<div class="wrap <?php echo esc_attr( $wk_page ); ?>">
				<h1 class="wp-heading-inline"><?php esc_html_e( 'Admin News Settings', 'wk-marketplace' ); ?></h1>
				<div class="wkmp-pro-admin-news-buttons-wrap">
					<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=wkmp_news' ) ); ?>"><?php esc_html_e( 'See All News', 'wk-marketplace' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=wkmp_news' ) ); ?>"><?php esc_html_e( 'Add a New News', 'wk-marketplace' ); ?></a>
				</div>
				<?php require_once WKMP_PLUGIN_FILE . '/templates/admin/news/wkmp-pro-admin-news-settings.php'; ?>
			</div>
			<?php
		}

		/**
		 * Marketplace settings callback
		 *
		 * @return void
		 */
		public function wkmp_marketplace_settings() {
			new Settings\WKMP_Setting_Templates_Handler();
		}

		/**
		 * Marketplace extensions callback
		 *
		 * @return void
		 */
		public function wkmp_marketplace_extensions() {
			echo '<webkul-extensions></webkul-extensions>';
		}

		/**
		 * Marketplace support and services menu.
		 *
		 * @return void
		 */
		public function wkmp_marketplace_support_services() {
			echo '<wk-area></wk-area>';
		}

		/**
		 * Displays restricted search box to allow pro feature.
		 *
		 * @param string $text     The 'submit' button label.
		 * @param string $input_id ID attribute value for the search input field.
		 * @param string $placeholder Search input placeholder.
		 */
		public function wkmp_show_restricted_search_box( $text, $input_id, $placeholder = '' ) {
			$input_id = $input_id . '-search-input';

			$orderby        = \WKPU_Updates::wkwc_get_request_data( 'orderby' );
			$sort_order     = \WKPU_Updates::wkwc_get_request_data( 'order' );
			$post_mime_type = \WKPU_Updates::wkwc_get_request_data( 'post_mime_type' );
			$detached       = \WKPU_Updates::wkwc_get_request_data( 'detached' );

			if ( ! empty( $orderby ) ) {
				echo '<input type="hidden" name="orderby" value="' . esc_attr( $orderby ) . '" />';
			}
			if ( ! empty( $sort_order ) ) {
				echo '<input type="hidden" name="order" value="' . esc_attr( $sort_order ) . '" />';
			}
			if ( ! empty( $post_mime_type ) ) {
				echo '<input type="hidden" name="post_mime_type" value="' . esc_attr( $post_mime_type ) . '" />';
			}
			if ( ! empty( $detached ) ) {
				echo '<input type="hidden" name="detached" value="' . esc_attr( $detached ) . '" />';
			}
			?>
			<p class="search-box">
				<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $text ); ?>:</label>
				<input placeholder="<?php echo esc_attr( $placeholder ); ?>" type="search" id="<?php echo esc_attr( $input_id ); ?>" name="s" value="<?php _admin_search_query(); ?>" />
			<?php submit_button( $text, '', '', false ); ?>
			</p>
			<?php
		}

		/**
		 * Adding screen options n product page.
		 */
		public function wkmp_add_product_screen_options() {
			$screen = get_current_screen();

			// Ensure we are on the right page.
			if ( 'marketplace_page_wk-marketplace-products' !== $screen->id ) {
				return;
			}

			// Option: Items per page.
			add_screen_option(
				'per_page',
				array(
					'label'   => esc_html__( 'Items per page', 'wk-marketplace' ),
					'default' => 20,
					'option'  => 'wkmp_pro_products_per_page',
				)
			);
		}

		/**
		 * Seller List Screen Options.
		 *
		 * @return void
		 */
		public function wkmp_seller_list_screen_option() {
			$screen = get_current_screen();

			// Ensure we are on the right page.
			if ( 'toplevel_page_wk-marketplace' !== $screen->id ) {
				return;
			}

			add_screen_option(
				'per_page',
				array(
					'label'   => esc_html__( 'Sellers Per Page', 'wk-marketplace' ),
					'default' => 10,
					'option'  => 'wkmp_pro_sellers_per_page',
				)
			);
		}
	}
}
