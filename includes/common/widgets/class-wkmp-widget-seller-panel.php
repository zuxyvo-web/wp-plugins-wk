<?php
/**
 * Marketplace email class.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Helper\Admin as AdminHelper;

if ( ! class_exists( 'WKMP_Widget_Seller_Panel' ) ) {
	/**
	 * Class WKMP_Widget_Seller_Panel
	 */
	class WKMP_Widget_Seller_Panel extends WP_Widget {
		/**
		 * WKMP_Widget_Seller_Panel constructor.
		 */
		public function __construct() {
			parent::__construct(
				'mp_marketplace-widget',
				esc_html__( 'Display vendor panel.', 'wk-marketplace' ),
				array(
					'classname'   => 'mp_marketplace',
					'description' => esc_html__( 'Marketplace Vendor Panel.', 'wk-marketplace' ),
				)
			);
		}

		/**
		 * Widget data.
		 *
		 * @param array $args args.
		 * @param array $instance instance.
		 */
		public function widget( $args, $instance ) {
			global $wkmarketplace;

			$seller_db_obj = AdminHelper\WKMP_Seller_Data::get_instance();
			$user_id       = get_current_user_id();

			$seller_ids = $seller_db_obj->wkmp_get_sellers(
				array(
					'fields'     => 'DISTINCT mp.user_id',
					'role'       => 'seller',
					'seller_id'  => $user_id,
					'single_col' => true,
				)
			);

			$seller_id = ( is_iterable( $seller_ids ) && 1 === count( $seller_ids ) ) ? $seller_ids[0] : 0;

			if ( $seller_id > 0 ) {
				$page_name = $wkmarketplace->seller_page_slug;

				$hide_from_sellers = get_option( '_wkmp_pro_hide_news_from_sellers', array() );
				$hide_from_sellers = empty( $hide_from_sellers ) ? array() : $hide_from_sellers;

				echo '<div class="wkmp_seller"><h2>' . esc_html__( 'Dashboard', 'wk-marketplace' );
				echo '</a></h2>';
				echo '<ul class="wkmp_sellermenu">';

				echo '<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_profile_endpoint', 'vendor-profile' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'My Profile', 'wk-marketplace' );
				echo '</a></li>
  					  <li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_add_product_endpoint', 'vendor-add-product' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Add Product', 'wk-marketplace' );
				echo '</a></li>
  							<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_product_list_endpoint', 'vendor-products' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Product List', 'wk-marketplace' );
				echo '</a></li>
  							<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_order_history_endpoint', 'vendors-orders' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Order History', 'wk-marketplace' );
				echo '</a></li>
  							<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Manage Shipping', 'wk-marketplace' );

				echo '</a></li>';

				if ( ! in_array( $seller_id, $hide_from_sellers, true ) ) {
					echo '<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_admin_news_endpoint', 'admin-news' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
					esc_html_e( 'Admin News', 'wk-marketplace' );
					echo '</a></li>';
				}

				do_action( 'marketplace_list_seller_option', $page_name );

				echo '<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_shop_follower_endpoint', 'vendor-shop-followers' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Shop Followers', 'wk-marketplace' );
				echo '</a></li>
  							<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_dashboard_endpoint', 'vendor-dashboard' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Dashboard', 'wk-marketplace' );
				echo '</a></li>';
				echo '<li class="wkmp-selleritem"><a href="' . esc_url( wc_get_endpoint_url( get_option( '_wkmp_asktoadmin_endpoint', 'vendor-asktoadmin' ), '', wc_get_page_permalink( 'myaccount' ) ) ) . '">';
				esc_html_e( 'Ask To Admin', 'wk-marketplace' );
				echo '</a></li></ul></div>';
			}

			if ( $user_id > 0 && $seller_id < 1 ) {
				$become_title = get_option( '_wkmp_become_seller_endpoint_name', esc_html__( 'Become a Vendor', 'wk-marketplace' ) );
				?>
				<div class="wkmp_seller">
					<h2><?php esc_html_e( 'Buyer Menu', 'wk-marketplace' ); ?></h2>
					<ul class="wkmp_sellermenu">
						<li class="wkmp-selleritem">
							<a href="<?php echo esc_url( wc_get_endpoint_url( get_option( '_wkmp_profile_endpoint', 'vendor-profile' ), '', wc_get_page_permalink( 'myaccount' ) ) ); ?>"><?php esc_html_e( 'My Profile', 'wk-marketplace' ); ?></a>
						</li>
						<li class="wkmp-selleritem">
							<a href="<?php echo esc_url( get_permalink( get_option( 'wkmp_seller_central_page_id', 0 ) ) ); ?>"><?php echo esc_html( $become_title ); ?></a>
						</li>
					</ul>
				</div>
				<?php
			}
		}
	}
}
