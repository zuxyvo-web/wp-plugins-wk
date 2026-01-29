<?php
/**
 * Admin End Functions
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplace\Includes\Admin;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WKPU_Updates;
use WkMarketplace\Helper\Admin as Helper;
use WkMarketplace\Helper\Front;
use WkMarketplace\Templates\Front as FrontTemplates;
use WkMarketplace\Includes\Front as IncludeFront;

if ( ! class_exists( 'WKMP_Admin_Functions' ) ) {
	/**
	 * Admin hooks class
	 */
	class WKMP_Admin_Functions {
		/**
		 * Template handler
		 *
		 * @var object
		 */
		protected $template_handler;

		/**
		 * Seller class object.
		 *
		 * @var Helper\WKMP_Seller_Data
		 */
		protected $seller_obj;

		/**
		 * Constructor of the class.
		 *
		 * WKMP_Admin_Functions constructor.
		 *
		 * @param null $template_handler Template handler.
		 */
		public function __construct( $template_handler = null ) {
			$this->template_handler = $template_handler;
			$this->seller_obj       = Helper\WKMP_Seller_Data::get_instance();
		}

		/**
		 * Prevent seller admin access.
		 *
		 * @return void
		 */
		public function wkmp_prevent_seller_admin_access() {
			if ( wp_doing_ajax() ) {
				return;
			}

			if ( is_user_logged_in() ) {
				$user         = wp_get_current_user();
				$current_dash = get_user_meta( $user->ID, 'wkmp_seller_backend_dashboard', true );
				if ( in_array( 'wk_marketplace_seller', $user->roles, true ) && empty( $current_dash ) ) {
					$redirect = esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . get_option( '_wkmp_dashboard_endpoint', 'vendor-dashboard' ) );
					wp_safe_redirect( $redirect );
					exit;
				}
			}
		}

		/**
		 * Register Options
		 *
		 * @return void
		 */
		public function wkmp_register_marketplace_options() {
			register_setting( 'wkmp-general-settings-group', '_wkmp_default_commission', array( $this, 'wkmp_validate_seller_commission_update' ) );
			register_setting( 'wkmp-general-settings-group', 'wkmp_select_seller_page', array( $this, 'wkmp_update_selected_seller_page' ) );

			$general_settings = array( '_wkmp_seller_delete', 'wkmp_shop_name_visibility', 'wkmp_shop_url_visibility' );

			foreach ( $general_settings as $field ) {
				register_setting( 'wkmp-general-settings-group', $field );
			}

			$product_settings = apply_filters(
				'wkmp_admin_product_settings_fields',
				array(
					'_wkmp_wcml_allow_product_translate',
					'_wkmp_seller_allowed_product_types',
					'_wkmp_seller_allowed_categories',
					'_wkmp_enable_minimum_order_amount',
					'_wkmp_minimum_order_amount',
					'_wkmp_seller_min_amount_admin_default',
					'_wkmp_enable_product_qty_limit',
					'_wkmp_max_product_qty_limit',
				),
			);

			foreach ( $product_settings as $field ) {
				register_setting( 'wkmp-product-settings-group', $field );
			}

			register_setting( 'wkmp-google-analytics-settings-group', '_wkmp_google_map_api_key' );

			$assets_settings = apply_filters( 'wkmp_admin_assets_settings_fields', array( '_wkmp_is_seller_email_visible', '_wkmp_is_seller_contact_visible', '_wkmp_is_seller_address_visible', '_wkmp_is_seller_social_links_visible' ) );

			foreach ( $assets_settings as $field ) {
				register_setting( 'wkmp-assets-settings-group', $field );
			}
		}

		/**
		 * Updating seller commission with validation between 0 to 100.
		 *
		 * @param float $commission Commission.
		 *
		 * @return float|string
		 */
		public function wkmp_validate_seller_commission_update( $commission ) {
			$commission = is_null( $commission ) ? '' : wc_format_decimal( trim( stripslashes( $commission ) ) );

			if ( is_numeric( $commission ) && $commission >= 0 && $commission <= 100 ) {
				return $commission;
			}

			add_settings_error( '_wkmp_default_commission', 'commission-error', ( /* translators: %s Commission */sprintf( esc_html__( 'Invalid default commission value %s. Must be between 0 & 100.', 'wk-marketplace' ), esc_attr( $commission ) ) ), 'error' );

			return '';
		}

		/**
		 * Updating selected seller page along with managing shortcode content on new page.
		 *
		 * @param int $new_seller_page_id New seller page id.
		 *
		 * @return int
		 */
		public function wkmp_update_selected_seller_page( $new_seller_page_id ) {
			$seller_page_id = get_option( 'wkmp_seller_page_id', 0 );

			if ( intval( $seller_page_id ) !== intval( $new_seller_page_id ) ) {
				$new_seller_page = get_post( $new_seller_page_id );
				$new_seller_slug = isset( $new_seller_page->post_name ) ? $new_seller_page->post_name : '';
				if ( empty( $new_seller_slug ) ) {
					return $seller_page_id;
				}
				update_option( 'wkmp_seller_page_id', $new_seller_page_id );
				update_option( 'wkmp_seller_page_slug', $new_seller_slug );

				// Updating marketplace shortcode in new page content.
				$new_content = array(
					'ID'           => $new_seller_page_id,
					'post_content' => '[marketplace]',
				);

				// Update the post into the database.
				wp_update_post( $new_content );

				// Remove marketplace shortcode from previous seller assigned page.
				$old_content = array(
					'ID'           => $seller_page_id,
					'post_content' => '',
				);
				wp_update_post( $old_content );

				flush_rewrite_rules( false );
			}

			return $new_seller_page_id;
		}

		/**
		 * Create submenu pages.
		 *
		 * @return void
		 */
		public function wkmp_create_submenu_menu() {
			$capability = apply_filters( 'wkmp_dashboard_menu_capability', 'manage_marketplace' );

			add_submenu_page(
				'wk-marketplace',
				esc_html__( 'Extensions', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
				esc_html__( 'Extensions', 'wk-marketplace' ),
				$capability,
				'wk-marketplace-extensions',
				array(
					$this->template_handler,
					'wkmp_marketplace_extensions',
				)
			);

			add_submenu_page(
				'wk-marketplace',
				esc_html__( 'Support & Services', 'wk-marketplace' ) . ' | ' . esc_html__( 'Marketplace', 'wk-marketplace' ),
				esc_html__( 'Support & Services', 'wk-marketplace' ),
				$capability,
				'wk-marketplace-support-services',
				array(
					$this->template_handler,
					'wkmp_marketplace_support_services',
				)
			);
		}

		/**
		 * Set screen options.
		 *
		 * @param string  $status Status.
		 * @param string  $option Option Name.
		 * @param integer $value Option Value.
		 *
		 * @return $value
		 */
		public function wkmp_set_screen( $status, $option, $value ) {
			$options = array( 'wkmp_pro_sellers_per_page', 'wkmp_pro_products_per_page' );
			if ( in_array( $option, $options, true ) ) {
				return $value;
			}

			return $status;
		}

		/**
		 * Set screen ids
		 *
		 * @param array $ids IDs.
		 *
		 * @return array
		 */
		public function wkmp_set_wc_screen_ids( $ids ) {
			array_push( $ids, 'toplevel_page_wk-marketplace', 'marketplace_page_wk-marketplace-settings', 'marketplace_page_wk-marketplace' );

			return $ids;
		}

		/**
		 * Admin end scripts
		 *
		 * @return void
		 */
		public function wkmp_admin_scripts() {
			wp_enqueue_style( 'wkmp-admin-style', WKMP_PLUGIN_URL . 'build/admin.css', array(), WKMP_SCRIPT_VERSION );
			wp_enqueue_style( 'wkmp-admin-wc-style', plugins_url() . '/woocommerce/assets/client/admin/admin-layout/style.css', array(), WC_VERSION );
			wp_enqueue_script( 'wc-select', plugins_url() . '/woocommerce/assets/js/select2/select2.min.js', array(), WKMP_SCRIPT_VERSION, true );

			wp_enqueue_script( 'wkmp-admin-script', WKMP_PLUGIN_URL . 'build/admin.js', array( 'wc-select' ), WKMP_SCRIPT_VERSION, true );

			$ajax_obj = array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'ajaxNonce' => wp_create_nonce( 'wkmp-admin-nonce' ),
			);

			wp_localize_script(
				'wkmp-admin-script',
				'wkmpObj',
				array(
					'ajax'                 => $ajax_obj,
					'text_required'        => esc_html__( 'This field is required', 'wk-marketplace' ),
					'text_wrong'           => esc_html__( 'Something went wrong.!', 'wk-marketplace' ),
					'text_processing'      => esc_html__( 'Processing...', 'wk-marketplace' ),
					'text_sure'            => esc_html__( 'Are you sure ?', 'wk-marketplace' ),
					'text_unique'          => esc_html__( 'This field must be unique', 'wk-marketplace' ),
					'pay_confirm'          => esc_html__( 'Are you sure you want to pay?', 'wk-marketplace' ),
					'order_status_confirm' => esc_html__( 'Are you sure you want to change status?', 'wk-marketplace' ),
					'already_paid'         => esc_html__( 'Payment has already been done for order id: ', 'wk-marketplace' ),
					'shop_name'            => esc_html__( 'Please fill shop name.', 'wk-marketplace' ),
					'failed_btn'           => esc_html__( 'Failed', 'wk-marketplace' ),
					'reply_error'          => esc_html__( 'Message should be more than five character.', 'wk-marketplace' ),
					'no_result'            => esc_html__( 'No results found', 'wk-marketplace' ),
					'ship_confirm'         => esc_html__( 'Are you sure? Have you updated your shipping methods? This notice will be permanently disabled.', 'wk-marketplace' ),
					'src'                  => array(
						'handle'    => apply_filters_ref_array( __FUNCTION__ . '_nonce_security', array( array() ) ),
						'wp_encode' => 'wp_' . __FUNCTION__,
					),
				)
			);

			$wk_page = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( 'wk-marketplace-support-services' === $wk_page ) {
				wp_enqueue_script( 'wkmp-admin-support-services', 'https://webkul.com/common/modules/wksas.bundle.js', array(), WKMP_SCRIPT_VERSION, true );
			}
			if ( 'wk-marketplace-extensions' === $wk_page ) {
				wp_enqueue_script( 'wkmp-admin-extensions', 'https://wpdemo.webkul.com/wk-extensions/client/wk.ext.js', array(), WKMP_SCRIPT_VERSION, true );
			}
		}

		/**
		 * Menu invoice page.
		 *
		 * @return void
		 */
		public function wkmp_virtual_menu_invoice_page() {
			$hook = add_submenu_page(
				'',
				esc_html__( 'Invoice', 'wk-marketplace' ),
				esc_html__( 'Invoice', 'wk-marketplace' ),
				'edit_posts',
				'invoice',
				function () {
				}
			);
			add_action(
				'load-' . $hook,
				function () {
					if ( is_user_logged_in() && is_admin() ) {
						$wk_page       = \WKPU_Updates::wkwc_get_request_data( 'page' );
						$order_id_hash = \WKPU_Updates::wkwc_get_request_data( 'order_id' );

						if ( 'invoice' === $wk_page && ! empty( $order_id_hash ) ) {
							wp_enqueue_style( 'wkmp-invoice-style', WKMP_PLUGIN_URL . 'build/invoice.css', array(), WKMP_SCRIPT_VERSION, 'all' );
						}

						$order_id = \WKPU_Updates::wkwc_get_request_data( 'order_id' );
						$order_id = base64_decode( $order_id ); //phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
						$this->wkmp_admin_end_invoice( $order_id );
					} else {
						wp_die( '<h1>' . esc_html__( 'Cheatin’ uh?', 'wk-marketplace' ) . '</h1><p>' . esc_html__( 'Sorry, you are not allowed to access invoice.', 'wk-marketplace' ) . '</p>' );
					}
					exit;
				}
			);
		}

		/**
		 * Order invoice button.
		 *
		 * @param \WC_Order $order order object.
		 */
		public function wkmp_order_invoice_button( $order ) {
			if ( 'trash' === $order->get_status() ) {
				return;
			}
			$listing_actions = array(
				'invoice' => array(
					'name' => esc_html__( 'Invoice', 'wk-marketplace' ),
					'alt'  => esc_html__( 'Invoice', 'wk-marketplace' ),
					'url'  => wp_nonce_url( admin_url( 'edit.php?page=invoice&order_id=' . base64_encode( $order->get_id() ) ), 'generate_invoice', 'invoice_nonce' ),
				),
			);

			foreach ( $listing_actions as $action => $data ) {
				?>
				<a href="<?php echo esc_url( $data['url'] ); ?>" class="<?php echo esc_attr( $action ); ?>" target="_blank" title="<?php echo esc_attr( $data['alt'] ); ?>"><span class="dashicons dashicons-media-default"></span></a>
				<?php
			}
		}

		/**
		 * Admin side invoice.
		 *
		 * @param int $order_id order id.
		 */
		public function wkmp_admin_end_invoice( $order_id ) {
			$admin_order = wc_get_order( $order_id );
			require_once WKMP_CORE_PLUGIN_FILE . 'templates/admin/wkmp-admin-order-invoice.php';
		}

		/**
		 * Admin Notice.
		 *
		 * @return void
		 */
		public function wkmp_show_notice_on_seller_paid_by_admin() {
			$order_ids = \WKPU_Updates::wkwc_get_request_data(
				'oid',
				array(
					'method' => 'post',
					'flag'   => 'array',
				)
			);

			if ( ! empty( $order_ids ) ) {
				$message = esc_html__( 'Payment has been successfully done.', 'wk-marketplace' );
				\WKPU_Updates::wkwc_show_admin_notice(
					$message,
					'success',
					array(
						'paragraph_wrap' => true,
						'dismissible'    => true,
					)
				);
			}
		}

		/**
		 * Extra user profile.
		 *
		 * @param object $user User object.
		 */
		public function wkmp_extra_user_profile_fields( $user ) {
			$show_fields = false;

			if ( ! $user instanceof \WP_User && 'add-new-user' === $user ) {
				$show_fields = true;
			}

			if ( is_multisite() && ! $show_fields && 'add-existing-user' === $user ) {
				$show_fields = true;
			}

			require WKMP_CORE_PLUGIN_FILE . 'templates/admin/user/wkmp-user-profile.php';
		}

		/**
		 * Add Seller meta-box.
		 *
		 * @return void
		 */
		public function wkmp_add_seller_metabox() {
			global $current_user;
			if ( ! in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				add_meta_box( 'seller-meta-box', esc_html__( 'Vendor', 'wk-marketplace' ), array( $this, 'wkmp_seller_metabox' ), 'product', 'side', 'low', null );
			}
		}

		/**
		 * Seller meta-box.
		 *
		 * @return void
		 */
		public function wkmp_seller_metabox() {
			global $post, $wkmarketplace;

			$seller_ids = $this->seller_obj->wkmp_get_sellers(
				array(
					'fields'     => 'DISTINCT mp.user_id',
					'role'       => 'seller',
					'single_col' => true,
				)
			);

			$seller_ids = array_map( 'intval', $seller_ids );

			wp_nonce_field( 'wkmp_save_meta_box_seller', 'wkmp_seller_meta_box_nonce' );
			?>
			<div class="wkmp-product-assigned-seller">
				<select name="seller_id">
					<option value="<?php echo esc_attr( get_current_user_id() ); ?>">--<?php esc_html_e( 'Select Vendor', 'wk-marketplace' ); ?>---</option>
					<?php
					foreach ( $seller_ids as $user_id ) {
						$display_name = $wkmarketplace->wkmp_get_user_display_name( $user_id );
						?>
						<option value="<?php echo esc_attr( $user_id ); ?>" <?php echo ( intval( $post->post_author ) === intval( $user_id ) ) ? 'selected' : ''; ?>><?php echo esc_html( $display_name ); ?></option>
						<?php
					}
					?>
				</select>
			</div>
			<?php
		}

		/**
		 * Functions changing the order status.
		 *
		 * @param int $order_id order id.
		 * @param int $old_status order old status.
		 * @param int $new_status order new status.
		 */
		public function wkmp_order_status_changed_action( $order_id, $old_status, $new_status ) {
			$obj = Helper\WKMP_Seller_Order_Data::get_instance();
			$obj->wkmp_update_order_status_on_changed( $order_id, $new_status );
		}

		/**
		 * Deleting seller from MP table on deletion of the seller from WP users screen.
		 *
		 * @param int      $user_id User id.
		 * @param int      $reassign Userid to re-assign.
		 * @param \WP_User $user User object.
		 *
		 * @hooked 'deleted_user' action hook.
		 */
		public function wkmp_delete_seller_on_user_delete( $user_id, $reassign, $user ) {
			if ( $user instanceof \WP_User && in_array( 'wk_marketplace_seller', $user->roles, true ) ) {
				$this->seller_obj->wkmp_delete_seller( $user_id );
				wkmp_wc_log( "Seller deleted on deleted wp user from users screen: $user_id, Reassign user: $reassign" );
				$this->wkmp_delete_custom_user_data( $user_id );
			}
		}

		/**
		 * Adding max qty filed.
		 *
		 * @hooked woocommerce_product_options_inventory_product_data
		 */
		public function wkmp_add_max_qty_field() {
			global $product_object;
			if ( 'grouped' !== $product_object->get_type() ) {
				woocommerce_wp_text_input(
					array(
						'id'                => '_wkmp_max_product_qty_limit',
						'value'             => $product_object->get_meta( '_wkmp_max_product_qty_limit' ),
						'label'             => __( 'Maximum Purchasable Quantity', 'wk-marketplace' ),
						'placeholder'       => __( 'Enter Maximum Purchasable Quantity', 'wk-marketplace' ),
						'desc_tip'          => true,
						'custom_attributes' => array( 'min' => 0 ),
						'description'       => __( 'Customer can add only this max quantity in their carts.', 'wk-marketplace' ),
					)
				);
			}
		}

		/**
		 * Removing restricted categories for seller product category filter in backend product listing.
		 *
		 * @param array $filters Product filters.
		 *
		 * @return array
		 */
		public function wkmp_remove_restricted_cats( $filters ) {
			global $wkmarketplace;
			$seller_id = get_current_user_id();
			if ( $wkmarketplace->wkmp_user_is_seller( $seller_id ) && ! empty( $filters['product_category'] ) ) {
				$filters['product_category'] = array( $this, 'wkmp_filtered_product_category' );
			}
			return $filters;
		}

		/**
		 * Filtered product category for admin listing.
		 *
		 * @return void
		 */
		public function wkmp_filtered_product_category() {
			$categories_count = (int) wp_count_terms( 'product_cat' );

			if ( $categories_count <= apply_filters( 'woocommerce_product_category_filter_threshold', 100 ) ) {
				$seller_id    = get_current_user_id();
				$allowed_cats = get_user_meta( $seller_id, 'wkmp_seller_allowed_categories', true );

				if ( empty( $allowed_cats ) ) {
					$allowed_cats = get_option( '_wkmp_seller_allowed_categories', array() );
				}

				$allowed_cat_ids = array();

				if ( ! empty( $allowed_cats ) ) {
					foreach ( $allowed_cats as $allowed_cat ) {
						$cat               = get_term_by( 'slug', $allowed_cat, 'product_cat' );
						$allowed_cat_ids[] = $cat->term_id;
					}
				}

				$categories_ids = get_terms(
					array(
						'taxonomy' => 'product_cat',
						'fields'   => 'ids',
					)
				);

				$allowed_ids = array_diff( $categories_ids, $allowed_cat_ids );

				$args = array(
					'option_select_text' => __( 'Filter by category', 'wk-marketplace' ),
					'hide_empty'         => 0,
					'show_count'         => 0,
				);

				if ( ! empty( $allowed_ids ) ) {
					$args['exclude'] = $allowed_ids;
				}

				wc_product_dropdown_categories( $args );
			} else {
				$current_category_slug = \WKPU_Updates::wkwc_get_request_data( 'product_cat' );
				$current_category      = $current_category_slug ? get_term_by( 'slug', $current_category_slug, 'product_cat' ) : false;
				?>
				<select class="wc-category-search" name="product_cat" data-placeholder="<?php esc_attr_e( 'Filter by category', 'wk-marketplace' ); ?>" data-allow_clear="true">
					<?php if ( $current_category_slug && $current_category ) : ?>
						<option value="<?php echo esc_attr( $current_category_slug ); ?>" selected="selected"><?php echo esc_html( htmlspecialchars( wp_kses_post( $current_category->name ) ) ); ?></option>
					<?php endif; ?>
				</select>
				<?php
			}
		}

		/**
		 * Updating seller order mapping on creating new order from admin.
		 *
		 * @param int $order_id Order id.
		 *
		 * @hooked 'woocommerce_new_order' action hook.
		 *
		 * @return void
		 */
		public function wkmp_update_seller_order_mapping( $order_id ) {
			wkmp_wc_log( "WKMP admin created new order: $order_id" );

			if ( $order_id > 0 ) {
				$wc_order = wc_get_order( $order_id );

				if ( $wc_order instanceof \WC_Order ) {
					global $wkmarketplace;
					$items        = $wc_order->get_items();
					$author_array = array();

					foreach ( $items as $item ) {
						$assigned_seller = wc_get_order_item_meta( $item->get_id(), 'assigned_seller', true );
						$assigned_seller = empty( $assigned_seller ) ? get_post_field( 'post_author', $item->get_product_id() ) : $assigned_seller;

						if ( empty( $assigned_seller ) || ! $wkmarketplace->wkmp_user_is_seller( $assigned_seller ) ) {
							continue;
						}

						if ( ! in_array( $assigned_seller, $author_array, true ) ) {
							$author_array[] = $assigned_seller;
						}
					}

					$author_array = array_unique( $author_array );
					$db_obj_order = Front\WKMP_Order_Queries::get_instance();

					$db_obj_order->wkmp_update_seller_orders( $author_array, $order_id );

					$template_handler = FrontTemplates\WKMP_Front_Template_Functions::get_instance();
					$function_handler = new IncludeFront\WKMP_Front_Functions( $template_handler );

					$function_handler->wkmp_add_order_commission_data( $order_id );
				}
			}
		}

		/**
		 * Updating sold by order item meta on creating order from admin.
		 *
		 * @param int    $item_id Item id.
		 * @param object $item WC_Order_Item_Product object.
		 * @param int    $order_id Order id.
		 *
		 * @hooked 'woocommerce_new_order_item' action hook.
		 *
		 * @return void
		 */
		public function wkmp_update_soldby_to_admin_order( $item_id, $item, $order_id ) {
			wkmp_wc_log( "WKMP admin creating new order item id: $item_id, Order id: $order_id" );

			if ( $item instanceof \WC_Order_Item_Product && $order_id > 0 ) {
				$prod_id = $item->get_product_id();
				wkmp_wc_log( "WKMP admin creating new order item product id: $prod_id" );

				if ( $prod_id > 0 ) {
					$author_id = get_post_field( 'post_author', $prod_id );
					wkmp_wc_log( "WKMP admin creating new order item product author id: $author_id" );
					$item->update_meta_data( esc_html__( 'Sold By', 'wk-marketplace' ), 'wkmp_seller_id=' . $author_id );
					$item->save_meta_data();
				}
			}
		}

		/**
		 * Show admin notices for different purposes.
		 *
		 * @return void
		 */
		public function wkmp_maybe_show_notices_on_admin() {
			if ( 'no' === get_option( 'woocommerce_enable_myaccount_registration', 'no' ) ) { // For my-account registration disabled.
				$message = wp_sprintf( /* translators: %1$s Settings page link, %2$s: Closing tag. */esc_html__( 'To allow seller registration %1$s setting must be checked from %2$s ', 'wk-marketplace' ), '<b>' . esc_html__( 'Allow customers to create an account on the My account page', 'wk-marketplace' ) . '</b>', '<a href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=account' ) ) . '">' . esc_html__( 'WooCommerce Account Settings', 'wk-marketplace' ) . '</a>' );
				\WKPU_Updates::wkwc_show_admin_notice( $message, 'error' );
			}

			if ( ! wc_string_to_bool( get_option( 'wkmp_shipping_update_notice_dismissed', false ) ) ) {
				$zones = \WC_Shipping_Zones::get_zones();

				if ( ! empty( $zones ) ) {
					$message         = wp_sprintf( /* translators: %s Settings test, %s: Setting page link */esc_html__( 'Marketplace Shipping Update: We have restructured the shipping architecture to fully utilize with native WooCommerce Shipping Methods with our Marketplace for admin and vendors both. Please update your %1$s Shipping Methods.%2$s accordingly.', 'wk-marketplace' ), '<a href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=shipping' ) ) . '">', '</a>' );
					$shipping_option = get_option( 'wkmp_shipping_option', 'woocommerce' );

					if ( 'marketplace' === $shipping_option ) {
						$message .= esc_html__( ' Instruct your vendors to reconfigure theirs as well to ensure compatibility with the new system.', 'wk-marketplace' );
					}

					$args = array(
						'paragraph_wrap' => true,
						'dismissible'    => true,
						'id'             => 'wkmp_shipping_update_notice',
						'attributes'     => array( 'data-admin_id' => get_current_user_id() ),
					);

					\WKPU_Updates::wkwc_show_admin_notice( $message, 'info', $args );
				}
			}
		}

		/**
		 * Hide other seller's post comments.
		 *
		 * @param array $args Comment args.
		 *
		 * @hooked 'comments_list_table_query_args' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_hide_other_comments_on_seller_dashboard( $args ) {
			global $pagenow;
			if ( 'edit-comments.php' === $pagenow ) {
				$user  = wp_get_current_user();
				$value = ! empty( $args['author__in'] ) ? $args['author__in'] : array();

				if ( is_array( $value ) && ! in_array( $user->ID, $value, true ) && in_array( 'wk_marketplace_seller', (array) $user->roles, true ) ) {
					$value[] = $user->ID;
				}

				$args['author__in'] = $value;
			}

			return $args;
		}

		/**
		 * Remove marketplace vendor role from change role to Dropdown on WP Users table.
		 * Its causing error on vendor profile as no shop slug were assigned.
		 *
		 * @param array $editable_roles Editable roles.
		 *
		 * @hooked 'editable_roles' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_remove_seller_from_change_role_to( $editable_roles ) {
			global $pagenow;

			if ( array_key_exists( 'wk_marketplace_seller', $editable_roles ) && 'users.php' === $pagenow ) {
				unset( $editable_roles['wk_marketplace_seller'] );
			}

			return $editable_roles;
		}

		/**
		 * Delete seller data.
		 *
		 * @param int $seller_id seller id.
		 *
		 * @hooked 'deleted_user' action hook.
		 *
		 * @return void
		 */
		public function wkmp_delete_custom_user_data( $seller_id ) {
			global $wpdb;

			$seller_zone_ids = apply_filters( 'wkmp_get_seller_shipping_zones', array(), $seller_id );
			$seller_zone_ids = array_map( 'intval', $seller_zone_ids );

			if ( ! empty( $seller_zone_ids ) ) {
				$placeholders = implode( ',', array_fill( 0, count( $seller_zone_ids ), '%d' ) );
				$sql          = "DELETE FROM {$wpdb->prefix}woocommerce_shipping_zones WHERE zone_id IN ($placeholders)";

				$wpdb->query( $wpdb->prepare( $sql, ...$seller_zone_ids ) );

				$this->wkmp_delete_seller_shipping_meta_data( $seller_id );
			}
		}

		/**
		 * Delete seller shipping meta data.
		 *
		 * @param int $seller_id seller id.
		 *
		 * @hooked 'deleted_user' action hook.
		 */
		public function wkmp_delete_seller_shipping_meta_data( $seller_id ) {
			global $wpdb;
			$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}mpseller_meta WHERE seller_id = %d", $seller_id ) );
		}

		/**
		 * Delete seller shipping meta data.
		 *
		 * @param int $seller_id seller id.
		 *
		 * @hooked 'delete_user' action hook.
		 */
		public function wkmp_delete_seller_shipping_classes( $seller_id ) {
			$user_shipping_classes = get_user_meta( $seller_id, 'shipping-classes', true );
			$u_shipping_classes    = ! empty( $user_shipping_classes ) ? maybe_unserialize( $user_shipping_classes ) : array();

			if ( ! empty( $u_shipping_classes ) ) {
				foreach ( $u_shipping_classes as $shipping_class_id ) {
					wp_delete_term( $shipping_class_id, 'product_shipping_class' );
				}
			}
		}
	}
}
