<?php
/**
 * Front template Functions.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Templates\Front;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Templates\Front\Customer;
use WkMarketplacePro\Helper\Common;
use WkMarketplace\Helper\Front;
use WkMarketplacePro\Helper;

if ( ! class_exists( 'WKMP_Front_Template_Functions_Pro' ) ) {
	/**
	 * Front template functions class.
	 *
	 * Class WKMP_Front_Template_Functions
	 *
	 * @package WkMarketplace\Templates\Front
	 */
	class WKMP_Front_Template_Functions_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * WKMP_Front_Template_Functions constructor.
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
		 * Callback method for Set endpoint title
		 *
		 * @param string $title Title.
		 *
		 * @hooked 'the_title' Filter hook.
		 *
		 * @return string $title Endpoint title.
		 */
		public function wkmp_pro_endpoint_title( $title ) {
			global $wp_query, $wkmarketplace;

			$customer_id = get_current_user_id();

			// Seller endpoints title.
			if ( in_the_loop() && $wkmarketplace->wkmp_user_is_seller( $customer_id ) && ! is_admin() && is_main_query() && is_account_page() ) {
				$seller_endpoint = get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' );

				if ( isset( $wp_query->query_vars[ $seller_endpoint ] ) ) {
					$title = get_option( '_wkmp_shipping_endpoint_name', esc_html__( 'Shippings', 'wk-marketplace' ) );
					remove_filter( 'the_title', array( $this, 'wkmp_pro_endpoint_title' ) );

					return $title;
				}

				$admin_news = get_option( '_wkmp_admin_news_endpoint', 'admin-news' );

				if ( isset( $wp_query->query_vars[ $admin_news ] ) ) {
					$title = get_option( '_wkmp_admin_news_endpoint_name', esc_html__( 'Admin News', 'wk-marketplace' ) );
					remove_filter( 'the_title', array( $this, 'wkmp_pro_endpoint_title' ) );

					return $title;
				}
			}

			return $title;
		}

		/**
		 * Show Become a seller button on seller page for customer.
		 *
		 * @param int $customer_id Customer id.
		 */
		public function wkmp_pro_show_become_seller_button( $customer_id ) {
			global $wkmarketplace;
			if ( $wkmarketplace->wkmp_user_is_customer( $customer_id ) ) {
				$become_title = get_option( '_wkmp_become_seller_endpoint_name', esc_html__( 'Become a Vendor', 'wk-marketplace' ) );
				?>
				<a href="<?php echo esc_url( get_permalink( get_option( 'wkmp_seller_central_page_id' ) ) ); ?>" title="<?php echo esc_attr( $become_title ); ?>" class="wkmp-become-seller button"><?php echo esc_html( $become_title ); ?></a>
				<?php
			}
		}

		/**
		 * Adding become a seller link on my-account page.
		 *
		 * @hooked 'woocommerce_account_dashboard' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_show_become_seller_link_on_my_account() {
			global $wkmarketplace;
			$customer_id = get_current_user_id();
			if ( $wkmarketplace->wkmp_user_is_customer( $customer_id ) ) {
				$become_title = get_option( '_wkmp_become_seller_endpoint_name', esc_html__( 'Become a Vendor', 'wk-marketplace' ) );
				?>
			<div class="wkmp-pro-become-seller-wrap">
				<div class="wkmp-pro-become-seller-left">
					<h3 class="wkmp-pro-become-seller-head"><?php echo esc_html( $become_title ); ?></h3>
					<p class="description"><?php esc_html_e( 'Submit the request form in the next step and get approval to list and sell your products.', 'wk-marketplace' ); ?></p>
				</div>
				<div class="wkmp-pro-become-seller-right">
					<a class="button" href="<?php echo esc_url( get_permalink( get_option( 'wkmp_seller_central_page_id' ) ) ); ?>"><?php echo esc_html( $become_title ); ?></a>
				</div>
			</div>
				<?php
			}
		}

		/**
		 * Add options for selecting existing product attributes.
		 *
		 * @param int   $seller_id Seller id.
		 * @param array $product_attributes Product attributes.
		 *
		 * @return void
		 */
		public function wkmp_pro_add_existing_attribute_options( $seller_id, $product_attributes ) {
			$wc_attributes = wc_get_attribute_taxonomies();
			$wc_attributes = apply_filters( 'wkmp_wpml_translated_attributes', $wc_attributes );
			?>
			<div class="wkmp-attribute-add-select">
				<select class="wkmp-attribute-add-existing" id="wkmp_add_attribute_existing">
					<?php
					foreach ( $wc_attributes as $wc_attribute ) {
						?>
						<option data-wc-global=1 <?php echo ( array_key_exists( 'pa_' . $wc_attribute->attribute_name, $product_attributes ) ) ? 'disabled' : ''; ?>  value="<?php echo esc_attr( $wc_attribute->attribute_name ); ?>"><?php echo esc_html( $wc_attribute->attribute_label ); ?></option>
						<?php
					}
					?>
				</select>
				<span class="spinner wkmp-pro-ajax-loader"></span>
			</div>
			<?php
		}

		/**
		 * Creating product attribute select2 html for global attributes.
		 *
		 * @param array $attribute Attribute data.
		 * @param int   $count Position count for attribute.
		 * @param int   $product_id Product id.
		 *
		 * @hooked 'wkmp_create_product_attribute_terms_select' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_create_select_attribute_terms( $attribute, $count, $product_id ) {
			$attr_name  = empty( $attribute['name'] ) ? '' : $attribute['name'];
			$attr_label = empty( $attribute['label'] ) ? '' : $attribute['label'];
			$attr_label = empty( $attr_label ) ? $attr_name : $attr_label;

			$existing_terms = array();
			$product_terms  = array();
			$is_wc_global   = empty( $attribute['is_wc_global'] ) ? 0 : 1;

			if ( wc_string_to_bool( $is_wc_global ) ) {
				$product_taxonomy = wc_sanitize_taxonomy_name( $attr_name );

				if ( taxonomy_exists( $product_taxonomy ) ) {
					$product_terms = wp_get_post_terms( $product_id, $product_taxonomy );
					if ( ! is_wp_error( $product_terms ) && ! empty( $product_terms ) ) {
						foreach ( $product_terms as $wc_term ) {
							$product_terms[ $wc_term->slug ] = $wc_term->name;
						}
					}

					$tax_terms = get_terms(
						array(
							'taxonomy'   => $attr_name,
							'hide_empty' => false,
						)
					);

					$tax_terms = apply_filters( 'wkmp_wpml_validate_product_terms', $tax_terms );

					if ( ! is_wp_error( $product_terms ) && ! empty( $product_terms ) ) {
						foreach ( $tax_terms as $tax_term ) {
							$existing_terms[ $tax_term->term_id ] = $tax_term->name;
						}
					}
				}
			} else {
				$product_terms = empty( $attribute['value'] ) ? array() : explode( '|', $attribute['value'] );
				$product_terms = array_map( 'trim', $product_terms );
			}
			?>
			<div class="wkmp-attr-name-label">
				<label><?php esc_html_e( 'Name: ', 'wk-marketplace' ); ?></label>
				<strong><?php echo esc_html( $attr_label ); ?></strong>
				<input type="hidden" name="pro_att[<?php echo esc_html( $count ); ?>][name]" value="<?php echo esc_attr( $attr_name ); ?>"/>
				<input type="hidden" name="pro_att[<?php echo esc_html( $count ); ?>][is_wc_global]" value="<?php echo esc_attr( $is_wc_global ); ?>"/>
			</div>
			<select multiple=true class="wkmp_product_attribute_term_values" id="wkmp_product_attribute_<?php echo esc_attr( wc_strtolower( str_replace( '-', '_', $attr_name ) ) ); ?>" name="pro_att[<?php echo esc_html( $count ); ?>][value][]">
				<?php
				foreach ( $existing_terms as $term_name_id => $term_label ) {
					?>
					<option value="<?php echo esc_attr( $term_name_id ); ?>" <?php echo in_array( $term_label, $product_terms, true ) ? 'selected' : ''; ?>><?php echo esc_html( $term_label ); ?></option>
					<?php
				}
				?>
			</select>
			<?php
		}

		/**
		 * Adding seller product filters.
		 *
		 * @param int    $seller_id Seller id.
		 * @param string $selected_filter Filter name.
		 *
		 * @return void
		 */
		public function wkmp_pro_create_seller_product_filters( $seller_id, $selected_filter ) {
			$db_product_obj = Front\WKMP_Product_Queries::get_instance();
			$search         = '';
			$nonce          = \WKPU_Updates::wkwc_get_request_data( 'wkmp_product_search_nonce' );

			// Filter product.
			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp_product_search_nonce_action' ) ) {
				$search = \WKPU_Updates::wkwc_get_request_data( 'wkmp_search' );
			}

			$filter_data = array(
				'search'    => $search,
				'get_count' => true,
			);

			$seller_id = get_current_user_id();

			$cards = array(
				'publish'    => array( 'label' => __( 'Published', 'wk-marketplace' ) ),
				'low_stock'  => array( 'label' => __( 'Low Stock', 'wk-marketplace' ) ),
				'outofstock' => array( 'label' => __( 'Out of Stock', 'wk-marketplace' ) ),
				'draft'      => array( 'label' => __( 'Draft', 'wk-marketplace' ) ),
				'onsale'     => array( 'label' => __( 'On Sale', 'wk-marketplace' ) ),
			);

			foreach ( $cards as $filter_type => $card ) {
				$filter_data['filter']          = $filter_type;
				$cards[ $filter_type ]['value'] = $db_product_obj->wkmp_get_seller_products( $seller_id, $filter_data );
			}

			$filter = $selected_filter;

			require_once __DIR__ . '/seller/product/wkmp-seller-product-filters.php';
		}

		/**
		 * Templates to use in js.
		 *
		 * @hooked 'wp_footer' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_front_footer_templates() {
			?>
			<script id="tmpl-wkmp_field_empty" type="text/html">
				<div class="wkmp-error">
					<p><?php esc_html_e( 'This is required data.', 'wk-marketplace' ); ?></p>
				</div>
			</script>
			<?php
		}

		/**
		 * Add seller product fulfillment settings.
		 *
		 * @param WC_Product $product Product object.
		 * @param array      $meta_arr Meta array.
		 *
		 * @hooked 'wkmp_after_product_status_settings' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_add_product_fulfillment_settings( $product, $meta_arr ) {
			$fulfillment_status = empty( $meta_arr['wkmp_fulfillment_status'] ) ? false : $meta_arr['wkmp_fulfillment_status'];
			$fulfillment_label  = get_option( '_wkmp_pro_product_fulfillment_label', false );
			?>
			<div class="wkmp-pro-fulfillment-status">
				<div class="wkmp-field">
					<input <?php checked( 1, $fulfillment_status, true ); ?> class="wkmp-elements" type="checkbox" name="wkmp_fulfillment_status" value="1">
					<label class="wkmp-label"><?php echo wp_sprintf( /* translators: %s: Product fulfillment label. */ esc_html__( 'Product Fulfilled By ( %s )', 'wk-marketplace' ), esc_html( wp_strip_all_tags( $fulfillment_label ) ) ); ?></label>
				</div>
			</div>
			<?php
		}

		/**
		 * Add fulfillment image under image tab in profile update section.
		 *
		 * @param array $seller_info Seller information.
		 * @param array $errors Seller profile errors.
		 *
		 * @hooked 'wkmp_after_seller_shop_logo_image' action hook.
		 */
		public function wkmp_pro_seller_show_fulfillment_image( $seller_info, $errors ) {
			$fulfillment_enabled = get_option( '_wkmp_enable_fulfillment', false );
			if ( empty( $fulfillment_enabled ) ) {
				return false;
			}
			?>
			<div class="wkmp_profile_product_fulfillment wkmp-seller-profile-image-grids">
				<div class="wkmp-text-danger"><?php echo isset( $errors['_wkmp_pro_seller_fulfillment_image'] ) ? esc_html( $errors['_wkmp_pro_seller_fulfillment_image'] ) : ''; ?></div>
				<label for="_wkmp_pro_seller_fulfillment_image"><?php esc_html_e( 'Fulfillment Image', 'wk-marketplace' ); ?></label>

				<div class="wkmp-img-thumbnail wkmp-display-table">
					<img class="wkmp-img-thumbnail" src="<?php echo esc_url( $seller_info['_wkmp_pro_seller_fulfillment_image'] ); ?>" data-placeholder-url="<?php echo esc_url( $seller_info['_wkmp_pro_seller_fulfillment_image'] ); ?>"/>
					<input type="hidden" name="_wkmp_pro_seller_fulfillment_id" value="<?php echo esc_attr( $seller_info['_wkmp_pro_seller_fulfillment_id'] ); ?>"/>
					<input type="file" name="_wkmp_pro_seller_fulfillment_image" class="wkmp_hide" />
				</div>

				<div class="wkmp-button wkmp-button-wrap">
					<button type="button" class="button wkmp-upload-button"><?php esc_html_e( 'Upload', 'wk-marketplace' ); ?></button>
					<button type="button" class="button wkmp-remove-button"> <?php esc_html_e( 'Remove', 'wk-marketplace' ); ?></button>
				</div>
			</div>
			<?php
		}

		/**
		 * Add product fulfillment label.
		 *
		 * @param int $product_author Product author.
		 */
		public function wkmp_pro_add_fulfillment_label_report_product( $product_author ) {
			global $wkmarketplace;

			$fulfillment_enabled = get_option( '_wkmp_enable_fulfillment', false );
			$product_id          = get_the_ID();

			if ( $fulfillment_enabled ) {
				if ( $wkmarketplace->wkmp_user_is_seller( $product_author ) ) {
					$enabled           = get_user_meta( $product_author, '_wkmp_pro_seller_fulfillment_enabled', true );
					$fulfillment_by_mp = get_post_meta( $product_id, 'wkmp_fulfillment_status', true );

					if ( $enabled ) {
						$fulfillment_id   = empty( $fulfillment_by_mp ) ? get_user_meta( $product_author, '_wkmp_pro_seller_fulfillment_id', true ) : get_option( '_wkmp_pro_product_fulfillment_image', false );
						$fulfillment_text = empty( $fulfillment_by_mp ) ? get_the_author_meta( '_wkmp_pro_seller_fulfillment_text', $product_author ) : get_option( '_wkmp_pro_product_fulfillment_text', false );
					}
				} else {
					$fulfillment_id   = get_option( '_wkmp_pro_product_fulfillment_image', false );
					$fulfillment_text = get_option( '_wkmp_pro_product_fulfillment_text', false );
				}

				if ( ! empty( $fulfillment_text ) || ! empty( $fulfillment_id ) ) {
					$fulfillment_img     = empty( $fulfillment_id ) ? '' : wp_get_attachment_image_src( $fulfillment_id );
					$fulfillment_img_src = empty( $fulfillment_img ) ? '' : $fulfillment_img[0] ?? '';

					echo '<div class="wkmp-product-fulfillment-label">';
					echo empty( $fulfillment_img_src ) ? '' : '<p class="wkmp-product-fulfillment-image"><img src="' . esc_url( $fulfillment_img_src ) . '"></p>';
					echo empty( $fulfillment_text ) ? '' : '<p class="wkmp-product-fulfillment-text">' . esc_html( $fulfillment_text ) . '</p>';
					echo '</div>';
				}
			}

			// Adding report product flag link.
			if ( $wkmarketplace->wkmp_user_is_seller( $product_author ) ) {
				$flag_settings = get_option( 'wkmp_pro_product_flag_settings', array() );
				$enabled       = $flag_settings['enabled'] ?? false;

				if ( $enabled ) {
					$user_id   = get_current_user_id();
					$guest_can = $flag_settings['guestCanFlag'] ?? false;

					if ( ( $guest_can || is_user_logged_in() ) && $user_id !== $product_author ) {
						$reason_required = $flag_settings['reasonRequired'] ?? false;
						$flag_reasons    = array();
						$accept_other    = false;

						if ( $reason_required ) {
							$flag_helper  = Common\WKMP_Pro_Helper_Seller_Flags::get_instance();
							$flag_reasons = $flag_helper->wkmp_get_flag_reasons(
								array(
									'flag_type' => 'product',
									'fields'    => 'id, reason',
									'status'    => 1,
								)
							);

							$accept_other = $flag_settings['acceptOtherReason'] ?? false;

							if ( $accept_other ) {
								$other_placeholder = $flag_settings['otherFieldPlaceHolder'] ?? '';

								$flag_reasons[] = array(
									'id'     => '0',
									'reason' => empty( $other_placeholder ) ? esc_html__( 'Other', 'wk-marketplace' ) : $other_placeholder,
								);
							}
						}
						echo '<a id="wkmp_pro_report_product" href="javascript:void(0);" class="button-secondary wkmp-report-product-button"><span class="dashicons dashicons-flag"></span>' . esc_html__( 'Report Product', 'wk-marketplace' ) . '</a>';
						?>
					<div id="wkmp_pro_report_product_model" class="wkmp-pro-report-product wkmp-popup-modal wkmp_hide">
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title"><?php esc_html_e( 'Report Product', 'wk-marketplace' ); ?></h4>
								<span id="wkmp_close_modal" class="wkmp-close-popup close-modal">X</span>
							</div>
							<div class="modal-body wkmp-form-wrap">
								<form action="" method="post" enctype="multipart/form-data" id="wkmp_pro_product_report_form">
									<input type="hidden" name="_wkmp_pro_product_reporter_id" value="<?php echo esc_attr( $user_id ); ?>" >
									<input type="hidden" name="_wkmp_pro_product_id" value="<?php echo esc_attr( $product_id ); ?>" >
									<input type="hidden" name="_wkmp_pro_seller" value="<?php echo esc_attr( $product_author ); ?>" >
								<?php
								if ( empty( $user_id ) ) {
									?>
									<div class="form-group wkmp-popup-model">
										<div class="wkmp-width-25">
											<label for="wkmp-message"><b><?php esc_html_e( 'Your Name', 'wk-marketplace' ); ?></b><span class="required">*</span></label>&nbsp;
										</div>
										<div class="wkmp-width-65">
											<input placeholder="<?php esc_attr_e( 'Enter Your Name', 'wk-marketplace' ); ?>" type="text" name="_wkmp_pro_product_reporter_name" >
										</div>
									</div>
									<div id="wkmp-name-error" class="wkmp-text-danger"></div>

									<div class="form-group wkmp-popup-model">
										<div class="wkmp-width-25">
											<label for="wkmp-message"><b><?php esc_html_e( 'Your Email', 'wk-marketplace' ); ?></b><span class="required">*</span></label>&nbsp;
										</div>
										<div class="wkmp-width-65">
											<input placeholder="<?php esc_attr_e( 'Enter Your Email', 'wk-marketplace' ); ?>" type="email" name="_wkmp_pro_product_reporter_email">
										</div>

									</div>
									<div id="wkmp-email-error" class="wkmp-text-danger"></div>
									<?php
								}

								if ( ! empty( $flag_reasons ) ) {
									?>
									<div class="form-group">
										<div class="wkmp-choose-reason-label">
											<label for="wkmp-message"><b><?php esc_html_e( 'Choose an appropriate reason to flag: ', 'wk-marketplace' ); ?></b><span class="required">*</span></label>&nbsp;
										</div>
										<div class="wkmp-reasons-radios">
											<?php
											foreach ( $flag_reasons as $reason ) {
												?>
												<div class="wkmp-report-radio-wrap">
													<input type="radio" name="wkmp_pro_flag_reasons" value="<?php echo esc_attr( $reason['id'] ?? 0 ); ?>">
													<label for="<?php echo esc_attr( $reason['reason'] ?? '' ); ?>"><?php echo esc_html( $reason['reason'] ?? '' ); ?></label><br>
												</div>
												<?php
											}
											?>
										</div>
									</div>
									<div id="wkmp-reason-error" class="wkmp-text-danger"></div>
									<?php
									if ( $accept_other ) {
										?>
										<div class="form-group wkmp_pro_flag_other_reason wkmp_hide">
											<textarea name="wkmp_pro_flag_other_reason" placeholder="<?php esc_attr_e( 'Write a reason to flag this product.', 'wk-marketplace' ); ?>"></textarea>
										</div>
										<?php
									}
								}
								?>
								</form>
							</div>
							<div class="modal-footer">
								<button id="wkmp-submit-report-product" type="submit" form="wkmp-pro-product-report-form" class="button"><?php esc_html_e( 'Report', 'wk-marketplace' ); ?></button>
								<span class="spinner wkmp-pro-ajax-loader"></span>
								<span class="wkmp-pro-report-result"></span>
							</div>
						</div>
					</div>
						<?php
					}
				}
			}
		}

		/**
		 * Show discount deduct from in order details.
		 *
		 * @param string $discount_html Discount HTML.
		 * @param array  $mp_order_data Order data.
		 *
		 * @return string
		 */
		public function wkmp_pro_show_discount_deduct_from( $discount_html, $mp_order_data ) {
			$seller_id = empty( $mp_order_data['seller_id'] ) ? 0 : $mp_order_data['seller_id'];
			$order_id  = empty( $mp_order_data['order_id'] ) ? 0 : $mp_order_data['order_id'];

			if ( ! empty( $seller_id ) && ! empty( $order_id ) ) {
				$general_query     = Helper\WKMP_General_Queries_Pro::get_instance();
				$discount_deducted = $general_query->wkmp_get_deduct_discount_from( $seller_id, $order_id );
				$title_tip         = ( 'both' === $discount_deducted ) ? esc_html__( 'Deducted from both seller amount and Admin commission.', 'wk-marketplace' ) : esc_html__( 'Deducted from the seller amount.', 'wk-marketplace' );
				$title_tip         = ( 'admin' === $discount_deducted ) ? esc_html__( 'Deducted from the Admin commission.', 'wk-marketplace' ) : $title_tip;
				$discount_html    .= '<span class="dashicons dashicons-editor-help" title="' . esc_attr( $title_tip ) . '"></span>';
			}

			return $discount_html;
		}

		/**
		 * Add seller order filters.
		 *
		 * @param int    $seller_id Seller ID.
		 * @param string $selected_filter Oder filter.
		 */
		public function wkmp_pro_add_seller_order_filters( $seller_id, $selected_filter ) {
			global $wkmarketplace;

			$search_order_id = '';
			$nonce           = \WKPU_Updates::wkwc_get_request_data( 'wkmp_order_search_nonce', array( 'method' => 'post' ) );

			// Filter Orders.
			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp_order_search_nonce_action' ) ) {
				$search_order_id = empty( $_POST['wkmp_search'] ) ? $search_order_id : intval( wp_unslash( $_POST['wkmp_search'] ) );
			}

			$filter_data = array(
				'user_id' => $seller_id,
				'search'  => $search_order_id,
			);

			$final_data = $wkmarketplace->wkmp_get_seller_order_table_data( $filter_data );
			$all_orders = empty( $final_data['data'] ) ? array() : $final_data['data'];

			$cards = array(
				'processing' => array( 'label' => __( 'Processing', 'wk-marketplace' ) ),
				'completed'  => array( 'label' => __( 'Completed', 'wk-marketplace' ) ),
				'pending'    => array( 'label' => __( 'Pending', 'wk-marketplace' ) ),
				'cancelled'  => array( 'label' => __( 'Cancelled', 'wk-marketplace' ) ),
				'refunded'   => array( 'label' => __( 'Refunded', 'wk-marketplace' ) ),
			);

			foreach ( $cards as $filter_type => $card ) {
				$cards[ $filter_type ]['value'] = count( wp_list_filter( $all_orders, array( 'wc_order_status' => 'wc-' . $filter_type ) ) );
			}

			$filter = $selected_filter;

			require_once __DIR__ . '/seller/order/wkmp-seller-order-filters.php';
		}

		/**
		 * Add default variation selection.
		 *
		 * @param int $wk_pro_id Product ID.
		 */
		public function wkmp_pro_add_default_variation_selection( $wk_pro_id ) {
			$product_attributes = get_post_meta( $wk_pro_id, '_product_attributes', true );
			$default_attributes = wc_get_product( $wk_pro_id )->get_default_attributes();
			?>
			<div class="wkmp_toolbar wkmp_toolbar-variations-defaults">
				<div class="wkmp_variations-defaults">
					<strong><?php esc_html_e( 'Default Form Values: ', 'wk-marketplace' ); ?><span class="woocommerce-help-tip" tabindex="0" aria-label="Choose a default form value if you want a certain variation already selected when a user visits the product page."></span></strong>
				<?php
				foreach ( is_iterable( $product_attributes ) ? $product_attributes : array() as $attr_name => $attribute ) {
					if ( 1 === $attribute['is_variation'] ) {
						$attr_name  = empty( $attribute['name'] ) ? '' : sanitize_title( $attribute['name'] );
						$attr_label = empty( $attr_name ) ? $attr_name : ucwords( str_replace( 'pa_', '', $attr_name ) );
						$att_values = explode( '|', $attribute['value'] );

						$att_values = array_combine(
							array_map(
								function ( $attr_key ) {
									return sanitize_title( $attr_key );
								},
								$att_values
							),
							$att_values
						);

						$mp_taxonomy = wc_sanitize_taxonomy_name( $attr_name );

						if ( taxonomy_exists( $mp_taxonomy ) ) {
							$taxonomy_obj = get_taxonomy( $mp_taxonomy );

							if ( $taxonomy_obj instanceof \WP_Taxonomy ) {
								$wc_terms = wp_get_post_terms( $wk_pro_id, $mp_taxonomy );
								$wc_terms = apply_filters( 'wkmp_wpml_validate_product_terms', $wc_terms );

								if ( ! empty( $wc_terms ) ) {
									$att_values = array();
									foreach ( $wc_terms as $wc_term ) {
										$att_values[ $wc_term->slug ] = $wc_term->name;
									}
								}
							}
						}
						?>
						<select name="wkmp_default_attributes_[<?php echo esc_attr( $attr_name ); ?>]" data-current="<?php echo esc_attr( $default_attributes[ $attr_name ] ?? '' ); ?>">
							<option value=""><?php echo wp_sprintf( /* translators: %s: Attribute Name. */ esc_html__( 'No default %s ...', 'wk-marketplace' ), esc_html( $attr_label ) ); ?></option>
							<?php
							foreach ( $att_values as $attr_slug => $value ) {
								?>
								<option value="<?php echo esc_attr( $attr_slug ); ?>" <?php echo ( isset( $default_attributes[ $attr_name ] ) && trim( $attr_slug ) === trim( $default_attributes[ $attr_name ] ) ) ? 'selected' : ''; ?>><?php echo esc_html( $value ); ?></option>
								<?php
							}
							?>
						</select>
						<?php
					}
				}
				?>
				</div>
				<div class="clear"></div>
			</div>
			<?php
		}

		/**
		 * Show terms and conditions checkbox on seller sign up and become a seller form.
		 */
		public function wkmp_pro_maybe_show_signup_term_checkbox() {
			$seller_term_page_id = get_option( 'wkmp_seller_terms_page_id', 0 );

			if ( ! empty( $seller_term_page_id ) && is_page( get_option( 'woocommerce_myaccount_page_id' ) ) ) {
				$text      = apply_filters( 'wkmp_seller_signup_checkbox_text', esc_html__( 'I have read and agree to the seller signup', 'wk-marketplace' ), $seller_term_page_id );
				$link_text = apply_filters( 'wkmp_seller_signup_checkbox_link_text', esc_html__( 'terms and conditions', 'wk-marketplace' ), $seller_term_page_id );
				?>
				<p class="form-row validate-required">
					<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
					<input value="yes" type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="wkmp_seller_signup_term_accept" id="wkmp_seller_signup_term_accept">
						<span class="wkmp-seller-signup-terms"><?php echo esc_html( $text ); ?> <a href="<?php echo esc_url( get_permalink( $seller_term_page_id ) ); ?>" class="woocommerce-terms-and-conditions-link" target="_blank"><?php echo esc_html( $link_text ); ?></a></span>&nbsp;<abbr class="required" title="required">*</abbr>
					</label>
				</p>
				<?php
			}
		}
	}
}
