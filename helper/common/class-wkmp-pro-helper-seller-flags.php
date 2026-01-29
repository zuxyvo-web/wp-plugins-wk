<?php
/**
 * Seller Flag Helper
 *
 * @package Marketplace for WooCommerce
 */
namespace WkMarketplacePro\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Pro_Helper_Seller_Flags' ) ) {
	/**
	 * WKMP_Pro_Seller_Flags class.
	 */
	class WKMP_Pro_Helper_Seller_Flags {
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
		 * Updating seller flag reason.
		 *
		 * @param array $data Data.
		 *
		 * @return int|WP_Error
		 */
		public function wkmp_update_seller_flag_reason( $data ) {
			$wpdb_obj = $this->wpdb;

			if ( empty( $data['id'] ) ) {
				$res = $wpdb_obj->insert(
					$wpdb_obj->prefix . 'wkmp_seller_flag_reasons',
					array(
						'status'  => $data['status'],
						'type'    => $data['type'],
						'created' => gmdate( 'Y-m-d H:i:s' ),
						'updated' => gmdate( 'Y-m-d H:i:s' ),
						'reason'  => $data['reason'],
					),
					array( '%d', '%s', '%s', '%s', '%s' )
				);

				if ( is_wp_error( $res ) ) {
					return $wpdb_obj->last_error;
				}
				return $wpdb_obj->insert_id;
			}

			$update_data = array( 'updated' => gmdate( 'Y-m-d H:i:s' ) );
			$format      = array( '%s' );

			if ( isset( $data['status'] ) ) {
				$update_data['status'] = $data['status'];
				$format[]              = '%s';
			}

			if ( isset( $data['reason'] ) ) {
				$update_data['reason'] = $data['reason'];
				$format[]              = '%s';
			}

			$res = $wpdb_obj->update(
				$wpdb_obj->prefix . 'wkmp_seller_flag_reasons',
				$update_data,
				array( 'id' => $data['id'] ),
				$format,
				array( '%d' )
			);

			if ( empty( $res ) ) {
				return $wpdb_obj->last_error;
			}
			return $data['id'];
		}

		/**
		 * Get seller flag reasons.
		 *
		 * @param array $args Filter arguments.
		 *
		 * @return array
		 */
		public function wkmp_get_flag_reasons( $args ) {
			$wpdb_obj = $this->wpdb;

			$flag_type     = $args['flag_type'] ?? '';
			$reason_status = $args['status'] ?? '';
			$fields        = $args['fields'] ?? '*';

			$query = $wpdb_obj->prepare( "SELECT %1s FROM {$wpdb_obj->prefix}wkmp_seller_flag_reasons WHERE 1=1", esc_sql( $fields ) );

			if ( ! empty( $args['id'] ) ) {
				$query .= $wpdb_obj->prepare( ' AND `id` = %d', esc_sql( $args['id'] ) );
			}

			if ( ! empty( $flag_type ) ) {
				$query .= $wpdb_obj->prepare( " AND `type` = '%2s'", esc_sql( $flag_type ) );
			}

			if ( in_array( $reason_status, array( 0, 1 ), true ) ) {
				$query .= $wpdb_obj->prepare( ' AND `status` = %s', esc_sql( $reason_status ) );
			}

			if ( ! empty( $args['single_var'] ) ) {
				return empty( $args['id'] ) ? esc_html__( 'NA', 'wk-marketplace' ) : $wpdb_obj->get_var( $query );
			}

			return $wpdb_obj->get_results( $query, ARRAY_A );
		}

		/**
		 * Delete a seller flag reasons.
		 *
		 * @param int $reason_id Reason identifier.
		 *
		 * @return array
		 */
		public function wkmp_delete_seller_flag_reason( $reason_id ) {
			$wpdb_obj = $this->wpdb;
			return $wpdb_obj->delete( $wpdb_obj->prefix . 'wkmp_seller_flag_reasons', array( 'id' => $reason_id ) );
		}

		/**
		 * Updating seller flag report.
		 *
		 * @param array $data Data.
		 *
		 * @return int|WP_Error
		 */
		public function wkmp_update_seller_flag_report( $data ) {
			$wpdb_obj = $this->wpdb;

			if ( empty( $data['id'] ) ) {
				$res = $wpdb_obj->insert(
					$wpdb_obj->prefix . 'wkmp_seller_flag_reports',
					$data
				);

				if ( empty( $res ) ) {
					return $wpdb_obj->last_error;
				}
				return $wpdb_obj->insert_id;
			}
		}

		/**
		 * Get seller flag reports.
		 *
		 * @param array $args Filter arguments.
		 *
		 * @return array
		 */
		public function wkmp_get_flag_reports( $args = array() ) {
			$wpdb_obj = $this->wpdb;

			$reporter_id = $args['reporter_id'] ?? 0;
			$seller_id   = $args['seller_id'] ?? '';
			$product_id  = $args['product_id'] ?? '';
			$reason_id   = $args['reason_id'] ?? '';
			$fields      = $args['fields'] ?? '*';

			$query = $wpdb_obj->prepare( "SELECT %1s FROM {$wpdb_obj->prefix}wkmp_seller_flag_reports WHERE 1=1", esc_sql( $fields ) );

			if ( ! empty( $reporter_id ) ) {
				$query .= $wpdb_obj->prepare( ' AND `reporter_id` = %d', esc_sql( $reporter_id ) );
			}

			if ( ! empty( $seller_id ) ) {
				$query .= $wpdb_obj->prepare( ' AND `seller_id` = %d', esc_sql( $seller_id ) );
			}

			if ( ! empty( $product_id ) ) {
				$query .= $wpdb_obj->prepare( ' AND `product_id` = %d', esc_sql( $product_id ) );
			}

			if ( ! empty( $reason_id ) ) {
				$query .= $wpdb_obj->prepare( ' AND `reason_id` = %d', esc_sql( $reason_id ) );
			}

			if ( ! empty( $args['single_var'] ) ) {
				return $wpdb_obj->get_var( $query );
			}

			return $wpdb_obj->get_results( $query, ARRAY_A );
		}
	}
}
