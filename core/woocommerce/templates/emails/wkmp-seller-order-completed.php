<?php
/**
 * Email templates Order Completed.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$email_message         = esc_html__( 'We have completed your order.', 'wk-marketplace' );
$hide_customer_details = wc_string_to_bool( get_option( '_wkmp_hide_customer_details', false ) );

require __DIR__ . '/wkmp-common-email-data.php';
