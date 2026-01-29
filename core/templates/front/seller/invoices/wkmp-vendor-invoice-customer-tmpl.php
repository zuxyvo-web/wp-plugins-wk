<?php
/**
 * Customer Invoice Templates.
 *
 * @package Marketplace Seller Invoice.
 *
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if direct access.
?>
<div id="wkmp_vendor_invoices_order_meta_box">
	<?php if ( ! empty( $invoices ) ) { ?>
		<table>
			<thead>
				<tr>
					<th><?php esc_html_e( 'Shop Name', 'wk-marketplace' ); ?></th>
					<th><?php esc_html_e( 'Invoice Name', 'wk-marketplace' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'wk-marketplace' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $invoices as $key => $value ) { ?>
					<tr>
						<td><?php echo esc_html( $value['shop_name'] ); ?></td>
						<td><?php echo esc_html( $value['invoice_name'] ); ?></td>
						<td>
							<a href="<?php echo esc_url( $value['file_path'] ); ?>" title="<?php esc_attr_e( 'Download Invoice', 'wk-marketplace' ); ?>" class="button" id="wkmpsi-download-btn" download><span class="dashicons dashicons-download"></span></a>
							<a href="<?php echo esc_url( $value['file_path'] ); ?>" title="<?php esc_attr_e( 'View Invoice', 'wk-marketplace' ); ?>" class="button" id="wkmpsi-view-btn" target="_blank"><span class="dashicons dashicons-visibility"></span></a>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	<?php } ?>
</div>
