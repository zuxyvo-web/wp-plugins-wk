<?php
/**
 * Invoice header.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.
?>
<!DOCTYPE html>
	<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
	<head>
		<title><?php echo wp_sprintf( /* translators: %s: Order Number. */ esc_html__( 'Order Invoice #%s', 'wk-marketplace' ), esc_html( $order_id ) ); ?></title>

		<?php wp_head(); ?>
	</head>
	<body <?php body_class(); ?>>
	<div class="wkmp-invoice-wrapper">
		<button class="wkmp_print_invoice_btn" onclick="javascript:window.print()"><img src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/print_btn.webp' ); ?>"></button>
		<h1><?php echo wp_sprintf( /* translators: %d: Order number. */ esc_html__( 'Invoice Of Order #%d', 'wk-marketplace' ), esc_html( $order_id ) ); ?></h1>
