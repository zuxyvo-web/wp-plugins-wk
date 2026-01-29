<?php
/**
 * Vendor Invoices Helper.
 *
 * @package Marketplace for WooCommerce
 */

namespace WkMarketplace\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_Vendor_Invoices_Helper' ) ) {
	/**
	 * Vendor Invoices Helper.
	 */
	class WKMP_Vendor_Invoices_Helper {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class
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
		 * Get invoices.
		 *
		 * @param object $order Order Object.
		 * @param int    $seller_id Seller id.
		 *
		 * @return array $invoices
		 */
		public function wkmp_get_invoices_from_order( $order, $seller_id = 0 ) {
			$invoices    = array();
			$attachments = $order->get_meta( '_wkmpsi_attachments', true );

			if ( empty( $attachments ) ) {
				return $invoices;
			}

			array_multisort( array_column( $attachments, 'seller_id' ), SORT_ASC, $attachments );

			if ( $seller_id ) {
				$attachments = array_filter(
					$attachments,
					function ( $item ) use ( $seller_id ) {
						return isset( $item['seller_id'] ) && (int) $item['seller_id'] === (int) $seller_id;
					}
				);
				$attachments = array_values( $attachments );
			}

			foreach ( $attachments as $value ) {
				$shop_name = get_user_meta( $value['seller_id'], 'shop_name', true );
				$shop_name = ! empty( $shop_name ) ? $shop_name : get_bloginfo( 'name' );
				$file      = WKMP_UPLOAD_PATH . $order->get_id() . '/' . $value['file_name'];

				$file_path = '';
				if ( file_exists( $file ) ) {
					$uploads   = wp_upload_dir();
					$file_path = $uploads['baseurl'] . '/wkmp_uploads/' . $order->get_id() . '/' . $value['file_name'];
				}

				$invoices[] = array(
					'order_id'     => $order->get_id(),
					'seller_id'    => $value['seller_id'],
					'shop_name'    => $shop_name,
					'invoice_name' => $value['invoice_name'],
					'file_path'    => $file_path,
				);
			}

			return $invoices;
		}

		/**
		 * Get sellers from order.
		 *
		 * @param object $order Order Object.
		 *
		 * @return array $sellers
		 */
		public function wkmp_get_vendors_from_order( $order ) {
			$sellers = array();
			$items   = $order->get_items();
			foreach ( $items as $item ) {
				$sold_by = $item->get_meta( 'Sold By', true );
				if ( ! empty( $sold_by ) ) {
					$arr = explode( '=', $sold_by );
					$id  = ( count( $arr ) > 1 ) ? intval( $arr[1] ) : 1;

					if ( ! array_key_exists( $id, $sellers ) ) {
						$shop_name      = get_user_meta( $id, 'shop_name', true );
						$shop_name      = empty( $shop_name ) ? get_bloginfo( 'name' ) : $shop_name;
						$sellers[ $id ] = $shop_name;
					}
				}
			}
			return $sellers;
		}
	}
}
