<?php
/**
 * Marketplace Admin Endpoints Settings Template.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$seller_dashboard      = in_array( 'vendor-dashboard', $wc_endpoints, true ) ? esc_attr( 'wkmp-dashboard' ) : esc_attr( 'vendor-dashboard' );
$seller_products       = in_array( 'vendor-products', $wc_endpoints, true ) ? esc_attr( 'wkmp-products' ) : esc_attr( 'vendor-products' );
$seller_add_product    = in_array( 'vendor-add-product', $wc_endpoints, true ) ? esc_attr( 'wkmp-add-product' ) : esc_attr( 'vendor-add-product' );
$seller_edit_product   = in_array( 'vendor-edit-product', $wc_endpoints, true ) ? esc_attr( 'wkmp-edit-product' ) : esc_attr( 'vendor-edit-product' );
$seller_orders         = in_array( 'vendor-orders', $wc_endpoints, true ) ? esc_attr( 'wkmp-orders' ) : esc_attr( 'vendor-orders' );
$seller_transactions   = in_array( 'vendor-transactions', $wc_endpoints, true ) ? esc_attr( 'wkmp-transactions' ) : esc_attr( 'vendor-transactions' );
$seller_withdrawal     = in_array( 'vendor-withdrawal', $wc_endpoints, true ) ? esc_attr( 'wkmp-withdrawal' ) : esc_attr( 'vendor-withdrawal' );
$seller_profile        = in_array( 'vendor-profile', $wc_endpoints, true ) ? esc_attr( 'wkmp-profile' ) : esc_attr( 'vendor-profile' );
$seller_notifications  = in_array( 'vendor-notifications', $wc_endpoints, true ) ? esc_attr( 'wkmp-notifications' ) : esc_attr( 'vendor-notifications' );
$seller_shop_followers = in_array( 'vendor-shop-followers', $wc_endpoints, true ) ? esc_attr( 'wkmp-shop-followers' ) : esc_attr( 'vendor-shop-followers' );
$seller_ask_to_admin   = in_array( 'vendor-asktoadmin', $wc_endpoints, true ) ? esc_attr( 'wkmp-asktoadmin' ) : esc_attr( 'vendor-asktoadmin' );
$seller_all_products   = in_array( 'vendor-all-products', $wc_endpoints, true ) ? esc_attr( 'wkmp-all-products' ) : esc_attr( 'vendor-all-products' );
$seller_store          = in_array( 'vendor-store', $wc_endpoints, true ) ? esc_attr( 'wkmp-store' ) : esc_attr( 'vendor-store' );
$feedbacks             = in_array( 'vendor-feedbacks', $wc_endpoints, true ) ? esc_attr( 'wkmp-feedbacks' ) : esc_attr( 'vendor-feedbacks' );
$add_feedback          = in_array( 'add-feedback', $wc_endpoints, true ) ? esc_attr( 'wkmp-add-feedback' ) : esc_attr( 'add-feedback' );
$favorite_seller       = in_array( 'favorite-vendors', $wc_endpoints, true ) ? esc_attr( 'wkmp-favorite-vendors' ) : esc_attr( 'favorite-vendors' );

$endpoints_array = apply_filters(
	'wkmp_endpoint_settings_array',
	array(
		'_wkmp_dashboard_endpoint'       => array(
			'slug'  => $seller_dashboard,
			'title' => esc_html__( 'Vendor Dashboard', 'wk-marketplace' ),
		),
		'_wkmp_product_list_endpoint'    => array(
			'slug'  => $seller_products,
			'title' => esc_html__( 'Products List', 'wk-marketplace' ),
		),
		'_wkmp_add_product_endpoint'     => array(
			'slug'  => $seller_add_product,
			'title' => esc_html__( 'Add Product', 'wk-marketplace' ),
		),
		'_wkmp_edit_product_endpoint'    => array(
			'slug'  => $seller_edit_product,
			'title' => esc_html__( 'Edit Product', 'wk-marketplace' ),
		),
		'_wkmp_order_history_endpoint'   => array(
			'slug'  => $seller_orders,
			'title' => esc_html__( 'Orders History', 'wk-marketplace' ),
		),
		'_wkmp_transaction_endpoint'     => array(
			'slug'  => $seller_transactions,
			'title' => esc_html__( 'Transactions', 'wk-marketplace' ),
		),
		'_wkmp_withdrawal_endpoint'      => array(
			'slug'  => $seller_withdrawal,
			'title' => esc_html__( 'Withdrawal', 'wk-marketplace' ),
		),
		'_wkmp_profile_endpoint'         => array(
			'slug'  => $seller_profile,
			'title' => esc_html__( 'My Profile', 'wk-marketplace' ),
		),
		'_wkmp_notification_endpoint'    => array(
			'slug'  => $seller_notifications,
			'title' => esc_html__( 'Notifications', 'wk-marketplace' ),
		),
		'_wkmp_shop_follower_endpoint'   => array(
			'slug'  => $seller_shop_followers,
			'title' => esc_html__( 'Shop Followers', 'wk-marketplace' ),
		),
		'_wkmp_asktoadmin_endpoint'      => array(
			'slug'  => $seller_ask_to_admin,
			'title' => esc_html__( 'Ask Admin', 'wk-marketplace' ),
		),
		'_wkmp_seller_product_endpoint'  => array(
			'slug'  => $seller_all_products,
			'title' => esc_html__( 'Products from Vendor', 'wk-marketplace' ),
		),
		'_wkmp_store_endpoint'           => array(
			'slug'  => $seller_store,
			'title' => esc_html__( 'Vendors Store', 'wk-marketplace' ),
		),
		'_wkmp_feedbacks_endpoint'       => array(
			'slug'  => $feedbacks,
			'title' => esc_html__( 'Feedbacks', 'wk-marketplace' ),
		),
		'_wkmp_add_feedback_endpoint'    => array(
			'slug'  => $add_feedback,
			'title' => esc_html__( 'Add Feedback', 'wk-marketplace' ),
		),
		'_wkmp_favorite_seller_endpoint' => array(
			'slug'  => $favorite_seller,
			'title' => esc_html__( 'Favorite Vendors', 'wk-marketplace' ),
		),
	)
);

settings_errors();
?>
<p><?php esc_html_e( 'Endpoints are appended to your page URLs to handle specific actions on the WooCommerce pages. They should be unique. To avoid any collision, we recommend you to use prefix: ', 'wk-marketplace' ); ?><strong><?php echo esc_html( '"vendor-"' ); ?></strong></p>
<p><?php esc_html_e( 'Already registered WooCommerce endpoints: ', 'wk-marketplace' ); ?><strong><?php echo wp_kses_post( implode( ', ', $wc_endpoints ) ); ?></strong></p>

<form method="post" action="options.php" id="wkmp-endpoint-form">
	<?php
	settings_fields( 'wkmp-endpoint-settings-group' );

	foreach ( $endpoints_array as $endpoint_name => $value ) {
		?>
		<fieldset class="mp-fieldset">
			<legend><?php echo esc_html( wc_strtoupper( $value['title'] ) ); ?></legend>
			<table class="form-table">
				<tbody>
				<tr valign="top">
					<th scope="row">
						<label for=""><?php esc_html_e( 'Endpoint', 'wk-marketplace' ); ?></label>
					</th>
					<td class="forminp">
						<?php
						echo wp_kses(
							wc_help_tip( /* translators: %s: Endpoint name. */ sprintf( esc_html__( 'Endpoint for "My Account → %s" page.', 'wk-marketplace' ), esc_html( $value['title'] ) ) ),
							array(
								'span' => array(
									'tabindex'   => array(),
									'aria-label' => array(),
									'data-tip'   => array(),
									'class'      => array(),
								),
							)
						);
						?>
						<input type="text" etype="endpoint" class="regular-text mp-endpoints-text" name="<?php echo esc_attr( $endpoint_name ); ?>" value="<?php echo esc_attr( get_option( $endpoint_name, $value['slug'] ) ); ?>" required>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for=""><?php esc_html_e( 'Title', 'wk-marketplace' ); ?></label>
					</th>
					<td class="forminp">
						<?php
						echo wp_kses(
							wc_help_tip( sprintf( /* translators: %s: username. */ esc_html__( 'Title for "My Account → %s" page.', 'wk-marketplace' ), esc_html( $value['title'] ) ) ),
							array(
								'span' => array(
									'tabindex'   => array(),
									'aria-label' => array(),
									'data-tip'   => array(),
									'class'      => array(),
								),
							)
						);
						?>
						<input type="text" class="regular-text" name="<?php echo esc_attr( $endpoint_name . '_name' ); ?>" value="<?php echo esc_attr( get_option( $endpoint_name . '_name', esc_attr( $value['title'] ) ) ); ?>" required>
					</td>
				</tr>
				</tbody>
			</table>
		</fieldset>
		<?php
	}
	?>
</form>
<p class="submit">
	<input type="submit" name="submit" id="wk-endpoint-submit" class="button button-primary" value="<?php esc_attr_e( 'Save Changes', 'wk-marketplace' ); ?>">
</p>
<hr/>
