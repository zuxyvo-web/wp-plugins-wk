<?php
/**
 * Seller product edit Linked Product tab.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.2.0
 */
defined( 'ABSPATH' ) || exit; // Exit if access directly.
?>
<div class="wkmp_container" id="tagsbrandtabwk">
	<div class="options_group wkmp_profile_input">
		<p class="form-field">
			<label for="<?php esc_attr_e( 'Tags', 'wk-marketplace' ); ?>"><?php esc_html_e( 'Tags', 'wk-marketplace' ); ?></label>
			<?php
			if ( ! empty( $all_terms ) && ! is_wp_error( $all_terms ) ) {
				echo '<select id="wkmp_product_tags" name="wkmp_product_tags[]" multiple size="5">';
				foreach ( $all_terms as $wc_term ) {
					echo '<option ' . selected( in_array( $wc_term->term_id, $pro_tags, true ), true ) . ' value="' . esc_attr( $wc_term->term_id ) . '">' . esc_html( $wc_term->name ) . '</option>';
				}
				echo '</select>';
			} else {
				esc_html_e( 'No tags available.', 'wk-marketplace' );
			}
			?>
		</p>
		<p class="form-field">
			<label for="<?php esc_attr_e( 'Brand', 'wk-marketplace' ); ?>"><?php esc_html_e( 'Brand', 'wk-marketplace' ); ?></label>
			<?php
			if ( ! empty( $all_brands ) && ! is_wp_error( $all_brands ) ) {
				echo '<select id="wkmp_product_brands" name="wkmp_product_brands[]" multiple size="5">';
				foreach ( $all_brands as $brand ) {
					echo '<option ' . selected( in_array( $brand->term_id, $pro_brands, true ), true ) . ' value="' . esc_attr( $brand->term_id ) . '">' . esc_html( $brand->name ) . '</option>';
				}
				echo '</select>';
			} else {
				esc_html_e( 'No brand available.', 'wk-marketplace' );
			}
			?>
		</p>
	</div>
</div>

