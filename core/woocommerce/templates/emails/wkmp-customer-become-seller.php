<?php
/**
 * Email templates.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use Automattic\WooCommerce\Utilities\FeaturesUtil;

$mail_to      = empty( $data['mail_to'] ) ? get_option( 'admin_email', false ) : $data['mail_to'];
$seller_login = empty( $data['user_login'] ) ? '' : $data['user_login'];
$auto_approve = empty( $data['auto_approve'] ) ? '' : $data['auto_approve'];
$shop_name    = empty( $data['shop_name'] ) ? '' : $data['shop_name'];
$shop_url     = empty( $data['shop_url'] ) ? '' : $data['shop_url'];
$shop_phone   = empty( $data['shop_phone'] ) ? '' : $data['shop_phone'];
$mail_data    = empty( $data['mail_data'] ) ? array() : $data['mail_data'];

if ( empty( $mail_data ) ) {
	$mail_data = $data['dummy_data'] ?? array();
}

$welcome = sprintf( html_entity_decode( esc_html__( 'Thank you for showing your interest to become a seller on ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . get_option( 'blogname' ) . '!' ) . "\r\n\n";
$welcome = $auto_approve ? sprintf( html_entity_decode( esc_html__( 'Congratulations!! Now you are a seller on ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . get_option( 'blogname' ) . '!' ) . "\r\n\n" : $welcome;

$shop_name  = html_entity_decode( esc_html__( 'Your store name is: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $shop_name . "\n\n\r\n\r\n\n\n";
$shop_url   = html_entity_decode( esc_html__( 'Your store URL is: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $shop_url . "\n\n\r\n\r\n\n\n";
$shop_phone = html_entity_decode( esc_html__( 'Your contact is: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $shop_phone . "\n\n\r\n\r\n\n\n";

$msg = html_entity_decode( esc_html__( 'Your request is under process, you will get notified in next email once it is approved.', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . "\n\n\r\n\r\n\n\n";
$msg = $auto_approve ? html_entity_decode( esc_html__( 'You can add your products and continue selling.', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . "\n\n\r\n\r\n\n\n" : $msg;

$admin = get_option( 'admin_email' );

$email_improvements_enabled = FeaturesUtil::feature_is_enabled( 'email_improvements' );

do_action( 'woocommerce_email_header', $email_heading, $mail_to );

echo $email_improvements_enabled ? '<div class="email-introduction">' : '';

$result = '<p>' . ( $mail_data['hi_msg'] ?? '' ) . $seller_login . ',</p>
			<p> <strong>' . $welcome . '</strong><p>
			<p>' . $shop_name . '</p>
			<p>' . $shop_url . '</p>
			<p>' . $shop_phone . '</p>
			<p>' . $msg . '</p>
			<p><a target="_blank" href="' . esc_url( $mail_data['seller_url'] ?? '' ) . '">' . ( $mail_data['click_text'] ?? '' ) . '</a>' . ( $mail_data['profile_msg'] ?? '' ) . '</p>
			<p>' . ( $mail_data['reference_msg'] ?? '' ) . ' :-</p>
			<p><a href="mailto:' . $admin . '">' . $admin . '</a></p>';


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
