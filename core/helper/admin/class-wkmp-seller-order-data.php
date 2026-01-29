<?php
/**
 * Seller Data Helper
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplace\Helper\Admin;

use WkMarketplace\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Order_Data' ) ) {

	/**
	 * Seller List Class
	 */
	class WKMP_Seller_Order_Data {
		/**
		 * DB Variable
		 *
		 * @var object
		 */
		protected $wpdb;

		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor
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
		 * Get seller orders info
		 *
		 * @param int   $seller_id seller id.
		 * @param array $filter_data filter data.
		 *
		 * @return array $data
		 */
		public function wkmp_get_seller_orders( $seller_id, $filter_data = array() ) {
			$wpdb_obj = $this->wpdb;

			$sort_order = empty( $filter_data['sorting_order'] ) ? 'desc' : $filter_data['sorting_order'];
			$mp_ids_sql = $wpdb_obj->prepare( "SELECT mp.order_id FROM {$wpdb_obj->prefix}mporders mp WHERE mp.seller_id = %d", $seller_id );

			if ( ! empty( $filter_data['order_ids'] ) ) {
				$mp_ids_sql .= $wpdb_obj->prepare( ' AND mp.order_id IN (%1$s)', implode( ',', $filter_data['order_ids'] ) );
			}

			$mp_ids = $wpdb_obj->get_col( $mp_ids_sql );
			$data   = array();

			if ( ! empty( $mp_ids ) ) {
				$order_ids = wc_get_orders(
					array(
						'return'   => 'ids',
						'status'   => array( 'wc-completed' ),
						'post__in' => $mp_ids,
						'orderby'  => 'ID',
						'order'    => $sort_order,
						'limit'    => $filter_data['limit'] ?? -1,
						'offset'   => $filter_data['start'] ?? 0,
					)
				);

				$mp_commission = Common\WKMP_Commission::get_instance();

				foreach ( $order_ids as $order_id ) {
					$data[] = $mp_commission->wkmp_get_seller_final_order_info( $order_id, $seller_id );
				}
			}

			return apply_filters( 'wkmp_get_seller_orders', $data, $seller_id );
		}

		/**
		 * Get seller orders info.
		 *
		 * @param int $seller_id seller id.
		 *
		 * @return int
		 */
		public function wkmp_get_total_seller_orders( $seller_id ) {
			$wpdb_obj = $this->wpdb;

			$cache_group = 'wkmp_seller_order_data';
			$cache_key   = 'wkmp_get_total_seller_orders_' . $seller_id;

			if ( class_exists( 'WK_Caching_Core' ) && ! empty( $seller_id ) ) {
				$cache_obj = \WK_Caching_Core::get_instance();
				$result    = $cache_obj->get( $cache_key, $cache_group );

				if ( ! empty( $result ) ) {
					\WK_Caching::log( "Get wkmp_get_total_seller_orders Cached group: $cache_group, Cached key: $cache_key" );
					return $result;
				}
			}

			$mp_ids = $wpdb_obj->get_col( $wpdb_obj->prepare( "SELECT mp.order_id FROM {$wpdb_obj->prefix}mporders mp WHERE mp.seller_id = %d", $seller_id ) );

			$order_ids = wc_get_orders(
				array(
					'return'   => 'ids',
					'limit'    => -1,
					'status'   => array( 'wc-completed' ),
					'post__in' => $mp_ids,
				)
			);

			$total  = empty( $order_ids ) ? 0 : count( $order_ids );
			$result = apply_filters( 'wkmp_get_total_seller_orders', $total, $seller_id );

			if ( class_exists( 'WK_Caching_Core' ) ) {
				$cache_obj = \WK_Caching_Core::get_instance();

				$cache_obj->set( $cache_key, $result, $cache_group );
				\WK_Caching::log( "Set wkmp_get_total_seller_orders Cached group: $cache_group, Cached key: $cache_key" );
			}

			return $result;
		}

		/**
		 * Get seller order pay status
		 *
		 * @param int $seller_id seller id.
		 * @param int $order_id order id.
		 *
		 * @return boolean $pay_status
		 */
		public function wkmp_get_order_pay_status( $seller_id, $order_id ) {
			$wpdb_obj   = $this->wpdb;
			$pay_status = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT meta_value FROM {$wpdb_obj->prefix}mporders_meta WHERE seller_id = %d AND order_id = %d AND meta_key = %s", esc_attr( $seller_id ), esc_attr( $order_id ), esc_attr( 'paid_status' ) ) );

			return apply_filters( 'wkmp_get_order_pay_status', $pay_status, $seller_id, $order_id );
		}

		/**
		 * Update seller paid status
		 *
		 * @param array $data data.
		 *
		 * @return void
		 */
		public function wkmp_update_seller_order_pay_status( $data ) {
			$wpdb_obj  = $this->wpdb;
			$seller_id = empty( $data['seller_id'] ) ? 0 : $data['seller_id'];
			$order_id  = empty( $data['order_id'] ) ? 0 : $data['order_id'];

			if ( ! empty( $seller_id ) && ! empty( $order_id ) ) {
				$meta_id = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT `mmid` FROM {$wpdb_obj->prefix}mporders_meta WHERE `seller_id` = %s AND `order_id`=%s AND `meta_key`='paid_status'", $seller_id, $order_id ) );
				if ( $meta_id > 0 ) {
					$wpdb_obj->update( $wpdb_obj->prefix . 'mporders_meta', $data, array( 'mmid' => $meta_id ) );
				} else {
					$wpdb_obj->insert( $wpdb_obj->prefix . 'mporders_meta', $data, array( '%d', '%d', '%s', '%s' ) );
				}
			}
		}

		/**
		 * Updated seller order status
		 *
		 * @param int $order_id order id.
		 * @param int $status status.
		 *
		 * @return void
		 */
		public function wkmp_update_order_status_on_changed( $order_id, $status ) {
			$wpdb_obj = $this->wpdb;
			$wpdb_obj->update( $wpdb_obj->prefix . 'mpseller_orders', array( 'order_status' => 'wc-' . $status ), array( 'order_id' => $order_id ), array( '%s' ), array( '%d' ) );
		}

		/**
		 * Save product info.
		 *
		 * @param int    $order_id order id.
		 * @param int    $seller_id seller id.
		 * @param string $action Action.
		 */
		public function wkmp_update_order_status_on_seller( $order_id, $seller_id, $action ) {
			$mp_commission  = Common\WKMP_Commission::get_instance();
			$mp_transaction = Common\WKMP_Transaction::get_instance();
			$new_status     = ( 'pay' === $action ) ? 'paid' : 'approved';
			$new_status     = ( 'disapprove' === $action ) ? 'disapproved' : $new_status;

			$paid_status = $this->wkmp_get_order_pay_status( $seller_id, $order_id );

			if ( in_array( $paid_status, array( 'paid', 'disapproved' ), true ) ) {
				return;
			}

			if ( ! empty( $order_id ) && $new_status !== $paid_status ) {
				$update_data = array(
					'seller_id'  => $seller_id,
					'order_id'   => $order_id,
					'meta_key'   => 'paid_status',
					'meta_value' => $new_status,
				);

				$this->wkmp_update_seller_order_pay_status( $update_data );

				$amount = 0;
				if ( 'paid' === $new_status ) {
					$amount += $mp_commission->wkmp_update_seller_commission( $seller_id, $order_id );

					if ( $amount ) {
						$mp_transaction->wkmp_generate_transaction( $seller_id, $order_id, $amount, '' );
					}
				}
			}
		}

		/**
		 * Filter orders for seller.
		 *
		 * @param array $orders orders.
		 *
		 * @return array
		 */
		public function wkmp_filter_orders_for_seller( $orders = array() ) {
			$final_orders = array();
			foreach ( $orders as $order_info ) {
				$order_id = empty( $order_info['order_id'] ) ? 0 : intval( $order_info['order_id'] );

				if ( empty( $order_id ) ) {
					continue;
				}

				$wc_order = wc_get_order( $order_id );

				if ( ! $wc_order instanceof \WC_Order ) {
					continue;
				}

				$paid_status = $order_info['action'] ?? 'not_paid';
				$seller_id   = $order_info['seller_id'] ?? 0;

				$order_approval_enabled = get_user_meta( $seller_id, '_wkmp_enable_seller_order_approval', true );
				$total_seller_amount    = $order_info['total_seller_amount'] ?? 0;

				if ( $order_approval_enabled ) {
					if ( 'approved' !== $paid_status ) {
						continue;
					}
				} elseif ( 'paid' === $paid_status || floatval( $total_seller_amount ) <= 0 ) {
					continue;
				}

				$pro_str = '';
				if ( $order_info['product'] ) {
					foreach ( $order_info['product'] as $pro ) {
						$pro_str = $pro_str . $pro['title'] . ' ( #' . $pro['id'] . ')<br>';
					}
				}

				$currency = array( 'currency' => $wc_order->get_currency() );

				$final_orders[] = apply_filters(
					'wkmp_api_get_seller_orders',
					array(
						'ids'           => $order_id,
						'order_id'      => $order_info['order_id'] ?? 0,
						'view'          => wc_get_endpoint_url( get_option( '_wkmp_order_history_endpoint', 'vendor-orders' ), $order_id, wc_get_page_permalink( 'myaccount' ) ),
						'product'       => $pro_str,
						'status'        => $wc_order->get_status(),
						'date'          => wc_format_datetime( $wc_order->get_date_created() ),
						'quantity'      => $order_info['quantity'] ?? 1,
						'product_total' => wc_price( $order_info['product_total'], $currency ),
						'total'         => wc_price( $total_seller_amount, $currency ),
						'shipping'      => wc_price( $order_info['shipping'], $currency ),
					)
				);
			}
			return $final_orders;
		}
	}
}
