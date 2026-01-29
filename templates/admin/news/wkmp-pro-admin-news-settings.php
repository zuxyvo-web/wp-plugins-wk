<?php
/**
 * Seller product at front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.6.1
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

settings_errors();

$selected_sellers = (array) get_option( '_wkmp_pro_hide_news_from_sellers', array() );
$selected_sellers = array_map( 'intval', $selected_sellers );

$show_from   = get_option( '_wkmp_pro_show_news_from_date', 30 );
$custom_date = in_array( intval( $show_from ), array( 7, 30, 90, 180, 365 ), true ) ? false : $show_from;

$fields = array(
	'_wkmp_pro_hide_news_from_sellers'     => array(
		'type'        => 'multi-select',
		'options'     => $seller_options,
		'label'       => esc_html__( 'Hide News from Vendors', 'wk-marketplace' ),
		'description' => esc_html__( 'Selected vendors will not see the news sections.', 'wk-marketplace' ),
		'value'       => $selected_sellers,
	),
	'_wkmp_pro_show_news_from_date'        => array(
		'type'        => 'select',
		'options'     => array(
			7            => esc_html__( 'From last 7 days', 'wk-marketplace' ),
			30           => esc_html__( 'From last 30 days', 'wk-marketplace' ),
			90           => esc_html__( 'From last 3 months', 'wk-marketplace' ),
			180          => esc_html__( 'From last 6 months', 'wk-marketplace' ),
			365          => esc_html__( 'From last 1 year', 'wk-marketplace' ),
			$custom_date => esc_html__( 'From a custom date', 'wk-marketplace' ),
		),
		'label'       => esc_html__( 'Show news to Vendors', 'wk-marketplace' ),
		'description' => esc_html__( 'Select the period, the seller can see the news from.', 'wk-marketplace' ),
		'value'       => $show_from,
		'default'     => 30,
	),
	'_wkmp_pro_show_news_from_custom_date' => array(
		'type'        => 'date',
		'label'       => esc_html__( 'Select the custom date', 'wk-marketplace' ),
		'show_ui'     => ! empty( $custom_date ),
		'description' => esc_html__( 'All the news after this date will be shown on seller dashboard.', 'wk-marketplace' ),
		'row_class'   => 'wkmp-pro-show-news-from-custom-date',
		'value'       => $show_from,
	),
);
?>
<form method="post" action="options.php">
	<?php
	settings_fields( 'wkmp-pro-admin-news-group' );

	$form_fields = apply_filters( 'wkmp_pro_admin_news_settings', array( 'entry' => array( 'fields' => $fields ) ) );

	$form_helper->wkmp_form_field_builder( $form_fields );

	submit_button( esc_html__( 'Save Changes', 'wk-marketplace' ), 'primary' );
	?>
</form>
<hr/>

