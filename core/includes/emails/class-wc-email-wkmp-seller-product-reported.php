<?php
/**
 * Seller product reported Email Handler
 *
 * @package Marketplace for WooCommerce
 * @version 5.7.0
 */
namespace WkMarketplace\Includes\Emails;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Helper\Common;

if ( ! trait_exists( 'WC_Email_WKMP_Settings' ) ) {
	require_once __DIR__ . '/trait-wc-email-wkmp-settings.php';
}

if ( ! class_exists( 'WC_Email_WKMP_Seller_Product_Reported' ) ) {
	/**
	 * Class WC_Email_WKMP_Seller_Product_Reported
	 *
	 * @package WkMarketplace\Includes\Emails
	 */
	class WC_Email_WKMP_Seller_Product_Reported extends \WC_Email {
		use WC_Email_WKMP_Settings;

		/**
		 * Constructor of the class.
		 *
		 * WC_Email_WKMP_Seller_Product_Reported constructor.
		 */
		public function __construct() {
			$this->id          = 'wkmp_seller_product_reported';
			$this->title       = esc_html__( 'Vendor or its Product Reported', 'wk-marketplace' );
			$this->description = esc_html__( 'Email will be sent to admin when a seller or its product is reported by an user.', 'wk-marketplace' );

			$this->template_html  = 'emails/wkmp-seller-product-reported.php';
			$this->template_plain = 'emails/plain/wkmp-seller-product-reported.php';
			$this->template_base  = WKMP_CORE_PLUGIN_FILE . 'woocommerce/templates/';

			// Call parent constructor.
			parent::__construct();

			add_action( 'wkmp_seller_product_reported_notification', array( $this, 'trigger' ) );
			add_filter( 'woocommerce_prepare_email_for_preview', array( $this, 'wkmp_set_test_mail_template_data' ) );

			// Other settings.
			$this->recipient = $this->get_option( 'recipient', get_option( 'admin_email', false ) );
		}

		/**
		 * Trigger.
		 *
		 * @param array $info Info.
		 */
		public function trigger( $info ) {
			global $wkmarketplace;

			$this->setup_locale();

			$info            = is_array( $info ) ? $info : array();
			$this->recipient = get_option( 'admin_email', false );
			$mail_to         = empty( $this->get_recipient() ) ? get_option( 'admin_email', false ) : $this->get_recipient();

			$reporter_id    = $info['reporter_id'] ?? '';
			$reporter_name  = $info['reporter_name'] ?? '';
			$reporter_email = $info['reporter_email'] ?? '';
			$seller_id      = $info['seller_id'] ?? '';
			$product_id     = $info['product_id'] ?? '';
			$reason_id      = $info['reason_id'] ?? '';

			if ( ! empty( $reporter_id ) ) {
				$reporter_name  = $wkmarketplace->wkmp_get_user_display_name( $reporter_id );
				$reporter_email = get_user_by( 'ID', $reporter_id )->user_email;
				$reporter_name  = '<a target="_blank" href="' . get_edit_user_link( $reporter_id ) . '">' . $reporter_name . '</a>';
			}

			if ( ! empty( $product_id ) ) {
				$product_link         = '<a target="_blank" href="' . get_edit_post_link( $product_id ) . '">' . get_the_title( $product_id ) . '</a>';
				$info['product_link'] = $product_link;
			}

			if ( ! empty( $reason_id ) ) {
				$flag_helper    = Common\WKMP_Pro_Helper_Seller_Flags::get_instance();
				$info['reason'] = $flag_helper->wkmp_get_flag_reasons(
					array(
						'id'         => $reason_id,
						'fields'     => 'reason',
						'single_var' => true,
					)
				);
			}

			$wkmarketplace->wkmp_get_seller_store_url( $seller_id, '', 'shop_name' );

			$info['flags_link']     = '<a href="' . admin_url( 'admin.php/?page=wk-marketplace&tab-action=manage&seller-id=' . $seller_id . '&tab=flags' ) . '">' . esc_html__( 'Flags', 'wk-marketplace' ) . '</a>';
			$info['seller_list']    = '<a href="' . admin_url( 'admin.php/?page=wk-marketplace' ) . '">' . esc_html__( 'Vendor List', 'wk-marketplace' ) . '</a>';
			$info['reporter_user']  = $reporter_name;
			$info['reporter_email'] = '<a href="mailto:' . esc_attr( $reporter_email ) . '">' . esc_html( $reporter_email ) . '</a>';
			$info['seller']         = '<a target="_blank" href="' . $wkmarketplace->wkmp_get_seller_store_url( $seller_id ) . '">' . $wkmarketplace->wkmp_get_user_display_name( $seller_id, '', 'shop_name' ) . '</a>';
			$info['mail_to']        = $mail_to;
			$info['mail_data']      = $this->wkmp_get_common_mail_data();

			$this->data = $info;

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
			return __( 'Flag Reported', 'wk-marketplace' );
		}

		/**
		 * Default Additional content.
		 */
		public function get_default_subject() {
			return __( 'A seller or its product on {site_title} has been reported.', 'wk-marketplace' );
		}
	}
}
