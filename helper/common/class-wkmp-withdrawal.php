<?php
/**
 * Withdrawal Helper.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 6.0.0
 */
namespace WkMarketplacePro\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplace\Helper\Admin as AdminHelper;

if ( ! class_exists( 'WKMP_Withdrawal' ) ) {
	/**
	 *  Withdrawal Helper.
	 */
	class WKMP_Withdrawal {
		/**
		 * DB Variable
		 *
		 * @var object
		 */
		protected $wpdb;

		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor.
		 */
		public function __construct() {
			global $wpdb;
			$this->wpdb = $wpdb;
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
		 * Format Date and Time.
		 *
		 * @param string $wk_date_time Date and Time.
		 *
		 * @return string
		 */
		public function wkmp_format_datetime( $wk_date_time = '' ) {
			$wk_date_time = empty( $wk_date_time ) ? strtotime( gmdate( 'Y-m-d H:i:s' ) ) : strtotime( $wk_date_time );
			return date_i18n( get_option( 'date_format' ), $wk_date_time ) . ' ' . date_i18n( get_option( 'time_format' ), $wk_date_time );
		}

		/**
		 * Calculate Withdrawal Charges.
		 *
		 * @param int    $seller_id Seller ID.
		 * @param string $method Withdrawal Method.
		 * @param array  $order_ids Order IDs.
		 *
		 * @return array
		 */
		public function wkmp_calculate_withdrawal_charges( $seller_id, $method, $order_ids ) {
			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;

			$order_db_obj = AdminHelper\WKMP_Seller_Order_Data::get_instance();
			$filter_data  = array( 'order_ids' => $order_ids );
			$orders       = $order_db_obj->wkmp_get_seller_orders( $seller_id, $filter_data );

			$order_total = array_sum( wp_list_pluck( $orders, 'total_seller_amount' ) );

			$fixed_charge      = $withdrawal_settings[ $method . 'Fix' ] ?? 0;
			$percentage_charge = $withdrawal_settings[ $method . 'Percent' ] ?? 0;

			$fixed_charge      = empty( $fixed_charge ) ? 0 : $fixed_charge;
			$percentage_charge = empty( $percentage_charge ) ? 0 : $percentage_charge;

			$total_charge = floatval( $fixed_charge ) + ( $order_total * $percentage_charge / 100 );
			$withdrawable = $order_total - $total_charge;

			return array(
				'total_charge' => round( $total_charge, 2 ),
				'order_total'  => round( $order_total, 2 ),
				'withdrawable' => round( $withdrawable, 2 ),
			);
		}

		/**
		 * Calculate Withdrawal request.
		 *
		 * @param int    $seller_id Seller ID.
		 * @param string $method Withdrawal Method.
		 * @param array  $order_ids Order IDs.
		 *
		 * @return array
		 */
		public function wkmp_create_withdrawal_request( $seller_id, $method, $order_ids ) {
			$charges = $this->wkmp_calculate_withdrawal_charges( $seller_id, $method, $order_ids );

			$withdrawal_data = array(
				'seller_id'  => $seller_id,
				'amount'     => $charges['order_total'],
				'charges'    => $charges['total_charge'],
				'method'     => $method,
				'status'     => 'pending',
				'order_ids'  => implode( ',', $order_ids ),
				'created_at' => gmdate( 'Y-m-d H:i:s' ),
			);

			$wpdb_obj = $this->wpdb;

			$insert_id = $wpdb_obj->insert( $wpdb_obj->prefix . 'wkmp_seller_withdrawals', $withdrawal_data );

			if ( is_wp_error( $insert_id ) || empty( $insert_id ) ) {
				return $wpdb_obj->last_error;
			}

			return $insert_id;
		}

		/**
		 * Get Seller Withdrawal Transactions.
		 *
		 * @param int   $seller_id Seller ID.
		 * @param array $args Arguments.
		 *
		 * @return array
		 */
		public function wkmp_get_seller_withdrawal_transactions( $seller_id, $args ) {
			$wpdb_obj = $this->wpdb;

			$default_args = array(
				'per_page' => 10,
				'page'     => 1,
			);

			$args = wp_parse_args( $args, $default_args );

			$per_page = $args['per_page'];
			$page     = $args['page'];

			$offset = ( $page - 1 ) * $per_page;

			$withdrawals = $wpdb_obj->get_results(
				$wpdb_obj->prepare(
					"SELECT * FROM {$wpdb_obj->prefix}wkmp_seller_withdrawals WHERE seller_id = %d ORDER BY id DESC LIMIT %d OFFSET %d",
					$seller_id,
					$per_page,
					$offset
				),
				ARRAY_A
			);

			return $withdrawals;
		}

		/**
		 * Approve Withdrawal Request.
		 *
		 * @param int   $withdrawal_id Withdrawal ID.
		 * @param array $order_ids Order IDs.
		 * @param int   $seller_id Seller ID.
		 *
		 * @return bool|\WP_Error
		 */
		public function wkmp_approve_withdrawal_request( $withdrawal_id, $order_ids, $seller_id ) {
			$wpdb_obj = $this->wpdb;

			$withdrawal = $wpdb_obj->get_row(
				$wpdb_obj->prepare(
					"SELECT * FROM {$wpdb_obj->prefix}wkmp_seller_withdrawals WHERE id = %d",
					$withdrawal_id
				),
				ARRAY_A
			);

			if ( empty( $withdrawal ) ) {
				return new \WP_Error( 'withdrawal_not_found', __( 'Withdrawal not found', 'wk-marketplace' ), array( 'status' => 404 ) );
			}

			if ( 'pending' !== $withdrawal['status'] ) {
				return new \WP_Error( 'withdrawal_not_pending', __( 'Withdrawal is not pending', 'wk-marketplace' ), array( 'status' => 400 ) );
			}

			$wpdb_obj->update(
				$wpdb_obj->prefix . 'wkmp_seller_withdrawals',
				array(
					'status'      => 'paid',
					'approved_at' => gmdate( 'Y-m-d H:i:s' ),
				),
				array( 'id' => $withdrawal_id )
			);

			$withdrawal = array(
				'item_id'   => $withdrawal_id,
				'seller_id' => $seller_id,
				'entities'  => $order_ids,
			);

			$this->wkmp_create_withdrawal_order_transactions( $withdrawal );

			return $this->wkmp_format_datetime();
		}

		/**
		 * Create transaction for selected order in Withdrawal Request.
		 *
		 * @param array $withdrawal Withdrawal data.
		 *
		 * @return void
		 */
		public function wkmp_create_withdrawal_order_transactions( $withdrawal ) {
			$order_db_obj = AdminHelper\WKMP_Seller_Order_Data::get_instance();
			$order_ids    = $withdrawal['entities'] ?? array();
			$seller_id    = $withdrawal['seller_id'] ?? 0;

			wkmp_wc_log( 'Processing withdrawal id ' . $withdrawal['item_id'] . ' for seller id ' . $seller_id . ' with orders: ' . print_r( $order_ids, true ) );

			if ( ! empty( $seller_id ) && ! empty( $order_ids ) ) {
				foreach ( $order_ids as $order_id ) {
					$order_db_obj->wkmp_update_order_status_on_seller( $order_id, $seller_id, 'pay' );
				}
			}
		}

		/**
		 * Filter order for creating withdrawal request and remove orders that are already pending for approvals.
		 *
		 * @param array $orders Order data.
		 *
		 * @return array
		 */
		public function wkmp_filter_orders_for_withdrawals( $orders ) {
			$pending_order_ids = $this->wkmp_get_pending_withdrawal_order_ids();
			$pending_order_ids = array_map( 'intval', $pending_order_ids );

			return array_values(
				array_filter(
					$orders,
					function ( $order ) use ( $pending_order_ids ) {
						return ! in_array( $order['order_id'], $pending_order_ids, true );
					}
				)
			);
		}

		/**
		 * Get Pending Withdrawal Order IDs.
		 *
		 * @return array
		 */
		public function wkmp_get_pending_withdrawal_order_ids() {
			$wpdb_obj = $this->wpdb;

			$withdrawals = $wpdb_obj->get_results(
				$wpdb_obj->prepare(
					"SELECT order_ids FROM {$wpdb_obj->prefix}wkmp_seller_withdrawals WHERE status = 'pending'"
				),
				ARRAY_A
			);

			$order_ids = array();
			foreach ( $withdrawals as $withdrawal ) {
				$order_ids = array_merge( $order_ids, explode( ',', $withdrawal['order_ids'] ) );
			}

			return $order_ids;
		}

		/**
		 * Create automatic withdrawals every month.
		 */
		public function wkmp_create_automatic_withdrawals_monthly() {
			$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
			$withdrawal_settings = empty( $withdrawal_settings ) ? array() : $withdrawal_settings;
			$withdrawal_type     = $withdrawal_settings['withdrawalType'] ?? 'manual';

			wkmp_wc_log( 'Creating automatic withdrawal for vendors with type: ' . $withdrawal_type );

			if ( 'manual' === $withdrawal_type ) {
				return;
			}

			$order_db_obj = AdminHelper\WKMP_Seller_Order_Data::get_instance();
			$seller_obj   = AdminHelper\WKMP_Seller_Data::get_instance();

			$seller_ids = $seller_obj->wkmp_get_sellers(
				array(
					'fields'     => 'DISTINCT mp.user_id',
					'role'       => 'seller',
					'single_col' => true,
				)
			);

			wkmp_wc_log( 'Vendors ids found for automatic withdrawal: ' . print_r( $seller_ids, true ) );

			foreach ( $seller_ids as $seller_id ) {
				$orders = $order_db_obj->wkmp_get_seller_orders( $seller_id );
				$orders = $order_db_obj->wkmp_filter_orders_for_seller( $orders );
				$orders = $this->wkmp_filter_orders_for_withdrawals( $orders );

				wkmp_wc_log( 'Seller id: ' . $seller_id . ', Total Orders found for automatic withdrawal: ' . count( $orders ) );

				if ( ! empty( $orders ) ) {
					$order_ids      = wp_list_pluck( $orders, 'order_id' );
					$default_method = get_user_meta( $seller_id, 'wkmp_default_payment_method', true );
					wkmp_wc_log( 'Seller id: ' . $seller_id . ', Default payment method: ' . $default_method . ' Order ids: ' . print_r( $order_ids, true ) );

					if ( ! empty( $default_method ) ) {
						$this->wkmp_create_withdrawal_request( $seller_id, $default_method, $order_ids );
					}
				}
			}
		}
	}
}
