<?php
/**
 * Seller product filters on front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.5.6
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.
?>
<div class="wkmp-filter-product-container">
	<?php
	$product_list_url = wc_get_endpoint_url( get_option( '_wkmp_product_list_endpoint', 'vendors-products' ) );

	foreach ( $cards as $key => $card ) {
		?>
		<a href="<?php echo esc_url( $product_list_url . 'filter/' . $key ); ?>">
			<div class="card<?php echo ( $key === $filter ) ? ' wkmp-active-grid' : ''; ?>">
				<?php echo ( $key === $filter ) ? '<span data-url="' . esc_url( $product_list_url ) . '" title="' . esc_attr__( 'Clear filters', 'wk-marketplace' ) . '" class="wkmp-clear-filter dashicons-no-alt dashicons"></span>' : ''; ?>
				<p class="wkmp-filter-grid-value"><?php echo esc_html( $card['value'] ); ?></p>
				<p class="wkmp-filter-grid-label"><?php echo esc_html( $card['label'] ); ?></p>
			</div>
		</a>
		<?php
	}
	?>
</div>
