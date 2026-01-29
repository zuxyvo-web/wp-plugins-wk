<?php
/**
 * Seller flags.
 *
 * @package Marketplace for WooCommerce
 *
 * @since 5.6.2
 */

namespace WkMarketplacePro\Templates\Admin\Flags;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Helper\Common;

if ( ! class_exists( 'WKMP_Pro_Seller_Flags' ) ) {
	/**
	 * Seller flags.
	 */
	class WKMP_Pro_Seller_Flags {
		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			add_action( 'wkmp_seller_flags_settings_content', array( $this, 'wkmp_seller_flags_tab_content' ) );
			add_action( 'wkmp_seller_withdrawal_settings_content', array( $this, 'wkmp_seller_withdrawal_tab_content' ) );
			add_action( 'wkmp_seller_flags_content', array( $this, 'wkmp_seller_tab_flags_listing' ) );
			add_action( 'wkmp_admin_seller_list_columns', array( $this, 'wkmp_pro_seller_add_flag_column' ) );
			add_action( 'wkmp_admin_seller_list_data', array( $this, 'wkmp_pro_seller_add_flag_count' ) );
			add_action( 'wkmp_admin_seller_product_list_columns', array( $this, 'wkmp_pro_admin_seller_list_add_flag_column' ) );
			add_action( 'wkmp_admin_seller_product_list_data', array( $this, 'wkmp_pro_admin_seller_list_add_flag_count' ) );
			add_action( 'wkmp_seller_withdrawal_content', array( $this, 'wkmp_seller_tab_withdrawal_listing' ) );
		}

		/**
		 * Render seller flags tab content.
		 */
		public function wkmp_seller_flags_tab_content() {
			echo '<div class="wrap" id="wkmp_pro_seller_flags"></div>';
		}

		/**
		 * Render seller withdrawal tab content.
		 */
		public function wkmp_seller_withdrawal_tab_content() {
			echo '<div class="wrap" id="wkmp_pro_seller_withdrawal"></div>';
		}

		/**
		 * Render seller flags tab content.
		 */
		public function wkmp_seller_tab_flags_listing() {
			echo '<div class="wrap" id="wkmp_pro_seller_flag_reports"></div>';
		}

		/**
		 * Render seller flags tab content.
		 */
		public function wkmp_seller_tab_withdrawal_listing() {
			echo '<div class="wrap" id="wkmp_admin_seller_withdrawal_requests"></div>';
		}

		/**
		 * Add flag count column to the seller list.
		 *
		 * @param array $columns Columns.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_add_flag_column( $columns = array() ) {
			return array_slice( $columns, 0, 6 ) + array( 'flag' => esc_html__( 'Flag Count', 'wk-marketplace' ) ) + $columns;
		}

		/**
		 * Add flag count to the seller list.
		 *
		 * @param array $seller_data Seller data.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_add_flag_count( $seller_data = array() ) {
			$flag_helper = Common\WKMP_Pro_Helper_Seller_Flags::get_instance();

			foreach ( $seller_data as $key => $data ) {
				$flag_count = $flag_helper->wkmp_get_flag_reports(
					array(
						'seller_id'  => $data['sid'],
						'fields'     => 'COUNT(id)',
						'single_var' => true,
					)
				);

				$seller_data[ $key ]['flag'] = intval( $flag_count ) < 1 ? $flag_count : '<a href="' . admin_url( 'admin.php?page=wk-marketplace&tab-action=manage&seller-id=' . $data['sid'] . '&tab=flags' ) . '">' . $flag_count . '</a>';
			}

			return $seller_data;
		}

		/**
		 * Add flag count column to the seller list.
		 *
		 * @param array $columns Columns.
		 *
		 * @return array
		 */
		public function wkmp_pro_admin_seller_list_add_flag_column( $columns = array() ) {
			return array_slice( $columns, 0, 6 ) + array( 'flag' => esc_html__( 'Flags', 'wk-marketplace' ) ) + $columns;
		}

		/**
		 * Add flag count to the seller product list.
		 *
		 * @param array $product_data Seller product data.
		 *
		 * @return array
		 */
		public function wkmp_pro_admin_seller_list_add_flag_count( $product_data = array() ) {
			$flag_helper = Common\WKMP_Pro_Helper_Seller_Flags::get_instance();

			foreach ( $product_data as $key => $data ) {
				$flag_count = $flag_helper->wkmp_get_flag_reports(
					array(
						'product_id' => $data['id'],
						'fields'     => 'COUNT(id)',
						'single_var' => true,
					)
				);

				$product_data[ $key ]['flag'] = intval( $flag_count ) < 1 ? $flag_count : '<a href="' . get_edit_post_link( $data['id'] ) . '">' . $flag_count . '</a>';
			}

			return $product_data;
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
	}
}
