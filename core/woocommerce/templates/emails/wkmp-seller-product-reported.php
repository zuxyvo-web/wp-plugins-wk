<?php
/**
 * Email templates.
 *
 * @package Marketplace for WooCommerce
 * @version 5.7.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$mail_to   = empty( $data['mail_to'] ) ? get_option( 'admin_email', false ) : $data['mail_to'];
$mail_data = empty( $data['mail_data'] ) ? array() : $data['mail_data'];

if ( empty( $mail_data ) ) {
	$mail_data = $data['dummy_data'] ?? array();
}

$message = wp_sprintf( html_entity_decode( esc_html__( 'Kindly check, a new flag has been reported. Find the details blow.', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) ) . "\r\n\n";

$reporter        = html_entity_decode( esc_html__( 'Reported By: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['reporter_user'] . "\n\n\r\n\r\n\n\n";
$reporter_email  = html_entity_decode( esc_html__( 'Reporter Email: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['reporter_email'] . "\n\n\r\n\r\n\n\n";
$seller          = html_entity_decode( esc_html__( 'Vendor: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['seller'] . "\n\n\r\n\r\n\n\n";
$reported_at     = html_entity_decode( esc_html__( 'Reported time: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['reported_at'] . "\n\n\r\n\r\n\n\n";
$reason_reported = html_entity_decode( esc_html__( 'Reported Reason: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['reason'] . "\n\n\r\n\r\n\n\n";
$all_flags       = html_entity_decode( esc_html__( 'See all the flags reported to this seller: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['flags_link'] . "\n\n\r\n\r\n\n\n";
$seller_action   = html_entity_decode( esc_html__( 'Visit seller list to take action like disapprove or deleting this reported seller.: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['seller_list'] . "\n\n\r\n\r\n\n\n";

$reported_product = '';

if ( ! empty( $data['product_link'] ) ) {
	$reported_product = html_entity_decode( esc_html__( 'Reported Product: ', 'wk-marketplace' ), ENT_QUOTES, 'UTF-8' ) . $data['product_link'] . "\n\n\r\n\r\n\n\n";
}

do_action( 'woocommerce_email_header', $email_heading, $mail_to );

$result = '<p>' . $mail_data['hi_msg'] . ',</p>
			<p> <strong>' . $message . '</strong><p>
			<p>' . $reporter . '</p>
			<p>' . $reporter_email . '</p>
			<p>' . $seller . '</p>
			<p>' . $reported_product . '</p>
			<p>' . $reported_at . '</p>
			<p>' . $reason_reported . '</p>
			<p>' . $all_flags . '</p>
			<p>' . $seller_action . '</p>';

if ( ! empty( $additional_content ) ) {
	$result .= ' <p> ' . html_entity_decode( $additional_content, ENT_QUOTES, 'UTF - 8' ) . ' </p> ';
}

echo wp_kses_post( $result );

do_action( 'woocommerce_email_footer', $mail_to );
