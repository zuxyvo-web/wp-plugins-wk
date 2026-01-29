<?php
/**
 * API functions.
 *
 * @package Marketplace for WooCommerce
 */

namespace WkMarketplacePro\Includes\Common\API;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplacePro\Helper\Common;
use WkMarketplace\Helper\Common as CoreCommon;
use WkMarketplace\Helper\Admin as AdminHelper;

if ( ! class_exists( 'WKMP_Pro_Api_Functions' ) ) {
	/**
	 * API Function class
	 */
	class WKMP_Pro_Api_Functions {
		/**
		 * The single instance of the class.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Withdrawal helper.
		 *
		 * @var object $withdrawal
		 */
		protected $withdrawal = null;

		/**
		 * Flag helper.
		 *
		 * @var object $flag_helper
		 */
		public $flag_helper;

		/**
		 *  Constructor.
		 */
		public function __construct() {
			$this->flag_helper = Common\WKMP_Pro_Helper_Seller_Flags::get_instance();
			$this->withdrawal  = Common\WKMP_Withdrawal::get_instance();
		}

		/**
		 * Save vendor flag.
		 *
		 * @param WP_REST_Request $request Full data about the request.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_save_seller_flag( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to create reason, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			if ( isset( $form_data['status'] ) ) { // Add/update.
				$data = array(
					'status' => wc_string_to_bool( $form_data['status'] ),
					'type'   => 'seller',
				);

				if ( isset( $form_data['reason'] ) ) {
					$data['reason'] = wc_clean( $form_data['reason'] );
				}

				if ( ! empty( $form_data['id'] ) ) {
					$data['id'] = intval( $form_data['id'] );
				} else {
					$data['type'] = $form_data['type'] ?? 'seller';
				}

				$reason_id = $this->flag_helper->wkmp_update_seller_flag_reason( $data );

				if ( is_numeric( $reason_id ) ) {
					$resp['success']   = true;
					$resp['updated']   = gmdate( 'Y-m-d H:i:s' );
					$resp['id']        = $reason_id;
					$resp['reason_id'] = $reason_id;
					$resp['message']   = wp_sprintf( /* translators: %s: Reason Id. */ esc_html__( 'Reason (#%s) has been successfully saved.', 'wk-marketplace' ), esc_html( $reason_id ) );
				} else {
					$resp['message'] = $reason_id;
				}
			}

			if ( ! empty( $form_data['row_action'] ) && 'delete' === $form_data['row_action'] ) {
				$reason_id = $form_data['id'] ?? 0;

				$result = $this->flag_helper->wkmp_delete_seller_flag_reason( $reason_id );

				if ( ! is_wp_error( $result ) ) {
					$resp['success'] = true;
					$resp['message'] = wp_sprintf( /* translators: %s: Reason Id. */ esc_html__( 'Reason (#%s) has been deleted successfully.', 'wk-marketplace' ), esc_html( $reason_id ) );
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get vendor flags.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_get_seller_flag_reasons( $request ) {
			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to get flag reason, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$params    = $request->get_params();
			$flag_type = $params['flag_type'] ?? 'seller';

			$reasons = $this->flag_helper->wkmp_get_flag_reasons( array( 'flag_type' => $flag_type ) );

			if ( ! is_wp_error( $reasons ) ) {
				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Fetched vendor flag reasons.', 'wk-marketplace' );
				$resp['reasons'] = array_map(
					function ( $reason ) {
						$reason['status'] = wc_string_to_bool( $reason['status'] );
						return $reason;
					},
					$reasons
				);
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Save vendor flag.
		 *
		 * @param WP_REST_Request $request Full data about the request.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_update_report_flag( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to create report, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			if ( ! is_array( $form_data ) ) {
				wp_parse_str( $form_data, $form_data );
			}

			if ( isset( $form_data['_wkmp_pro_seller'] ) ) {
				$data = array(
					'reporter_id'    => intval( $form_data['_wkmp_pro_product_reporter_id'] ?? 0 ),
					'seller_id'      => intval( $form_data['_wkmp_pro_seller'] ?? 0 ),
					'product_id'     => intval( $form_data['_wkmp_pro_product_id'] ?? 0 ),
					'reason_id'      => intval( $form_data['wkmp_pro_flag_reasons'] ?? 0 ),
					'reporter_name'  => wc_clean( $form_data['_wkmp_pro_product_reporter_name'] ?? '' ),
					'reporter_email' => wc_clean( $form_data['_wkmp_pro_product_reporter_email'] ?? '' ),
					'reported_at'    => gmdate( 'Y-m-d H:i:s' ),
					'reason'         => wc_clean( $form_data['wkmp_pro_flag_other_reason'] ?? '' ),
				);

				$report_id = $this->flag_helper->wkmp_update_seller_flag_report( $data );

				if ( is_numeric( $report_id ) && intval( $report_id ) > 0 ) {
					$resp['success'] = true;
					$resp['id']      = $report_id;
					$resp['message'] = empty( $data['product_id'] ) ? esc_html__( 'Vendor has been reported successfully.', 'wk-marketplace' ) : esc_html__( 'Product has been reported successfully.', 'wk-marketplace' );
					do_action( 'wkmp_seller_product_reported', array_merge( $resp, $data ) );
				} else {
					$resp['message'] = $report_id;
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Add review on vendor profile.
		 *
		 * @param WP_REST_Request $request Full data about the request.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_add_review( $request ) {
			global $wkmarketplace;
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to save review, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			if ( isset( $form_data['price_rating'] ) ) {
				$c_user_id = get_current_user_id();
				$seller_id = intval( $form_data['sellerID'] ?? 0 );

				$data = array(
					'price_r'        => intval( $form_data['price_rating'] ?? 0 ),
					'quality_r'      => intval( $form_data['quality_rating'] ?? 0 ),
					'value_r'        => intval( $form_data['value_rating'] ?? 0 ),
					'review_desc'    => wc_clean( $form_data['review'] ?? '' ),
					'review_summary' => wc_clean( $form_data['subject'] ?? '' ),
					'seller_id'      => $seller_id,
					'user_id'        => $c_user_id,
					'nickname'       => $wkmarketplace->wkmp_get_user_display_name( $c_user_id, '', 'nick' ),
				);

				$data['status'] = apply_filters( 'wkmp_default_seller_review_status', 0, $data );

				$obj       = CoreCommon\WKMP_Seller_Feedback::get_instance();
				$review_id = $obj->wkmp_insert_seller_feedback( $data );

				do_action( 'wkmp_save_seller_feedback', $data, $seller_id );

				if ( is_numeric( $review_id ) && intval( $review_id ) > 0 ) {
					$resp['success'] = true;
					$resp['id']      = $review_id;
					$resp['message'] = esc_html__( 'Your feedback added successfully and pending for approval.', 'wk-marketplace' );
				} else {
					$resp['message'] = $review_id;
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get vendor flags.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_get_flag_reports( $request ) {
			$params    = $request->get_params();
			$seller_id = $params['seller_id'] ?? 0;

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to get flag reports, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$reports = $this->flag_helper->wkmp_get_flag_reports( array( 'seller_id' => $seller_id ) );

			if ( ! is_wp_error( $reports ) ) {
				$reports = array_map(
					function ( $report ) {
						global $wkmarketplace;
						$report['reporter_name']  = empty( $report['reporter_name'] ) ? $wkmarketplace->wkmp_get_user_display_name( $report['reporter_id'] ?? 0 ) : $report['reporter_name'];
						$report['reporter_email'] = empty( $report['reporter_email'] ) ? $wkmarketplace->wkmp_get_user_display_name( $report['reporter_id'] ?? 0, '', 'email' ) : $report['reporter_email'];
						$report['reason']         = empty( $report['reason'] ) ? $this->flag_helper->wkmp_get_flag_reasons(
							array(
								'id'         => $report['reason_id'] ?? 0,
								'fields'     => 'reason',
								'single_var' => true,
							)
						) : $report['reason'];
						return $report;
					},
					$reports
				);

				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Fetched vendor reports.', 'wk-marketplace' );
				$resp['reports'] = array_map(
					function ( $report ) {
						$report['reporter_name']  = empty( $report['reporter_id'] ) ? $report['reporter_name'] : '<a href="' . get_edit_user_link( $report['reporter_id'] ) . '">' . $report['reporter_name'] . '</a>';
						$report['product_id']     = empty( $report['product_id'] ) ? esc_html__( 'NA', 'wk-marketplace' ) : '<a href="' . get_edit_post_link( $report['product_id'] ) . '">' . get_the_title( $report['product_id'] ) . '</a>';
						$report['reporter_email'] = '<a href="mailto:' . $report['reporter_email'] . '">' . $report['reporter_email'] . '</a>';
						return $report;
					},
					$reports
				);
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get seller products.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_pro_get_seller_products( $request ) {
			$params    = $request->get_params();
			$seller_id = $params['seller_id'] ?? 0;
			$paged_no  = $params['page'] ?? 1;

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to get vendor products, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$query_args = array(
				'author'         => $seller_id,
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 10,
				'paged'          => $paged_no,
			);

			$query_args = apply_filters( 'mp_seller_collection_product_args', $query_args );

			$products = new \WP_Query( $query_args );

			ob_start();

			echo '<div class="wkmp-vendor-product-list-wrap">';

			if ( $products->have_posts() ) {
				do_action( 'marketplace_before_shop_loop', $products->max_num_pages, $paged_no );
				woocommerce_product_loop_start();
				while ( $products->have_posts() ) :
					$products->the_post();
					wc_get_template_part( 'content', 'product' );
				endwhile;
				woocommerce_product_loop_end();
				do_action( 'marketplace_after_shop_loop', $products->max_num_pages, $paged_no );
			} else {
				esc_html_e( 'No product available!', 'wk-marketplace' );
			}
			wp_reset_postdata();

			echo '</div>';

			$output = ob_get_clean();

			$resp['success']  = true;
			$resp['products'] = $output;
			$resp['message']  = esc_html__( 'Fetched vendor products.', 'wk-marketplace' );

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Manage (Add, update, Delete, Make default) seller payment methods.
		 *
		 * @param object WP_REST_Request $request Full data about the request.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_manage_payment_method( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to add payment method, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			if ( isset( $form_data['method'] ) ) { // Add/update.
				$seller_id  = get_current_user_id();
				$method     = $form_data['method'] ?? '';
				$actionType = $form_data['actionType'] ?? '';
				$id         = $form_data['id'] ?? '';

				if ( ! empty( $method ) && ! empty( $seller_id ) ) {
					$resp['method'] = $method;

					if ( 'bank' === $method && 'default' !== $actionType ) {
						$bank_details = array(
							'accountNumber' => $form_data['accountNumber'] ?? '',
							'accountHolder' => $form_data['accountHolder'] ?? '',
							'bankAddress'   => $form_data['bankAddress'] ?? '',
							'bankName'      => $form_data['bankName'] ?? '',
							'ifscCode'      => $form_data['ifscCode'] ?? '',
							'iBan'          => $form_data['iBan'] ?? '',
							'routingNumber' => $form_data['routingNumber'] ?? '',
							'swiftCode'     => $form_data['swiftCode'] ?? '',
						);
						update_user_meta( $seller_id, 'wkmp_payment_method_' . $method, $bank_details );
						$resp['message'] = esc_html__( 'Bank details have been saved successfully.', 'wk-marketplace' );
					}

					if ( ! empty( $id ) ) {
						update_user_meta( $seller_id, 'wkmp_payment_method_' . $method, $id );
						$resp['message'] = esc_html__( 'Payment method has been saved successfully.', 'wk-marketplace' );
					}

					if ( 'default' === $actionType ) {
						update_user_meta( $seller_id, 'wkmp_default_payment_method', $method );
						$resp['message'] = esc_html__( 'Default payment method has been set successfully.', 'wk-marketplace' );
					}

					if ( 'delete' === $actionType ) {
						delete_user_meta( $seller_id, 'wkmp_payment_method_' . $method );
						$resp['message'] = esc_html__( 'Payment method has been deleted successfully.', 'wk-marketplace' );
					}

					$resp['success'] = true;
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get seller orders.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_get_seller_orders( $request ) {
			$params    = $request->get_params();
			$seller_id = get_current_user_id();
			$paged_no  = $params['page'] ?? 1;
			$per_page  = 50;

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to get vendor orders, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$order_db_obj = AdminHelper\WKMP_Seller_Order_Data::get_instance();

			$filter_data = array(
				'start' => ( $paged_no - 1 ) * $per_page,
				'limit' => $per_page,
			);

			$orders = $order_db_obj->wkmp_get_seller_orders( $seller_id, $filter_data );
			$orders = $order_db_obj->wkmp_filter_orders_for_seller( $orders );
			$orders = $this->withdrawal->wkmp_filter_orders_for_withdrawals( $orders );

			$resp['success']   = true;
			$resp['seller_id'] = $seller_id;
			$resp['orders']    = $orders;
			$resp['message']   = esc_html__( 'Fetched vendor orders', 'wk-marketplace' );

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get seller token
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_get_token_request() {
			$resp = array(
				'success'   => true,
				'wk_tokens' => apply_filters( __FUNCTION__ . '_tokens', array() ),
			);

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Calculate the withdrawal charges and withdrawable amount.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_calc_withdrawal_charges( $request ) {
			$params    = $request->get_params();
			$seller_id = get_current_user_id();

			$resp = array(
				'success'   => false,
				'seller_id' => $seller_id,
				'message'   => esc_html__( 'Unable to calculate the withdrawal charges, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			$method    = $form_data['method'] ?? '';
			$order_ids = $form_data['order_ids'] ?? array();

			if ( ! empty( $method ) && ! empty( $order_ids ) && ! empty( $seller_id ) ) {
				$resp['charges'] = $this->withdrawal->wkmp_calculate_withdrawal_charges( $seller_id, $method, $order_ids );
				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Calculated withdrawal charges.', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Create withdrawal request for submitted orders.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_create_withdrawal_request( $request ) {
			$params    = $request->get_params();
			$seller_id = get_current_user_id();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to create the withdrawal request, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data = $params['formData'] ?? array();

			$method    = $form_data['method'] ?? '';
			$order_ids = $form_data['order_ids'] ?? array();

			if ( ! empty( $method ) && ! empty( $order_ids ) && ! empty( $seller_id ) ) {
				$insert_id = $this->withdrawal->wkmp_create_withdrawal_request( $seller_id, $method, $order_ids );

				$resp['insert_id'] = $insert_id;

				if ( intval( $insert_id ) > 0 ) {
					$resp['success']   = true;
					$resp['seller_id'] = $seller_id;
					$resp['message']   = esc_html__( 'Withdrawal request created successfully.', 'wk-marketplace' );
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get seller withdrawal transactions.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_get_seller_withdrawal_transactions( $request ) {
			$params    = $request->get_params();
			$paged_no  = $params['page'] ?? 1;
			$seller_id = $params['sellerId'] ?? get_current_user_id();
			$per_page  = 50;

			$resp = array(
				'success'   => false,
				'seller_id' => $seller_id,
				'message'   => esc_html__( 'Unable to get vendor withdrawal transactions, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$filter_data = array(
				'start' => ( $paged_no - 1 ) * $per_page,
				'limit' => $per_page,
			);

			$transactions = $this->withdrawal->wkmp_get_seller_withdrawal_transactions( $seller_id, $filter_data );

			// All payment methods.
			$payment_methods = array(
				'bank'   => esc_html__( 'Bank Transfer', 'wk-marketplace' ),
				'paypal' => esc_html__( 'Paypal', 'wk-marketplace' ),
				'upi'    => esc_html__( 'UPI', 'wk-marketplace' ),
			);

			$transactions = array_map(
				function ( $transaction ) use ( $payment_methods ) {
					$transaction['method']      = $payment_methods[ $transaction['method'] ] ?? ucfirst( $transaction['method'] );
					$transaction['status']      = ucfirst( $transaction['status'] );
					$transaction['amount']      = wc_price( $transaction['amount'] );
					$transaction['charges']     = wc_price( $transaction['charges'] );
					$transaction['created_at']  = $this->withdrawal->wkmp_format_datetime( $transaction['created_at'] );
					$transaction['approved_at'] = ( '0000-00-00 00:00:00' === $transaction['approved_at'] ) ? esc_html__( 'NA', 'wk-marketplace' ) : date_i18n( get_option( 'date_format' ), $transaction['approved_at'] ) . ' ' . date_i18n( get_option( 'time_format' ), $transaction['approved_at'] );

					return $transaction;
				},
				$transactions
			);

			if ( ! empty( $transactions ) ) {
				$resp['transactions'] = $transactions;
				$resp['success']      = true;
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Approve withdrawal request by clicking pay button.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_approve_withdrawal_request( $request ) {
			$params    = $request->get_params();
			$seller_id = get_current_user_id();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to approve the withdrawal request, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$form_data     = $params['formData'] ?? array();
			$withdrawal_id = $form_data['id'] ?? 0;

			if ( ! empty( $withdrawal_id ) ) {
				$order_ids = $form_data['order_ids'] ?? '';
				$order_ids = empty( $order_ids ) ? array() : explode( ',', $order_ids );
				$seller_id = $form_data['sellerId'] ?? $seller_id;
				$approved  = $this->withdrawal->wkmp_approve_withdrawal_request( $withdrawal_id, $order_ids, $seller_id );

				$resp['approved'] = $approved;

				if ( is_wp_error( $approved ) ) {
					$resp['message'] = $approved->get_error_message();
				}

				if ( $approved ) {
					$resp['success']     = true;
					$resp['seller_id']   = $seller_id;
					$resp['status']      = 'Paid';
					$resp['approved_at'] = $approved;
					$resp['message']     = esc_html__( 'Withdrawal request approved successfully.', 'wk-marketplace' );
				}
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get withdrawal settings.
		 *
		 * @return array
		 */
		public function wkmp_get_withdrawal_settings() {
			$editor_id = get_current_user_id();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to withdrawal settings, might be incorrect permission or security issues.', 'wk-marketplace' ),
			);

			if ( $editor_id > 0 ) {
				$resp['success']     = true;
				$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
				$resp['settings']    = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;
				$resp['message']     = esc_html__( 'Returning the withdrawal settings', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get Flag settings.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_get_flag_settings( $request ) {
			$params    = $request->get_params();
			$flag_type = $params['flag_type'] ?? '';

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to flag settings, might be incorrect permission or security issues.', 'wk-marketplace' ),
			);

			if ( ! empty( $flag_type ) ) {
				$resp['success'] = true;
				$setting_key     = 'wkmp_pro_' . $flag_type . '_flag_settings';

				$flag_settings    = get_option( $setting_key, array() );
				$resp['settings'] = empty( $flag_settings ) ? array() : $flag_settings;
				$resp['message']  = esc_html__( 'Returning the flag settings', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Set withdrawal settings.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_save_flag_settings( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to save flag settings, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			$flag_type = $params['flag_type'] ?? '';

			if ( ! empty( $flag_type ) ) {
				unset( $params['_locale'] );
				unset( $params['flag_type'] );

				$setting_key = 'wkmp_pro_' . $flag_type . '_flag_settings';

				update_option( $setting_key, $params );

				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Flag settings saved successfully.', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Set withdrawal settings.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_set_withdrawal_settings( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to save withdrawal settings, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			if ( ! empty( $params ) ) {
				unset( $params['_locale'] );
				update_option( 'wkmp_seller_withdrawal_settings', $params );

				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Withdrawal settings saved successfully.', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Get seller central settings.
		 *
		 * @return array
		 */
		public function wkmp_get_seller_central_settings() {
			$editor_id = get_current_user_id();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to get vendor central settings, might be incorrect permission or security issues.', 'wk-marketplace' ),
			);

			if ( $editor_id > 0 ) {
				$resp['success'] = true;
				$seller_helper   = Common\WKMP_Seller_Central_Helper::get_instance();

				$resp['settings'] = $seller_helper->wkmp_get_seller_central_settings();
				$resp['message']  = esc_html__( 'Returning the vendor central settings', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Set withdrawal settings.
		 *
		 * @param object $request API request parameters.
		 *
		 * @return WP_Error|WP_REST_Response
		 */
		public function wkmp_api_set_seller_central_settings( $request ) {
			$params = $request->get_params();

			$resp = array(
				'success' => false,
				'message' => esc_html__( 'Unable to save vendor central settings, might be incorrect form data or security issues.', 'wk-marketplace' ),
			);

			if ( ! empty( $params ) ) {
				unset( $params['_locale'] );
				update_option( 'wkmp_seller_central_settings', $params );

				$resp['success'] = true;
				$resp['message'] = esc_html__( 'Vendor central settings saved successfully.', 'wk-marketplace' );
			}

			return new \WP_REST_Response( $resp );
		}

		/**
		 * Validate admin user.
		 *
		 * @return bool
		 */
		public function wkmp_pro_admin_api_calls() {
			return current_user_can( 'manage_options' );
		}

		/**
		 * Validate admin user.
		 *
		 * @return bool
		 */
		public function wkmp_editor_api_calls() {
			$capability = apply_filters( 'wkmp_dashboard_menu_capability', 'manage_marketplace' );

			return current_user_can( $capability );
		}

		/**
		 * Validate admin user.
		 *
		 * @return bool
		 */
		public function wkmp_seller_api_calls() {
			return current_user_can( 'delete_published_products' );
		}

		/**
		 * Validate guest user.
		 *
		 * @return bool
		 */
		public function wkmp_pro_guest_api_calls() {
			return true;
		}

		/**
		 * Validate logged in user.
		 *
		 * @return bool
		 */
		public function wkmp_pro_subscriber_api_calls() {
			return current_user_can( 'read' );
		}

		/**
		 * Validate vendor and admin user.
		 *
		 * @return bool
		 */
		public function wkmp_seller_admin_common_api_calls() {
			return is_admin() ? $this->wkmp_pro_admin_api_calls() : $this->wkmp_seller_api_calls();
		}

		/**
		 * Validate vendor, admin and editor user.
		 *
		 * @return bool
		 */
		public function wkmp_seller_admin_editor_common_api_calls() {
			$allow = is_admin() ? $this->wkmp_pro_admin_api_calls() : $this->wkmp_seller_api_calls();

			if ( ! $allow ) {
				$allow = $this->wkmp_editor_api_calls();
			}

			return $allow;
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
