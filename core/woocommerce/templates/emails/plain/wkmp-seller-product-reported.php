<?php
/**
 * Email templates.
 *
 * @package Marketplace for WooCommerce
 * @version 5.7.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$message         = esc_html__( 'Kindly check, a new flag has been reported. Find the details blow.', 'wk-marketplace' ) . "\n\n\r\n\r\n\n\n";
$reporter        = esc_html__( 'Reporter User: ', 'wk-marketplace' ) . mb_convert_encoding( $data['reporter_user'], 'UTF-8' );
$reporter_email  = esc_html__( 'Reporter Email: ', 'wk-marketplace' ) . mb_convert_encoding( $data['reporter_email'], 'UTF-8' );
$seller          = esc_html__( 'Vendor: ', 'wk-marketplace' ) . mb_convert_encoding( $data['seller'], 'UTF-8' );
$reported_at     = esc_html__( 'Reported time: ', 'wk-marketplace' ) . mb_convert_encoding( $data['reported_at'], 'UTF-8' );
$reason_reported = esc_html__( 'Reported Reason: ', 'wk-marketplace' ) . mb_convert_encoding( $data['reason'], 'UTF-8' );
$all_flags       = esc_html__( 'See all the flags reported to this seller: ', 'wk-marketplace' ) . mb_convert_encoding( $data['flags_link'], 'UTF-8' );

$reported_product = '';

if ( ! empty( $data['product_link'] ) ) {
	$reported_product = esc_html__( 'Reported time: ', 'wk-marketplace' ) . mb_convert_encoding( $data['product_link'], 'UTF-8' );
}

$footer_text = apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) );

echo '= ' . wp_kses_post( mb_convert_encoding( $email_heading, 'UTF-8' ) ) . " =\n\n";
esc_html_e( 'Hi,', 'wk-marketplace' ) . "\n\n";

echo wp_kses_post( mb_convert_encoding( $message, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $reporter, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $reporter_email, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $seller, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $reported_product, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $reported_at, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $reason_reported, 'UTF-8' ) ) . "\n";
echo wp_kses_post( mb_convert_encoding( $all_flags, 'UTF-8' ) ) . "\n";

echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

echo wp_kses_post( mb_convert_encoding( $footer_text, 'UTF-8' ) );
