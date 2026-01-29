<?php
/**
 * Seller invoice Templates.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 6.3.0
 */
defined( 'ABSPATH' ) || exit; // Exit if direct access.
?>
<div id="wkmp_vendor_invoices_order_meta_box">
	<table class="form-table">
		<tbody>
			<tr>
				<td class="wkmp-width-40">
					<input type="text" name="wkmpsi_invoice_name" id="wkmpsi-invoice-name" placeholder="<?php esc_attr_e( 'Invoice Name', 'wk-marketplace' ); ?>"/>
				</td>
				<td class="wkmp-width-60">
					<div id="wkmpsi-upload-section">
						<input type="hidden" name="wkmpsi_order_id" id="wkmpsi-order-id" value="<?php echo esc_attr( $order->get_id() ); ?>"/>
						<input type="hidden" name="wkmpsi_seller_id" id="wkmpsi-seller-id" value="<?php echo esc_attr( $seller_id ); ?>"/>
						<input type="file" name="wkmpsi_file" id="wkmpsi-file"/>
						<button type="button" class="button" id="wkmpsi-upload-button"><?php esc_html_e( 'Choose File', 'wk-marketplace' ); ?></button>
						<button type="button" class="button" id="wkmpsi-save-invoice"><?php esc_html_e( 'Save', 'wk-marketplace' ); ?></button>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
	<?php if ( ! empty( $invoices ) ) { ?>
		<table>
			<thead>
				<tr>
					<th><?php esc_html_e( 'Invoice Name', 'wk-marketplace' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'wk-marketplace' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $invoices as $key => $value ) { ?>
					<tr>
						<td><?php echo esc_html( $value['invoice_name'] ); ?></td>
						<td>
							<a href="<?php echo esc_url( $value['file_path'] ); ?>" title="<?php esc_attr_e( 'Download Invoice', 'wk-marketplace' ); ?>" class="button" id="wkmpsi-download-btn" download><span class="dashicons dashicons-download"></span></a>
							<a href="<?php echo esc_url( $value['file_path'] ); ?>" title="<?php esc_attr_e( 'View Invoice', 'wk-marketplace' ); ?>" class="button" id="wkmpsi-view-btn" target="_blank"><span class="dashicons dashicons-visibility"></span></a>
							<button type="button" class="wkmpsi_delete_btn" title="<?php esc_attr_e( 'Delete Invoice', 'wk-marketplace' ); ?>" id="wkmpsi-delete-btn" data-delete="<?php echo esc_attr( $value['order_id'] . '_' . $key . '_' . $value['seller_id'] ); ?>"><span class="dashicons dashicons-trash"></span></button>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	<?php } ?>
</div>
