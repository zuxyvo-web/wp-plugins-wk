<?php
/**
 * Email templates Product ordered.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$order_id = empty( $data['order_id'] ) ? 0 : intval( $data['order_id'] );

if ( $order_id < 1 ) {
	return false;
}

$email_message         = esc_html__( 'You have received a new order', 'wk-marketplace' );
$hide_customer_details = wc_string_to_bool( get_option( '_wkmp_hide_customer_details', false ) );

if ( $hide_customer_details ) {
	$seller_order = wc_get_order( $order_id );
	$full_name    = ( $seller_order instanceof \WC_Order ) ? $seller_order->get_formatted_billing_full_name() : '';

	$email_message .= esc_html__( '  from ', 'wk-marketplace' ) . '&nbsp;' . $full_name;
}
$email_message .= '.';

require __DIR__ . '/wkmp-common-email-data.php';
