<?php
/**
 * Seller product at front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( $seller_id > 0 ) {
	global $wpdb;
	$seller_user = get_user_by( 'ID', $seller_id );

	if ( $seller_user instanceof \WP_User && in_array( 'wk_marketplace_seller', $seller_user->roles, true ) ) {
		$notice_data = get_user_meta( $seller_id, '_wkmp_shipping_notice_data', true );

		if ( ! empty( $notice_data['action'] ) ) {
			$zone_action = $notice_data['action'];
			$zone_id     = $notice_data['zone_id'] ?? 0;
			$zon_name    = empty( $notice_data['zone_name'] ) ? '' : $notice_data['zone_name'];
			$message     = wp_sprintf( /* translators: %s: zone name. */ esc_html__( '%s Zone added successfully.', 'wk-marketplace' ), $zon_name );
			$message     = ( 'Updated' === $zone_action ) ? wp_sprintf( /* translators: %s: zone name. */ esc_html__( '%s Zone updated successfully.', 'wk-marketplace' ), $zon_name ) : $message;
			$message     = ( 'Deleted' === $zone_action ) ? wp_sprintf( /* translators: %s: zone name. */ esc_html__( '%s Zone deleted successfully.', 'wk-marketplace' ), $zon_name ) : $message;

			delete_user_meta( $seller_id, '_wkmp_shipping_notice_data' );

			if ( 'Added' === $zone_action && ! empty( $zone_id ) ) {
				$edit_url = wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ) ) . $zone_id;
				$message .= ' <a id="wkmp_edit_shipping_notice_link" href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit it.', 'wk-marketplace' ) . '</a>';
				$message  = apply_filters( 'wkmp_shipping_added_notice_message', $message, $zone_id, $edit_url );
			}

			wc_print_notice( $message, 'success' );
		}

		$zones = \WC_Shipping_Zones::get_zones();
		?>
		<div class="wkmp-new-ship-zone">
			<a class="button button-primary" href="<?php echo esc_url( wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ), 'add' ) ); ?>"><?php esc_html_e( 'Add New Shipping Zone', 'wk-marketplace' ); ?></a>
			<img class="wp-spin wkmp-spin-loader wkmp_hide" src="<?php echo esc_url( admin_url( '/images/wpspin_light.gif' ) ); ?>">
			<a class="wkmp-manage-shipping-class" href="<?php echo esc_url( wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ), 'add?ship_class' ) ); ?>"><?php esc_html_e( 'Manage Shipping Classes', 'wk-marketplace' ); ?></a>
		</div>

	<table class="wc-shipping-zones-list widefat">
		<thead>
		<tr>
			<th class="wc-shipping-zone-name"><?php esc_html_e( 'Zone Name', 'wk-marketplace' ); ?></th>
			<th class="wc-shipping-zone-region"><?php esc_html_e( 'Region(s)', 'wk-marketplace' ); ?></th>
			<th class="wc-shipping-zone-methods"><?php esc_html_e( 'Shipping Method(s)', 'wk-marketplace' ); ?></th>
			<th class="wc-shipping-zone-actions"><?php esc_html_e( 'Actions', 'wk-marketplace' ); ?></th>
		</tr>
		</thead>

		<tbody class="wc-shipping-zone-rows ui-sortable">
		<?php
		$seller_zone_ids = apply_filters( 'wkmp_get_seller_shipping_zones', array(), $seller_id );
		$seller_zone_ids = array_map( 'intval', $seller_zone_ids );

		if ( ! empty( $seller_zone_ids ) && ! empty( $zones ) ) {
			foreach ( $zones as $key => $value ) {
				if ( in_array( intval( $value['zone_id'] ), $seller_zone_ids, true ) ) {
					$ship_locations = $this->db_shipping_obj->wkmp_get_formatted_location( $value['zone_locations'] );
					$ship_locations = explode( ',', $ship_locations );
					?>
					<tr class="final-editing">
						<td class="wc-shipping-zone-name">
							<div class="view">
								<p><?php echo wp_kses_post( html_entity_decode( stripslashes( $value['zone_name'] ) ) ); ?></p>
							</div>
						</td>

						<td class="wc-shipping-zone-region">
							<div class="mp_select_country">
						<?php
						foreach ( $ship_locations as $value_location ) {
							echo '<div class="mp_ship_tags">' . esc_html( $value_location ) . '</div>';
						}
						?>
							</div>

						</td>
						<td class="wc-shipping-zone-methods list-shipping">
							<div>
								<ul>
							<?php
							$zones   = new \WC_Shipping_Zone( $value['zone_id'] );
							$methods = $zones->get_shipping_methods();
							if ( ! empty( $methods ) ) {
								$method_count = is_iterable( $methods ) ? count( $methods ) : 0;
								$i            = 0;
								foreach ( $methods as $method ) {
									++$i;
									$comma = ( $i === $method_count ) ? '' : ',';
									echo '<li class="wc-shipping-zone-method">' . esc_html( $method->get_title() . $comma ) . '</li>';
								}
							} else {
								echo '<p>' . esc_html__( 'No shipping methods offered to this zone.', 'wk-marketplace' ) . '</p>';
							}
							?>
								</ul>
							</div>
						</td>

						<td class="wkmp-shipping-actions">
							<a title="<?php esc_attr_e( 'Edit', 'wk-marketplace' ); ?>" id="editprod" class="mp-action wkmp-shipping-action-link edit" href="<?php echo esc_url( wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ) . '/' . $value['zone_id'] ) ); ?>"><span class="dashicons dashicons-edit"></span></a>
							<a title="<?php esc_attr_e( 'Delete', 'wk-marketplace' ); ?>" id="delprod" class="wc-shipping-zone-delete mp-action wkmp-shipping-action-link delete" href="javascript:void(0)" data-zone-id="<?php echo esc_attr( $value['zone_id'] ); ?>" class="ask"><span class="dashicons dashicons-trash"></span></a>
						</td>
					</tr>
					<?php
				}
			}
		}
		?>
		</tbody>

		<tbody>
		<tr data-id="0">
			<td class="wc-shipping-zone-name">
				<div class="view">
					<p><?php esc_html_e( 'Rest of the World', 'wk-marketplace' ); ?></p>
				</div>
			</td>

			<td class="wc-shipping-zone-region"><?php esc_html_e( 'This zone is used for shipping addresses that aren&lsquo;t included in any other shipping zone. Adding shipping methods to this zone is optional.', 'wk-marketplace' ); ?></td>
			<td class="wc-shipping-zone-methods">
				<ul>
			<?php
			$worldwide = new \WC_Shipping_Zone( 0 );
			$methods   = $worldwide->get_shipping_methods();

			if ( ! empty( $methods ) ) {
				$method_count = is_iterable( $methods ) ? count( $methods ) : 0;
				$i            = 0;
				foreach ( $methods as $method ) {
					++$i;
					$comma = ( $i === $method_count ) ? '' : ',';
					echo '<li class="wc-shipping-zone-method">' . esc_html( $method->get_title() ) . esc_html( $comma ) . '</li>';
				}
			} else {
				echo '<li class="wc-shipping-zone-method">' . esc_html__( 'No shipping methods offered to this zone.', 'wk-marketplace' ) . '</li>';
			}
			?>
				</ul>
			</td>
		</tr>
		</tbody>
	</table>
		<?php
	} else {
		?>
		<h1><?php esc_html_e( 'Cheating huh ???', 'wk-marketplace' ); ?></h1>
		<p><?php esc_html_e( "Sorry, You can't access other seller's shipping zones.", 'wk-marketplace' ); ?></p>
		<?php
	}
}
