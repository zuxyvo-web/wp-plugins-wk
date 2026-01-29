<?php
/**
 * Front functions template
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Front;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Includes\Common;
use WkMarketplacePro\Helper\Common as HelperCommon;
use WkMarketplacePro\Templates\Front\Seller\News;
use WkMarketplace\Helper\Front;
use WkMarketplace\Helper\Common as CoreCommon;
use WkMarketplace\Includes\Shipping;

if ( ! class_exists( 'WKMP_Front_Functions_Pro' ) ) {
	/**
	 * Front functions class
	 */
	class WKMP_Front_Functions_Pro {
		/**
		 * Constructor of the class.
		 *
		 * WKMP_Front_Functions constructor.
		 */
		public function __construct() {
		}

		/**
		 * Front Scripts Enqueue
		 *
		 * @hooked 'wp_enqueue_scripts' Action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_front_scripts() {
			global $wkmarketplace, $wp;
			$query_vars = $wp->query_vars;

			if ( $wkmarketplace->wkmp_is_woocommerce_page() || $wkmarketplace->wkmp_is_seller_page( $query_vars ) ) {
				wp_enqueue_script( 'wkmp-pro-front-script', WKMP_PLUGIN_URL . 'build/assets/front.js', array(), WKMP_SCRIPT_VERSION, true );

				if ( $wkmarketplace->wkmp_is_woocommerce_page() ) {
					wp_enqueue_style( 'wkmp-pro-style-css', WKMP_PLUGIN_URL . 'build/assets/style.css', array(), WKMP_SCRIPT_VERSION );
				}

				$localized_data = array(
					'add_existing'   => esc_html__( 'Add Existing', 'wk-marketplace' ),
					'select_values'  => esc_html__( 'Select values', 'wk-marketplace' ),
					'enter_new_term' => esc_html__( 'Enter a name for the new attribute term:', 'wk-marketplace' ),
					'enter_attr'     => esc_html__( 'Please enter Attribute name', 'wk-marketplace' ),
					'update_btn_txt' => esc_html__( 'Update', 'wk-marketplace' ),
					'add_new'        => esc_html__( 'Add new', 'wk-marketplace' ),
					'attributes'     => esc_html__( 'Attributes', 'wk-marketplace' ),
					'name'           => esc_html__( 'Name', 'wk-marketplace' ),
					'global'         => esc_html__( 'Global', 'wk-marketplace' ),
					'noReason'       => esc_html__( 'Please select a reason to report flag.', 'wk-marketplace' ),
					'noName'         => esc_html__( 'Please enter your name to report flag.', 'wk-marketplace' ),
					'noEmail'        => esc_html__( 'Please enter your email to report flag.', 'wk-marketplace' ),
					'rest_url'       => esc_url_raw( rest_url() ),
					'nonce'          => wp_create_nonce( 'wp_rest' ),
				);

				// Adding block script for seller profile in frontend.
				$seller_id = 0;

				$end_point = get_option( '_wkmp_store_endpoint', 'vendor-store' );
				$main_page = apply_filters( 'wkmp_wcml_validate_main_page', get_query_var( 'main_page' ) );
				$page_name = apply_filters( 'wkmp_wcml_validate_seller_page', get_query_var( 'pagename' ) );

				if ( ! empty( $end_point ) && ! empty( $main_page ) && false !== strpos( $main_page, $end_point ) ) {
					$query_vars = explode( '/', $main_page );
					$seller_id  = ( is_array( $query_vars ) && count( $query_vars ) > 1 ) ? $query_vars[1] : 0;

					if ( ! is_numeric( $seller_id ) || ( is_numeric( $seller_id ) && empty( get_user_by( 'ID', $seller_id ) ) ) ) {
						$seller_id = $wkmarketplace->wkmp_get_seller_id_by_shop_address( $seller_id );
					}
				}

				$show_new_store = apply_filters( 'wkmp_show_new_seller_store_url', false, $seller_id );

				if ( $show_new_store && ! empty( $main_page ) && ! empty( $page_name ) && $page_name === $wkmarketplace->seller_page_slug ) {
					$seller_id = $wkmarketplace->wkmp_get_seller_id_by_shop_address( $main_page );
				}

				$seller_id   = empty( $seller_id ) ? get_current_user_id() : $seller_id;
				$show_legacy = apply_filters( 'wkmp_show_legacy_seller_profile_view', true );

				$localized_data['sellerID'] = $seller_id;

				// Enqueue block script for seller profile in frontend.
				if ( $seller_id > 0 && $wkmarketplace->wkmp_user_is_seller( $seller_id ) && ! $show_legacy && $page_name === $wkmarketplace->seller_page_slug ) {
					$deps       = array( 'react', 'react-dom', 'wp-api-fetch', 'wp-components', 'wp-data', 'wp-dom-ready', 'wp-element', 'wp-i18n', 'wp-notices' );
					$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/seller_profile.asset.php';

					if ( ! file_exists( $asset_file ) ) {
						return;
					}

					$asset = include $asset_file;

					wp_enqueue_script( 'wkmp-pro-sellers_profile-scripts', plugins_url( 'build/seller_profile.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

					wp_enqueue_style(
						'wkmp-pro-seller_profile-style',
						plugins_url( 'build/seller_profile.css', WKMP_FILE ),
						array_filter(
							$deps,
							function ( $style ) {
								return wp_style_is( $style, 'registered' );
							}
						),
						$asset['version']
					);

					$seller_info  = $wkmarketplace->wkmp_get_seller_info( $seller_id );
					$feedback_obj = CoreCommon\WKMP_Seller_Feedback::get_instance();

					$filter_data = array(
						'filter_seller_id' => $seller_id,
						'status'           => 1,
						'start'            => 0,
						'limit'            => $feedback_obj->wkmp_get_seller_total_feedbacks(
							array(
								'filter_seller_id' => $seller_id,
								'status'           => 1,
							)
						),
					);

					$user_id = get_current_user_id();

					$reviews           = $feedback_obj->wkmp_get_seller_feedbacks( $filter_data );
					$is_pending_review = false;

					if ( $user_id > 0 ) {
						$review_check = $feedback_obj->wkmp_get_seller_feedbacks(
							array(
								'filter_seller_id' => $seller_id,
								'filter_user_id'   => $user_id,
							)
						);

						foreach ( $review_check as $review_data ) {
							if ( 0 === intval( $review_data->status ) ) {
								$is_pending_review = true;
								break;
							}
						}
					}

					$profile_url    = home_url( $wp->request );
					$flag_settings  = get_option( 'wkmp_pro_seller_flag_settings', array() );
					$report_enabled = ( isset( $flag_settings['enabled'] ) && wc_string_to_bool( $flag_settings['enabled'] ) );

					$allow_review = ( $user_id < 1 ) || ( $user_id > 0 && intval( $seller_id ) !== $user_id && ! $is_pending_review );
					$allow_report = ( $report_enabled && ( ( $user_id < 1 ) || ( $user_id > 0 && intval( $seller_id ) !== $user_id ) ) );
					$review_link  = $user_id > 0 ? '' : get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . '?redirect_to=' . $profile_url;

					$flag_data = array();

					if ( $allow_report ) {
						$flag_data = array(
							'allowReport'    => $allow_report,
							'flagText'       => $flag_settings['flagText'] ?? esc_html__( 'Report Vendor', 'wk-marketplace' ),
							'guestCanFlag'   => $flag_settings['guestCanFlag'] ?? false,
							'reasonRequired' => $flag_settings['reasonRequired'] ?? false,
						);

						if ( $flag_settings['reasonRequired'] ) {
							$flag_helper  = HelperCommon\WKMP_Pro_Helper_Seller_Flags::get_instance();
							$flag_reasons = $flag_helper->wkmp_get_flag_reasons(
								array(
									'flag_type' => 'seller',
									'fields'    => 'id, reason',
									'status'    => 1,
								)
							);

							$flag_data['acceptOtherReason'] = $flag_settings['acceptOtherReason'] ?? false;
							$flag_data['reasons']           = $flag_reasons;

							if ( $flag_settings['acceptOtherReason'] ?? false ) {
								$flag_data['otherFieldPlaceHolder'] = empty( $flag_settings['otherFieldPlaceHolder'] ) ? esc_html__( 'Other reason for reporting this seller', 'wk-marketplace' ) : $flag_settings['otherFieldPlaceHolder'];

								$flag_data['reasons'][] = array(
									'id'     => '0',
									'reason' => empty( $flag_settings['otherFieldPlaceHolder'] ) ? esc_html__( 'Other reason for reporting this seller', 'wk-marketplace' ) : $flag_settings['otherFieldPlaceHolder'],
								);
							}
						}
					}

					$num_of_stars   = 0;
					$total_feedback = 0;
					$price_stars    = 0;
					$value_stars    = 0;
					$quality_stars  = 0;

					$review_data = array();

					if ( $reviews ) {
						foreach ( $reviews as $item ) {
							$review_data[] = array(
								'id'          => $item->ID,
								'title'       => $item->review_summary,
								'description' => $item->review_desc,
								'price'       => $item->price_r,
								'value'       => $item->value_r,
								'quality'     => $item->quality_r,
								'date'        => $item->review_time,
								'author'      => $item->nickname,
							);

							$num_of_stars  += $item->price_r;
							$price_stars   += $item->price_r;
							$num_of_stars  += $item->value_r;
							$value_stars   += $item->value_r;
							$num_of_stars  += $item->quality_r;
							$quality_stars += $item->quality_r;
							++$total_feedback;
						}
					}

					$avg_stars = 0;
					if ( $num_of_stars > 0 ) {
						$avg_stars = $num_of_stars / ( $total_feedback * 3 );

						$price_stars   /= $total_feedback;
						$value_stars   /= $total_feedback;
						$quality_stars /= $total_feedback;
					}

					if ( ! function_exists( 'wp_star_rating' ) ) {
						require_once ABSPATH . 'wp-admin/includes/template.php';
					}

					$show_address = 'yes' === get_option( '_wkmp_is_seller_address_visible', 'no' );
					$show_email   = 'yes' === get_option( '_wkmp_is_seller_email_visible', 'no' );
					$show_phone   = 'yes' === get_option( '_wkmp_is_seller_contact_visible', 'no' );
					$show_social  = 'yes' === get_option( '_wkmp_is_seller_social_links_visible', 'no' );
					$address      = '';

					if ( $show_address ) {
						$address .= $wkmarketplace->wkmp_get_seller_shop_full_address( $seller_id, $seller_info );
					}

					$shop_logo = $wkmarketplace->wkmp_get_seller_shop_image( $seller_id );

					$about_shop           = get_the_author_meta( 'about_shop', $seller_id );
					$wkmp_return_policy   = get_the_author_meta( 'wkmp_return_policy', $seller_id );
					$wkmp_shipping_policy = get_the_author_meta( 'wkmp_shipping_policy', $seller_id );
					$wkmp_privacy_policy  = get_the_author_meta( 'wkmp_privacy_policy', $seller_id );

					$wkmp_return_policy   = apply_filters( 'wkmp_validate_seller_author_meta', $wkmp_return_policy, 'wkmp_return_policy', $seller_id );
					$wkmp_shipping_policy = apply_filters( 'wkmp_validate_seller_author_meta', $wkmp_shipping_policy, 'wkmp_shipping_policy', $seller_id );
					$wkmp_privacy_policy  = apply_filters( 'wkmp_validate_seller_author_meta', $wkmp_privacy_policy, 'wkmp_privacy_policy', $seller_id );

					wp_localize_script(
						'wkmp-pro-sellers_profile-scripts',
						'wkmpSellerData',
						array(
							'sellerID'       => $seller_id,
							'userID'         => $user_id,
							'rest_url'       => esc_url_raw( rest_url() ),
							'nonce'          => wp_create_nonce( 'wp_rest' ),
							'featuredImg'    => $seller_info->shop_banner ?? '',
							'profileImg'     => $shop_logo,
							'storeName'      => get_the_author_meta( 'shop_name', $seller_id ),
							'aboutShop'      => empty( $about_shop ) ? esc_html__( 'No Information available as of right now.', 'wk-marketplace' ) : $about_shop,
							'returnPolicy'   => $wkmp_return_policy ?? esc_html__( 'NA', 'wk-marketplace' ),
							'shippingPolicy' => $wkmp_shipping_policy ?? esc_html__( 'NA', 'wk-marketplace' ),
							'privacyPolicy'  => $wkmp_privacy_policy ?? esc_html__( 'NA', 'wk-marketplace' ),
							'showAddress'    => $show_address,
							'showEmail'      => $show_email,
							'showPhone'      => $show_phone,
							'showSocial'     => $show_social,
							'socialFB'       => $show_social ? $seller_info->social_facebook : '',
							'socialIn'       => $show_social ? $seller_info->social_instagram : '',
							'socialX'        => $show_social ? $seller_info->social_twitter : '',
							'socialLi'       => $show_social ? $seller_info->social_linkedin : '',
							'socialYT'       => $show_social ? $seller_info->social_youtube : '',
							'storePhone'     => $show_phone ? $seller_info->billing_phone : '',
							'storeEmail'     => $show_email ? $seller_info->user_email : '',
							'storeAddress'   => $address,
							'pendingReview'  => $is_pending_review ? esc_html__( 'Your review is pending for approval.', 'wk-marketplace' ) : '',
							'firstReview'    => ( $allow_review && empty( $reviews ) ) ? esc_html__( 'Be the first one to review!.', 'wk-marketplace' ) : '',
							'flagData'       => $flag_data,
							'allowReview'    => $allow_review,
							'reviewLink'     => $review_link,
							'reviews'        => $review_data,
							'avg_stars'      => round( $avg_stars, 2 ),
							'rating_count'   => $total_feedback * 3,
							'avgStars'       => wp_star_rating(
								array(
									'rating' => $avg_stars,
									'number' => $total_feedback * 3,
									'echo'   => false,
								),
							),
						),
					);
					wp_set_script_translations( 'wkmp-pro-seller_profile-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
				}

				// Adding block scripts for seller withdrawal page in frontend.
				$withdrawal_end_point = get_option( '_wkmp_withdrawal_endpoint', 'vendor-withdrawal' );
				$cur_seller_id        = get_current_user_id();

				if ( $cur_seller_id > 0 && $wkmarketplace->wkmp_user_is_seller( $cur_seller_id ) && ! empty( $withdrawal_end_point ) && array_key_exists( $withdrawal_end_point, $query_vars ) ) {
					$deps       = array( 'react', 'react-dom', 'wp-api-fetch', 'wp-components', 'wp-data', 'wp-dom-ready', 'wp-element', 'wp-i18n', 'wp-notices' );
					$asset_file = plugin_dir_path( WKMP_FILE ) . 'build/seller_withdrawal.asset.php';

					if ( ! file_exists( $asset_file ) ) {
						return;
					}

					$asset = include $asset_file;

					wp_enqueue_script( 'wkmp-sellers_withdrawal-scripts', plugins_url( 'build/seller_withdrawal.js', WKMP_FILE ), $deps, $asset['version'], array( 'in_footer' => true ) );

					wp_enqueue_style(
						'wkmp-seller_withdrawal-style',
						plugins_url( 'build/seller_withdrawal.css', WKMP_FILE ),
						array_filter(
							$deps,
							function ( $style ) {
								return wp_style_is( $style, 'registered' );
							}
						),
						$asset['version']
					);

					$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
					$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;

					// All payment methods.
					$payment_methods = array(
						'bank'   => esc_html__( 'Bank Transfer', 'wk-marketplace' ),
						'paypal' => esc_html__( 'Paypal', 'wk-marketplace' ),
						'upi'    => esc_html__( 'UPI', 'wk-marketplace' ),
					);

					// Filter the array to include only target keys with value 1.
					$filtered = array_filter(
						$payment_methods,
						function ( $value, $key ) use ( $withdrawal_settings ) {
							return in_array( $key, array_keys( $withdrawal_settings ), true ) && 1 === intval( $withdrawal_settings[ $key ] );
						},
						ARRAY_FILTER_USE_BOTH
					);

					$charges = array_map(
						function ( $key ) use ( $withdrawal_settings ) {
							return array(
								$key => array(
									'Fix'     => $withdrawal_settings[ $key . 'Fix' ] ?? 0,
									'Percent' => $withdrawal_settings[ $key . 'Percent' ] ?? 0,
								),
							);
						},
						array_keys( $filtered )
					);

					$final_charges = array();

					foreach ( $charges as $value ) {
						$final_charges[ key( $value ) ] = array_values( $value )[0];
					}

					$localized_array = array(
						'sellerID'         => $cur_seller_id,
						'rest_url'         => esc_url_raw( rest_url() ),
						'nonce'            => wp_create_nonce( 'wp_rest' ),
						'availableMethods' => $filtered,
						'charges'          => $final_charges,
						'withdrawalType'   => $withdrawal_settings['withdrawalType'] ?? 'automatic',
						'withdrawalLimit'  => $withdrawal_settings['limit'] ?? 0,
						'default'          => get_user_meta( $cur_seller_id, 'wkmp_default_payment_method', true ),
						'currency'         => get_woocommerce_currency(),
					);

					if ( array_key_exists( 'paypal', $filtered ) ) {
						$localized_array['paypalLogo']   = WKMP_PLUGIN_URL . 'assets/images/paypal.webp';
						$localized_array['paypal_email'] = get_user_meta( $cur_seller_id, 'wkmp_payment_method_paypal', true );
					}

					if ( array_key_exists( 'upi', $filtered ) ) {
						$localized_array['upiLogo'] = WKMP_PLUGIN_URL . 'assets/images/upi.webp';
						$localized_array['upi_id']  = get_user_meta( $cur_seller_id, 'wkmp_payment_method_upi', true );
					}

					if ( array_key_exists( 'bank', $filtered ) ) {
						$localized_array['bankDetails'] = get_user_meta( $cur_seller_id, 'wkmp_payment_method_bank', true );
						$localized_array['bankLogo']    = WKMP_PLUGIN_URL . 'assets/images/bank.webp';
					}

					wp_localize_script(
						'wkmp-sellers_withdrawal-scripts',
						'wkmpSellerData',
						$localized_array
					);

					wp_set_script_translations( 'wkmp-sellers_withdrawal-scripts', 'wk-marketplace', WKMP_PLUGIN_FILE . 'languages' );
				}

				wp_localize_script(
					'wkmp-pro-front-script',
					'wkmpProObj',
					$localized_data
				);
			}
		}

		/**
		 * Add seller menu items in my account menu
		 *
		 * @param array $items items array.
		 *
		 * @hooked 'wkmp_pro_woocommerce_account_menu_options' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_my_account_menu_items( $items ) {
			global $wkmarketplace;
			$user_id = get_current_user_id();

			if ( $user_id > 0 && $wkmarketplace->wkmp_user_is_seller( $user_id ) ) {
				$check = get_option( 'wkmp_shipping_option', 'woocommerce' );

				if ( 'marketplace' === $check && 'disabled' !== get_option( 'woocommerce_ship_to_countries', false ) ) {
					$items[ get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ) ] = esc_html( get_option( '_wkmp_shipping_endpoint_name', esc_html__( 'Shippings', 'wk-marketplace' ) ) );
				}
				$hide_from_sellers = (array) get_option( '_wkmp_pro_hide_news_from_sellers', array() );

				if ( ! in_array( $user_id, array_map( 'intval', $hide_from_sellers ), true ) ) {
					$items[ get_option( '_wkmp_admin_news_endpoint', 'admin-news' ) ] = esc_html( get_option( '_wkmp_admin_news_endpoint_name', esc_html__( 'Admin News', 'wk-marketplace' ) ) );
				}
			}

			return $items;
		}

		/**
		 * Add 'Admin Dashboard' seller menu in my account menu
		 *
		 * @param array $items items array.
		 *
		 * @hooked 'wkmp_pro_wc_account_menu_items' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_add_admin_dashboard_menu( $items ) {
			global $wkmarketplace;
			$user_id = get_current_user_id();

			if ( empty( $this->wkmp_pro_get_lia_purcha() ) ) {
				return array();
			}

			if ( $user_id > 0 && $wkmarketplace->wkmp_user_is_seller( $user_id ) ) {
				if ( 1 === intval( get_option( '_wkmp_separate_seller_dashboard', false ) ) ) {
					$separate_dashboard = get_option( '_wkmp_admin_dashboard_endpoint', 'separate-dashboard' );

					$items[ '../' . $separate_dashboard ] = get_option( '_wkmp_admin_dashboard_endpoint_name', esc_html__( 'Admin Dashboard', 'wk-marketplace' ) );
				}
			}

			return $items;
		}

		/**
		 * Returning Google account number if it is enabled.
		 *
		 * @param int  $seller_id Seller id.
		 * @param bool $for_purchase For purchase event.
		 *
		 * @return false|mixed|void
		 */
		public function wkmp_pro_get_ga_number( $seller_id = 0, $for_purchase = false ) {
			$enabled   = get_option( '_wkmp_enable_google_analytics', false );
			$ga_number = false;

			if ( wc_string_to_bool( $enabled ) && empty( $seller_id ) ) {
				$view_item_enabled = get_option( '_wkmp_pro_enable_ga_event_view_item', false );
				$purchased_enabled = get_option( '_wkmp_pro_enable_ga_purchase_event', false );
				$ga_number         = ( ( $for_purchase && $purchased_enabled ) || ( ! $for_purchase && $view_item_enabled ) ) ? get_option( '_wkmp_google_account_number', false ) : $ga_number;
			} elseif ( ! empty( $seller_id ) ) {
				$view_item_enabled = get_user_meta( $seller_id, '_wkmp_seller_enabled_view_item', true );
				$purchased_enabled = get_user_meta( $seller_id, '_wkmp_seller_enabled_purchase_event', true );

				$ga_number = ( ( $for_purchase && $purchased_enabled ) || ( ! $for_purchase && $view_item_enabled ) ) ? get_user_meta( $seller_id, 'wkmp_analytics_id', true ) : $ga_number;
			}

			return empty( $ga_number ) ? false : $ga_number;
		}

		/**
		 * Storing data cookies for rendering on woocommerce thank you for block based checkout.
		 *
		 * @param object $order WC_Order object.
		 *
		 * @return void
		 */
		public function wkmp_pro_collect_store_api_order_data_for_ga( $order ) {
			if ( $order instanceof \WC_Order ) {
				$order_id = $order->get_id();
				$this->wkmp_pro_collect_order_data_for_ga( $order_id );
			}
		}

		/**
		 * Storing data cookies for rendering on woocommerce thank you.
		 *
		 * @hooked woocommerce_checkout_order_processed
		 *
		 * @param int       $order_id Order id.
		 * @param array     $posted_data Posted data.
		 * @param \WC_Order $order Order object.
		 */
		public function wkmp_pro_collect_order_data_for_ga( $order_id, $posted_data = array(), $order = '' ) {
			global $wkmarketplace;

			if ( ! empty( $order_id ) ) {
				$order              = ( $order instanceof \WC_Order ) ? $order : wc_get_order( $order_id );
				$order_id           = $order->get_id();
				$common_functions   = Common\WKMP_Common_Functions::get_instance();
				$items              = $order->get_items( 'line_item' );
				$ga_tracking_number = $this->wkmp_pro_get_ga_number( 0, true );

				$ga_data      = array();
				$admin_data   = array();
				$sellers_data = array();

				foreach ( $items as $item ) {
					$var_id  = $item->get_variation_id();
					$prod_id = $item->get_product_id();

					$post_author            = get_post_field( 'post_author', $prod_id );
					$seller_tracking_number = $wkmarketplace->wkmp_user_is_seller( $post_author ) ? $this->wkmp_pro_get_ga_number( $post_author, true ) : false;

					wkmp_wc_log( "Order id: $order_id, GA tracking number: $ga_tracking_number, Seller tracking number: $seller_tracking_number, Post author: $post_author, Prod id: $prod_id, Var id: $var_id" );

					if ( ! $ga_tracking_number && ! $seller_tracking_number ) {
						continue;
					}

					$product      = wc_get_product( $prod_id );
					$item_variant = 'simple';

					if ( ! empty( $var_id ) ) {
						$variation    = wc_get_product( $var_id );
						$attrs        = $variation->get_variation_attributes();
						$item_variant = empty( $attrs ) ? 'variant' : implode( ',', $attrs );
					}

					if ( $product instanceof \WC_Product ) {
						$category_ids   = $product->get_category_ids();
						$category_names = array();

						if ( is_array( $category_ids ) && count( $category_ids ) > 0 ) {
							foreach ( $category_ids as $category_id ) {
								if ( is_numeric( $category_id ) && $category_id > 0 ) {
									$cat_term = get_term_by( 'id', $category_id, 'product_cat' );
									if ( $cat_term ) {
										$category_names[] = $cat_term->name;
									}
								}
								if ( count( $category_names ) > 4 ) {
									break;
								}
							}
						}

						$shop_name = get_the_author_meta( 'shop_name', $post_author );
						$brand     = empty( $shop_name ) ? get_bloginfo( 'name' ) : $shop_name;
						$sku       = $common_functions->wkmp_get_sku( $product );
						$sku      .= ( $sku !== $prod_id ) ? '-' . $prod_id : ''; // Appending GA tracking sku with product id if it is not empty.

						$pro_data = array_map(
							'html_entity_decode',
							array(
								'id'           => $prod_id,
								'sku'          => $sku,
								'category'     => implode( ',', $category_names ),
								'name'         => $product->get_title(),
								'quantity'     => $item->get_quantity(),
								'price'        => $order->get_item_subtotal( $item ),
								'currency'     => $order->get_currency(),
								'brand'        => $brand,
								'index'        => $post_author,
								'item_variant' => $item_variant,
							)
						);

						if ( ! empty( $ga_tracking_number ) ) {
							$admin_data[ $prod_id ] = $pro_data;
						}

						if ( ! empty( $seller_tracking_number ) ) {
							if ( empty( $sellers_data[ $post_author ] ) ) {
								$sellers_data[ $post_author ] = array(
									'tracking_number' => $seller_tracking_number,
									'id'              => $order_id . '-' . $post_author,
									'currency'        => $order->get_currency(),
									'revenue'         => 0,
									'products'        => array(),
								);
							}
							$sellers_data[ $post_author ]['products'][ $prod_id ] = $pro_data;
							$sellers_data[ $post_author ]['revenue']             += ( $order->get_item_subtotal( $item ) * $item->get_quantity() );
						}
					}
				}

				if ( ! empty( $ga_tracking_number ) ) {
					$coupons      = $order->get_items( 'coupon' );
					$coupon_codes = array();

					foreach ( $coupons as $coupon ) {
						$coupon_codes[] = $coupon->get_code();
					}

					$ga_data = array(
						'tracking_number' => $ga_tracking_number,
						'transaction'     => array(
							'id'          => $order_id,
							'affiliation' => esc_attr( get_bloginfo( 'name' ) ),
							'revenue'     => $order->get_total(),
							'shipping'    => $order->get_shipping_total(),
							'tax'         => $order->get_total_tax(),
							'currency'    => $order->get_currency(),
							'coupons'     => implode( ',', $coupon_codes ),
						),
						'products'        => $admin_data,
					);
				}

				if ( ! empty( $sellers_data ) ) {
					$ga_data['seller_data'] = $sellers_data;
				}

				if ( ! empty( $ga_data ) ) {
					$cookie_key = '_wkmp_google_analytics_data';
					setcookie( $cookie_key, base64_encode( wp_json_encode( $ga_data ) ), time() + ( 30 * 24 * 3600 ), '/' ); //phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.cookies_setcookie
					$_COOKIE[ $cookie_key ] = $ga_data; //phpcs:ignore WordPressVIPMinimum.Variables.RestrictedVariables.cache_constraints___COOKIE
				}

				wkmp_wc_log( "Google analytics data collected for order id: $order_id, Total data count: " . count( $ga_data ) );
			}
		}

		/**
		 * Adding Google analytics scripts for tracking.
		 *
		 * @hooked 'wp_head' action hook.
		 */
		public function wkmp_pro_add_ga_script() {
			global $post, $wkmarketplace;

			$user_id = get_current_user_id();

			if ( is_product() || ( is_checkout() && ! empty( is_wc_endpoint_url( 'order-received' ) ) ) ) {
				$product_id    = isset( $post->ID ) ? $post->ID : 0;
				$product_title = '';
				$price         = '';
				$ga_data       = array();
				$currency      = get_woocommerce_currency();

				$category_names    = array();
				$wc_product        = empty( $product_id ) ? '' : wc_get_product( $product_id );
				$for_purchase      = ( is_checkout() && ! empty( is_wc_endpoint_url( 'order-received' ) ) );
				$ga_measurement_id = $this->wkmp_pro_get_ga_number( 0, $for_purchase );

				if ( $wc_product instanceof \WC_Product ) {
					$product_title = isset( $post->post_title ) ? $post->post_title : $product_title;
					$category_ids  = $wc_product->get_category_ids();
					$price         = $wc_product->get_price();
					$pro_seller_id = get_post_field( 'post_author', $product_id );
					wkmp_wc_log( "Product title:  $product_title, Pro seller id: $pro_seller_id, GA measurement id: $ga_measurement_id" );

					if ( $wkmarketplace->wkmp_user_is_seller( $pro_seller_id ) ) {
						$allowed           = get_option( '_wkmp_pro_seller_analytics_allowed', false );
						$ga_measurement_id = $allowed ? $this->wkmp_pro_get_ga_number( $pro_seller_id ) : $ga_measurement_id;
					}

					if ( is_array( $category_ids ) && count( $category_ids ) > 0 ) {
						foreach ( $category_ids as $category_id ) {
							if ( is_numeric( $category_id ) && $category_id > 0 ) {
								$cat_term = get_term_by( 'id', $category_id, 'product_cat' );
								if ( $cat_term ) {
									$category_names[] = $cat_term->name;
								}
							}
							if ( count( $category_names ) > 4 ) {
								break;
							}
						}
					}
				} elseif ( is_checkout() && ! empty( is_wc_endpoint_url( 'order-received' ) ) ) {
					$cookie_key = '_wkmp_google_analytics_data';
					$ga_data    = isset( $_COOKIE[ $cookie_key ] ) ? base64_decode( $_COOKIE[ $cookie_key ] ) : 0; //phpcs:ignore WordPressVIPMinimum.Variables.RestrictedVariables.cache_constraints___COOKIE
					$ga_data    = empty( $ga_data ) ? array() : json_decode( $ga_data, true );

					if ( empty( $ga_measurement_id ) && ! empty( $ga_data ) ) {
						$ga_measurement_id = empty( $ga_data['tracking_number'] ) ? $ga_measurement_id : $ga_data['tracking_number'];

						if ( empty( $ga_measurement_id ) && ! empty( $ga_data['seller_data'] ) ) {
							$first_seller_id   = count( array_keys( $ga_data['seller_data'] ) ) > 0 ? array_keys( $ga_data['seller_data'] )[0] : 0;
							$ga_measurement_id = ( ! empty( $first_seller_id ) && ! empty( $ga_data['seller_data'][ $first_seller_id ]['tracking_number'] ) ) ? $ga_data['seller_data'][ $first_seller_id ]['tracking_number'] : 0; // Default to first seller's measurement id.
						}
					}
				}

				wkmp_wc_log( "Google analytics data sending product view with ID: $product_id, Post title: $product_title, for measurement id: $ga_measurement_id, GA Data count: " . count( $ga_data ) );

				if ( ! empty( $ga_measurement_id ) && ( ! empty( $product_title ) || ! empty( $ga_data ) ) ) {
					$debug_enabled = get_option( '_wkmp_pro_analytics_debug', false );
					wkmp_wc_log( "Google analytics for product title: $product_title, Measurement ID: $ga_measurement_id, Debug: Enabled: $debug_enabled" );
					?>
					<!-- Google Analytics Script -->
					<!-- Google tag (gtag.js) -->
					<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_measurement_id ); ?>"></script>
					<script>
						window.dataLayer = window.dataLayer || [];
							function gtag(){dataLayer.push(arguments);}
							gtag('js', new Date());

							<?php
							if ( ! empty( $product_title ) ) {
								$first = '';
								?>
								gtag('config', '<?php echo esc_attr( $ga_measurement_id ); ?>' , {
								'page_title': '<?php echo esc_attr( $product_title ); ?>',
								<?php
								if ( $debug_enabled ) {
									?>
									'debug_mode': '<?php echo esc_attr( $debug_enabled ); ?>',
									<?php
								}
								?>
								});
								gtag('event', 'view_item', {
									'currency': '<?php echo esc_attr( $currency ); ?>',
									'value': '<?php echo esc_attr( $price ); ?>',
									'items': [
										{
										'item_id': <?php echo esc_attr( $product_id ); ?>,
										'item_name': '<?php echo esc_attr( $product_title ); ?>',
										'price': <?php echo esc_attr( $price ); ?>,
										'quantity': 1,
										<?php
										foreach ( $category_names as $index => $category_name ) {
											?>
										'item_category<?php echo ( $index > 0 ) ? esc_attr( $index + 1 ) : esc_attr( $first ); ?>':'<?php echo esc_attr( $category_name ); ?>',
											<?php
										}
										?>
										},
									]
								});
								<?php
							}

							if ( ! empty( $ga_data ) ) {
								esc_js( $this->print_ga_advanced_tracking_code( $ga_data, $debug_enabled ) );
							}
							?>
					</script>
					<?php
				}
			}

			?>
			<style>
				.spinner.wkmp-pro-ajax-loader{
					background-image: url(<?php echo esc_url( admin_url( 'images/spinner.gif' ) ); ?>);
				}
			</style>
			<?php
			if ( $wkmarketplace->wkmp_user_is_seller( $user_id ) ) {
				$primary_color = apply_filters( 'wkmp_active_color_code', '#96588a' );
				$news          = News\WKMP_Admin_News::get_instance();
				$total_count   = $news->wkmp_pro_get_unread_news_count( $user_id );
				?>
				<style>
					.wkmp-filter-product-container .card.wkmp-active-grid{
						color: <?php echo esc_attr( $primary_color ); ?>;
						border: 1px solid <?php echo esc_attr( $primary_color ); ?>;
					}

					/** Admin News */
					.woocommerce-account .woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--<?php echo esc_attr( get_option( '_wkmp_admin_news_endpoint', 'admin-news' ) ); ?> a:before {
						content: "\e936";
						font-family: 'Webkul Rango';
						font-size: 20px;
						font-weight: normal;
					}
					/** Admin News menu count */
					.woocommerce-account .woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--<?php echo esc_attr( get_option( '_wkmp_admin_news_endpoint', 'admin-news' ) ); ?> a:after {
						content: "(<?php echo esc_attr( $total_count ); ?>)";
						display: inline-block;
						margin-left: 5px;
						color: <?php echo esc_attr( $primary_color ); ?>;
						padding: 0 6px;
						border-radius: 3px;
						line-height: normal;
						vertical-align: middle;
					}
				</style>
				<?php
			}
		}

		/**
		 * Printing Google analytics code on thank you page.
		 *
		 * @param array $ga_data Google Analytics data.
		 * @param bool  $debug_enabled Google Analytics debug enabled.
		 */
		public function print_ga_advanced_tracking_code( $ga_data, $debug_enabled ) {
			wkmp_wc_log( "GA Debug enabled: $debug_enabled, Tracking data count: " . is_array( $ga_data ) ? count( $ga_data ) : 0 );

			require_once WKMP_PLUGIN_FILE . 'templates/front/tracking-blocks/wkmp-ga-codes.phtml'; //phpcs:ignore WordPressVIPMinimum.Files.IncludingNonPHPFile.IncludingNonPHPFile
			$ga_data    = array();
			$cookie_key = '_wkmp_google_analytics_data';
			setcookie( $cookie_key, base64_encode( wp_json_encode( $ga_data ) ), time() + ( 30 * 24 * 3600 ), '/' ); //phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.cookies_setcookie
			$_COOKIE[ $cookie_key ] = $ga_data;
		}

		/**
		 * Managing product attribute and terms for seller frontend.
		 *
		 * @param int   $seller_product_id Seller product id.
		 * @param array $product_attributes Product attributes.
		 * @param array $attribute_data Product attribute data.
		 *
		 * @hooked 'wkmp_after_seller_product_update' action hook.
		 *
		 * @return void
		 */
		public function wkmp_pro_update_product_meta( $seller_product_id, $product_attributes = array(), $attribute_data = array() ) {
			$seller_id     = get_current_user_id();
			$pro_seller_id = get_post_field( 'post_author', $seller_product_id );
			$pro_helper    = HelperCommon\WKMP_Seller_Product_Data_Pro::get_instance();
			$wc_product    = wc_get_product( $seller_product_id );

			delete_post_meta( $seller_product_id, '_product_attributes' );

			if ( intval( $pro_seller_id ) === $seller_id && ! empty( $product_attributes ) ) {
				if ( $wc_product instanceof \WC_Product ) {
					$attributes = array();

					foreach ( $product_attributes as $attribute ) {
						if ( wc_string_to_bool( $attribute['is_wc_global'] ?? '' ) ) {
							$attributes[] = $pro_helper->wkmp_insert_global_product_terms( $seller_product_id, $attribute, $wc_product );
						}
					}

					// Set attributes to product.
					if ( ! empty( $attributes ) ) {
						$wc_product->set_attributes( $attributes );
					}
				}
			}

			$default_attributes = \WKPU_Updates::wkwc_get_request_data(
				'wkmp_default_attributes_',
				array(
					'method' => 'post',
					'flag'   => 'array',
				)
			);

			$wc_product->set_default_attributes( $default_attributes );
			$wc_product->save();

			$attribute_data = empty( $attribute_data ) ? array() : $attribute_data;

			foreach ( $attribute_data as $key => $attr_data ) {
				if ( wc_string_to_bool( $attr_data['is_wc_global'] ?? '' ) ) {
					unset( $attribute_data[ $key ] );
				}
			}

			if ( ! empty( $attribute_data ) ) {
				$pro_attributes = get_post_meta( $seller_product_id, '_product_attributes', true );
				$pro_attributes = empty( $pro_attributes ) ? array() : $pro_attributes;
				$pro_attributes = array_merge( $pro_attributes, $attribute_data );
				update_post_meta( $seller_product_id, '_product_attributes', $pro_attributes );
			}

			$fulfillment_status = \WKPU_Updates::wkwc_get_request_data(
				'wkmp_fulfillment_status',
				array(
					'method' => 'post',
					'filter' => 'int',
				)
			);

			$fulfillment_status = empty( $fulfillment_status ) ? 0 : intval( $fulfillment_status );

			update_post_meta( $seller_product_id, 'wkmp_fulfillment_status', $fulfillment_status );
		}

		/**
		 * Show seller analytics id field.
		 *
		 * @param object $user User object.
		 *
		 * @return void
		 */
		public function wkmp_pro_seller_show_fulfillment_analytics( $user ) {
			$allowed             = get_option( '_wkmp_pro_seller_analytics_allowed', false );
			$seller_id           = empty( $user['wkmp_seller_id'] ) ? 0 : intval( $user['wkmp_seller_id'] );
			$fulfillment_enabled = get_option( '_wkmp_enable_fulfillment', false );

			if ( ! empty( $fulfillment_enabled ) ) {
				$seller_fulfillment = empty( $user['_wkmp_pro_seller_fulfillment_enabled'] ) ? 0 : intval( $user['_wkmp_pro_seller_fulfillment_enabled'] );
				?>
				<div class="form-group">
					<label for="_wkmp_pro_seller_fulfillment_text"><?php esc_html_e( 'Fulfillment Text', 'wk-marketplace' ); ?>
						<div class="wkmp-pro-seller-fulfillment-enabled">
							<input <?php checked( 1, $seller_fulfillment, true ); ?> type="checkbox" name="_wkmp_pro_seller_fulfillment_enabled" value="1">
							<label for="_wkmp_pro_seller_fulfillment_enabled"><?php esc_html_e( 'Enable', 'wk-marketplace' ); ?></label>
						</div>
					</label>
					<input type="text" class="input-text form-control" name="_wkmp_pro_seller_fulfillment_text" value="<?php echo empty( $user['_wkmp_pro_seller_fulfillment_text'] ) ? '' : esc_attr( $user['_wkmp_pro_seller_fulfillment_text'] ); ?>"/>
				</div>
				<?php
			}

			if ( $allowed && $seller_id > 0 ) {
				?>
				<div class="form-group">
					<label for="analytics-id"><?php esc_html_e( 'Google Analytics Account ID', 'wk-marketplace' ); ?></label>
					<input type="text" class="input-text form-control" name="wkmp_analytics_id" id="analytics_id" value="<?php echo esc_attr( get_user_meta( $seller_id, 'wkmp_analytics_id', true ) ); ?>"/>
				</div>
				<div class="form-group">
					<label class="wkmp-enable-tracking-events-heading" for="enable-events"><?php esc_html_e( 'Enable Tracking Events', 'wk-marketplace' ); ?></label>
					<div class="wkmp-ga-event-card">
						<input type="checkbox" name="_wkmp_seller_enabled_view_item" id="wkmp_seller_enabled_view_item" <?php checked( get_user_meta( $seller_id, '_wkmp_seller_enabled_view_item', true ), 1 ); ?> value="1"/>
						<label><?php esc_html_e( 'Enable view item event', 'wk-marketplace' ); ?></label>
					</div>
					<div class="wkmp-ga-event-card">
						<input type="checkbox" name="_wkmp_seller_enabled_purchase_event" id="wkmp_seller_enabled_purchase_event" <?php checked( get_user_meta( $seller_id, '_wkmp_seller_enabled_purchase_event', true ), 1 ); ?> value="1"/>
						<label><?php esc_html_e( 'Enable purchase event', 'wk-marketplace' ); ?></label>
					</div>
				</div>
				<?php
			}
		}

		/**
		 * Add additional settings to seller profile to get it updated in meta.
		 *
		 * @param array $data Seller data.
		 *
		 * @hooked 'wkmp_seller_profile_update_data' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_data_add_additional_settings( $data = array() ) {
			global $wkmarketplace;

			$nonce = \WKPU_Updates::wkwc_get_request_data( 'wkmp-user-nonce', array( 'method' => 'post' ) );

			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp-user-nonce-action' ) ) {
				$args = array( 'method' => 'post' );

				$data['wkmp_analytics_id']                   = \WKPU_Updates::wkwc_get_request_data( 'wkmp_analytics_id', $args );
				$data['_wkmp_seller_enabled_view_item']      = \WKPU_Updates::wkwc_get_request_data( '_wkmp_seller_enabled_view_item', $args );
				$data['_wkmp_seller_enabled_purchase_event'] = \WKPU_Updates::wkwc_get_request_data( '_wkmp_seller_enabled_purchase_event', $args );

				$data['wkmp_return_policy']   = empty( $_POST['wkmp_return_policy'] ) ? '' : stripslashes( wp_kses_post( $_POST['wkmp_return_policy'] ) );
				$data['wkmp_shipping_policy'] = empty( $_POST['wkmp_shipping_policy'] ) ? '' : stripslashes( wp_kses_post( $_POST['wkmp_shipping_policy'] ) );
				$data['wkmp_privacy_policy']  = empty( $_POST['wkmp_privacy_policy'] ) ? '' : stripslashes( wp_kses_post( $_POST['wkmp_privacy_policy'] ) );

				$data['_wkmp_pro_seller_fulfillment_enabled'] = \WKPU_Updates::wkwc_get_request_data( '_wkmp_pro_seller_fulfillment_enabled', $args );
				$data['_wkmp_pro_seller_fulfillment_text']    = \WKPU_Updates::wkwc_get_request_data( '_wkmp_pro_seller_fulfillment_text', $args );
				$data['_wkmp_pro_seller_fulfillment_id']      = \WKPU_Updates::wkwc_get_request_data( '_wkmp_pro_seller_fulfillment_id', $args );

				if ( isset( $_FILES['_wkmp_pro_seller_fulfillment_image'] ) && ! empty( wc_clean( $_FILES['_wkmp_pro_seller_fulfillment_image']['name'] ) ) ) {
					include_once ABSPATH . 'wp-admin/includes/image.php';
					include_once ABSPATH . 'wp-admin/includes/file.php';
					include_once ABSPATH . 'wp-admin/includes/media.php';

					$message = $wkmarketplace->wkmp_validate_image( wc_clean( $_FILES['_wkmp_pro_seller_fulfillment_image'] ) );

					if ( ! empty( $message ) ) {
						$data['_wkmp_pro_product_errors'] = array( '_wkmp_pro_seller_fulfillment_image' => $message );
						return $data;
					}

					$fulfillment_image = media_handle_upload( '_wkmp_pro_seller_fulfillment_image', 1 );

					if ( is_wp_error( $fulfillment_image ) ) {
						$data['_wkmp_pro_product_errors'] = array( '_wkmp_pro_seller_fulfillment_image' => $fulfillment_image->get_error_message() );
						return $data;
					}
					$data['_wkmp_pro_seller_fulfillment_id'] = intval( $fulfillment_image );
				}
			}

			return $data;
		}

		/**
		 * Add additional settings to seller profile to get it updated in meta.
		 *
		 * @param array $endpoints Seller Front endpoints.
		 *
		 * @return array
		 */
		public function wkmp_pro_add_seller_front_endpoints( $endpoints = array() ) {
			$endpoints = empty( $endpoints ) ? array() : $endpoints;

			if ( empty( $this->wkmp_pro_get_lia_purcha() ) ) {
				return array();
			}

			$endpoints[] = get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' );
			$endpoints[] = get_option( '_wkmp_admin_news_endpoint', 'admin-news' );

			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_enabled  = $withdrawal_settings['enabled'] ?? false;

			if ( $withdrawal_enabled ) {
				$endpoints[] = get_option( '_wkmp_withdrawal_endpoint', 'vendor-withdrawal' );
			}

			return $endpoints;
		}

		/**
		 * Get plugin secret data.
		 *
		 * @return array
		 */
		public function wkmp_pro_get_lia_purcha() {
			$plugin_data = get_plugin_data( WP_PLUGIN_DIR . '/' . WKMP_PLUGIN_BASENAME, false, false );
			$plugin_name = empty( $plugin_data['Name'] ) ? '' : $plugin_data['Name'];

			$lia    = get_option( 'wp_pcc_' . str_replace( ' ', '_', strtolower( $plugin_name ) ), false );
			$p_data = empty( $lia ) ? array() : maybe_unserialize( $lia );

			if ( empty( $p_data[ explode( '_', __FUNCTION__ )[4] . 'se_code' ] ) ) {
				return array();
			}

			return $p_data;
		}

		/**
		 * Calculate discount amount to be deducted from.
		 *
		 * @param array $commission_data Commission data.
		 *
		 * @hooked 'wkmp_calculate_seller_product_commission' filter hook.
		 *
		 * @return array $commission_data
		 */
		public function wkmp_pro_calculate_deduct_discount_from( $commission_data = array() ) {
			$deduct_discount_from = get_option( '_wkmp_pro_deduct_discount_from', 'both' );
			$deduct_discount_from = empty( $deduct_discount_from ) ? 'both' : $deduct_discount_from;

			$discount_applied = empty( $commission_data['discount_applied'] ) ? 0 : $commission_data['discount_applied'];

			if ( ! empty( $discount_applied ) && 'both' !== $deduct_discount_from ) {
				$comm_applied  = empty( $commission_data['commission_applied'] ) ? 0 : $commission_data['commission_applied'];
				$admin_amount  = empty( $commission_data['admin_amount'] ) ? 0 : $commission_data['admin_amount'];
				$seller_amount = empty( $commission_data['seller_amount'] ) ? 0 : $commission_data['seller_amount'];

				$adjust_discount    = ( (float) $discount_applied / 100 ) * (float) $comm_applied;
				$remaining_discount = (float) $discount_applied - (float) $adjust_discount;

				$commission_data['admin_amount']  = ( 'seller' === $deduct_discount_from ) ? (float) $admin_amount + (float) $adjust_discount : (float) $admin_amount - (float) $remaining_discount;
				$commission_data['seller_amount'] = ( 'seller' === $deduct_discount_from ) ? (float) $seller_amount - (float) $adjust_discount : (float) $seller_amount + (float) $remaining_discount;
			}

			$db_obj_order = Front\WKMP_Order_Queries::get_instance();

			$insert = array(
				'seller_id'  => $commission_data['seller_id'],
				'order_id'   => $commission_data['order_id'],
				'meta_key'   => 'deduct_discount_from',
				'meta_value' => $deduct_discount_from,
			);

			$db_obj_order->wkmp_insert_mporders_meta_data( $insert );

			return $commission_data;
		}

		/**
		 * Adding custom pagination links on seller collection tab at seller profile page.
		 *
		 * @param string $links Collection pagination links.
		 *
		 * @hooked 'wkmp_seller_collection_pagination_links' filter hook.
		 *
		 * @return string
		 */
		public function wkmp_pro_seller_collection_pagination_links( $links = '' ) {
			$dom = new \DOMDocument();

			$dom->loadHTML( $links );

			foreach ( $dom->getElementsByTagName( 'a' ) as $link ) {
				$link->removeAttribute( 'href' ); // Remove href attribute.
			}

			$links = $dom->saveHTML();

			return $links;
		}

		/**
		 * Avoid vendors to purchase their own products.
		 *
		 * @param bool   $is_purchasable Is product purchasable.
		 * @param object $product Product Object.
		 *
		 * @hooked 'woocommerce_is_purchasable' filter hook.
		 *
		 * @return bool
		 */
		public function wkmp_pro_make_own_product_non_purchasable( $is_purchasable, $product ) {
			$product_author = (int) get_post_field( 'post_author', $product->get_id() );

			if ( $product_author > 0 && get_current_user_id() === $product_author ) {
				$is_purchasable = false;
			}
			return $is_purchasable;
		}

		/**
		 * Show notice to avoid vendors to purchase their own products.
		 *
		 * @hooked 'woocommerce_single_product_summary' action hook.
		 */
		public function wkmp_pro_show_not_purchasable_notice() {
			global $product;
			$product_id     = $product->get_id();
			$product_author = (int) get_post_field( 'post_author', $product_id );

			if ( $product_author > 0 && get_current_user_id() === $product_author ) {
				wc_print_notice( esc_html__( 'You cannot purchase your own product.', 'wk-marketplace' ), 'notice' );
			}
		}

		/**
		 * Show notice to update shipping methods if older methods are used.
		 *
		 * @hooked 'template_redirect' action hook.
		 */
		public function wkmp_pro_show_shipping_update_notice() {
			global $wkmarketplace, $wp;
			$query_vars = $wp->query_vars;
			$seller_id  = get_current_user_id();

			if ( $wkmarketplace->wkmp_is_seller_page( $query_vars ) && ! wc_string_to_bool( get_user_meta( $seller_id, '_wkmp_pro_seller_shipping_methods_updated', true ) ) ) {
				$seller_zone_ids = apply_filters( 'wkmp_get_seller_shipping_zones', array(), $seller_id );

				if ( empty( $seller_zone_ids ) ) {
					update_user_meta( $seller_id, '_wkmp_pro_seller_shipping_methods_updated', true );
					return;
				}
				wc_add_notice( esc_html__( 'Shipping methods are updated, kindly reconfigure them as per new methods.', 'wk-marketplace' ) . '<a class="wkmp-shipping-update-notice-dismiss" id="wkmp_shipping_update_notice">' . esc_html__( 'Dismiss', 'wk-marketplace' ) . '</a>', 'notice' );
			}
		}
	}
}
