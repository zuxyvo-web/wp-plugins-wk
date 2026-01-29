<?php
/**
 * Email templates.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use Automattic\WooCommerce\Utilities\FeaturesUtil;

if ( $data ) {
	$mail_to = empty( $data['mail_to'] ) ? '' : $data['mail_to'];
	$message = empty( $data['message'] ) ? '' : $data['message'];

	$dummy_data = empty( $data['dummy_data'] ) ? array() : $data['dummy_data'];
	$message    = empty( $message ) ? $dummy_data['msg_to_shop_follower'] : $message;

	$email_improvements_enabled = FeaturesUtil::feature_is_enabled( 'email_improvements' );

	do_action( 'woocommerce_email_header', $email_heading, $mail_to );

	echo $email_improvements_enabled ? '<div class="email-introduction">' : '';

	$result = '<p>' . esc_html__( 'Hi', 'wk-marketplace' ) . ',</p>
            <p>' . $message . '</p>';

	echo wp_kses_post( $result );

	echo $email_improvements_enabled ? '</div>' : '';

	/**
	 * Show user-defined additional content - this is set in each email's settings.
	 */
	if ( $additional_content ) {
		echo $email_improvements_enabled ? '<div class="email-additional-content">' : '';
		echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
		echo $email_improvements_enabled ? '</div>' : '';
	}

	do_action( 'woocommerce_email_footer', $mail_to );
}
