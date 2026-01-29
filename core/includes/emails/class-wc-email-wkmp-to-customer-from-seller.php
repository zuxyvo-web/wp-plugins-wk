<?php
/**
 * Mail to customer from seller on new order.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 6.2.0
 */

namespace WkMarketplace\Includes\Emails;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! trait_exists( 'WC_Email_WKMP_Settings' ) ) {
	require_once __DIR__ . '/trait-wc-email-wkmp-settings.php';
}

if ( ! class_exists( 'WC_Email_WKMP_To_Customer_From_Seller' ) ) {
	/**
	 * Class WC_Email_WKMP_To_Customer_From_Seller
	 *
	 * @package WkMarketplace\Includes\Emails
	 */
	class WC_Email_WKMP_To_Customer_From_Seller extends \WC_Email {
		use WC_Email_WKMP_Settings;

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			$this->id             = 'wkmp_to_customer_from_seller';
			$this->title          = esc_html__( 'Customer Order From Vendor', 'wk-marketplace' );
			$this->description    = esc_html__( 'This is an order notification to customer sent on behalf of Vendor.', 'wk-marketplace' );
			$this->customer_email = true;

			$this->wkmp_default_email_place_holder();

			$this->template_html = 'emails/wkmp-to-customer-from-seller.php';
			$this->template_base = WKMP_CORE_PLUGIN_FILE . 'woocommerce/templates/';

			add_action( 'wkmp_to_customer_from_seller_notification', array( $this, 'trigger' ), 10, 4 );
			add_filter( 'woocommerce_email_preview_dummy_order', array( $this, 'wkmp_set_test_mail_template_order_data' ) );

			// Call parent constructor.
			parent::__construct();

			// Other settings.
			$this->recipient = $this->get_option( 'recipient', false );
		}

		/**
		 * Trigger.
		 *
		 * @param int    $order_id Order id.
		 * @param array  $items Items.
		 * @param string $seller_email Seller Email.
		 * @param string $customer_email Customer Email.
		 */
		public function trigger( $order_id, $items, $seller_email, $customer_email ) {
			global $wkmarketplace;

			$this->setup_locale();
			$this->wkmp_set_placeholder_value( $order_id );

			$this->recipient = empty( $customer_email ) ? $this->recipient : $customer_email;
			$mail_to         = empty( $this->get_recipient() ) ? $seller_email : $this->get_recipient();

			$seller_user    = get_user_by( 'email', $seller_email );
			$seller_details = array();

			if ( $seller_user instanceof \WP_User ) {
				$seller_info = $wkmarketplace->wkmp_get_seller_info( $seller_user->ID );

				$show_address = 'yes' === get_option( '_wkmp_is_seller_address_visible', 'no' );
				$show_email   = 'yes' === get_option( '_wkmp_is_seller_email_visible', 'no' );
				$show_phone   = 'yes' === get_option( '_wkmp_is_seller_contact_visible', 'no' );
				$show_social  = 'yes' === get_option( '_wkmp_is_seller_social_links_visible', 'no' );

				$seller_details['shop_name']    = $wkmarketplace->wkmp_get_user_display_name( $seller_user->ID, $seller_user, 'shop_name' );
				$seller_details['shop_logo']    = $seller_info->shop_logo;
				$seller_details['seller_email'] = $show_email ? $seller_email : '';
				$seller_details['shop_phone']   = $show_phone ? $seller_info->billing_phone : '';
				$seller_details['show_social']  = $show_social;

				if ( $show_social ) {
					$seller_details['socialFB'] = $show_social ? $seller_info->social_facebook : '';
					$seller_details['socialIN'] = $show_social ? $seller_info->social_instagram : '';
					$seller_details['socialX']  = $show_social ? $seller_info->social_twitter : '';
					$seller_details['socialLi'] = $show_social ? $seller_info->social_linkedin : '';
					$seller_details['socialYT'] = $show_social ? $seller_info->social_youtube : '';

					$seller_details['fb_url'] = WKMP_PLUGIN_URL . 'assets/images/fb.png';
					$seller_details['in_url'] = WKMP_PLUGIN_URL . 'assets/images/insta.png';
					$seller_details['x_url']  = WKMP_PLUGIN_URL . 'assets/images/x.png';
					$seller_details['yt_url'] = WKMP_PLUGIN_URL . 'assets/images/youtube.png';
					$seller_details['li_url'] = WKMP_PLUGIN_URL . 'assets/images/linkedin.png';
				}

				$seller_details['shop_url']     = $wkmarketplace->wkmp_get_seller_store_url( $seller_user->ID );
				$seller_details['full_address'] = $show_address ? $wkmarketplace->wkmp_get_seller_shop_full_address( $seller_user->ID, $seller_info ) : '';
			}

			$wc_order = wc_get_order( $order_id );

			$first_name = $wc_order->get_billing_first_name();

			$this->data = array(
				'order_id'         => $order_id,
				'seller_details'   => $seller_details,
				'customer_email'   => $customer_email,
				'first_name'       => $first_name,
				'recipient'        => $this->get_recipient(),
				'mail_to'          => $mail_to,
				'product_details'  => $this->wkmp_get_email_product_details( $items ),
				'date_string'      => $this->wkmp_get_email_date_string( $order_id ),
				'commission_data'  => $this->wkmp_get_email_commission_data( $seller_email, $order_id ),
				'common_functions' => $this->get_common_functions_object(),
			);

			if ( $this->is_enabled() && $mail_to ) {
				$this->send( $mail_to, $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
			}

			$this->restore_locale();
		}

		/**
		 * Get email heading.
		 *
		 * @since  3.1.0
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Thank you for your order: #{order_number}.', 'wk-marketplace' );
		}

		/**
		 * Default Additional content.
		 */
		public function get_default_subject() {
			return __( '[{site_title}]: Your order #{order_number} has been received.', 'wk-marketplace' );
		}
	}
}
