<?php
/**
 * Email templates Order processing.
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

$seller_order = wc_get_order( $order_id );
$date_string  = empty( $data['date_string'] ) ? gmdate( 'Y-m-d H:i:s' ) : $data['date_string'];

$first_name = $data['first_name'] ?? '';


$email_message  = '<p>' . esc_html__( 'Hi ', 'wk-marketplace' ) . html_entity_decode( $first_name, ENT_QUOTES, 'UTF-8' ) . ',</p>';
$email_message .= esc_html__( 'Your Order has been received.', 'wk-marketplace' );

$seller_data    = $data['seller_details'] ?? array();
$vendor_details = '';
$seller_email   = $seller_data['seller_email'] ?? '';
$shop_phone     = $seller_data['shop_phone'] ?? '';

if ( ! empty( $seller_email ) ) {
	$vendor_details .= '<div style="text-align:center" class="wkmp-vendor-details">';
	$vendor_details .= '<div class="wkmp-vendor-details-inner">';
	$vendor_details .= '<img width="100px" height="100px" src="' . $seller_data['shop_logo'] . '" />';
	$vendor_details .= '<a target="_blank" href="' . esc_url( $seller_data['shop_url'] ) . '"><h3 style="text-align:center">' . esc_html( $seller_data['shop_name'] ) . '</h3></a>';

	if ( ! empty( $seller_data['full_address'] ) ) {
		$vendor_details .= '<p>' . html_entity_decode( $seller_data['full_address'], ENT_QUOTES, 'UTF-8' ) . '</p>';
	}
	$vendor_details .= '</div></div><hr />';
}

$vendor_footer = '<div style="text-align:center; margin:5px;" class="wkmp-vendor-footer">
					<div class="contact-info">' . esc_html__( 'Questions? Email ', 'wk-marketplace' ) .
					'<a href="mailto:' . esc_attr( $seller_email ) . '">' . $seller_email . '</a> ' . esc_html__( ' or call ', 'wk-marketplace' ) . ' <a href=tel:' . esc_attr( $shop_phone ) . '>' . esc_html( $shop_phone ) . '</a>';

$show_social = $seller_data['show_social'] ?? false;

if ( $show_social ) {
	$vendor_footer .= '<div style="margin:5px;" class="social-icons">';
	$vendor_footer .= $seller_data['socialFB'] ? '<a target="_blank" href="' . esc_url( $seller_data['socialFB'] ) . '"><img src="' . esc_url( $seller_data['fb_url'] ) . '" alt="' . esc_attr__( 'Facebook', 'wk-marketplace' ) . '"></a>' : '';
	$vendor_footer .= $seller_data['socialIN'] ? '<a target="_blank" href="' . esc_url( $seller_data['socialIN'] ) . '"><img src="' . esc_url( $seller_data['in_url'] ) . '" alt="' . esc_attr__( 'Instagram', 'wk-marketplace' ) . '"></a>' : '';
	$vendor_footer .= $seller_data['socialX'] ? '<a target="_blank" href="' . esc_url( $seller_data['socialX'] ) . '"><img src="' . esc_url( $seller_data['x_url'] ) . '" alt="' . esc_attr__( 'X', 'wk-marketplace' ) . '"></a>' : '';
	$vendor_footer .= $seller_data['socialYT'] ? '<a target="_blank" href="' . esc_url( $seller_data['socialYT'] ) . '"><img src="' . esc_url( $seller_data['yt_url'] ) . '" alt="' . esc_attr__( 'YouTube', 'wk-marketplace' ) . '"></a>' : '';
	$vendor_footer .= $seller_data['socialLi'] ? '<a target="_blank" href="' . esc_url( $seller_data['socialLi'] ) . '"><img src="' . esc_url( $seller_data['li_url'] ) . '" alt="' . esc_attr__( 'LinkedIn', 'wk-marketplace' ) . '"></a>' : '';
	$vendor_footer .= '</div>';
}

$vendor_footer .= '</div></div>';

require WKMP_CORE_PLUGIN_FILE . 'woocommerce/templates/emails/wkmp-common-email-data.php';
