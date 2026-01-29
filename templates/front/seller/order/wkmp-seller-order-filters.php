<?php
/**
 * Seller order filters on front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.5.6
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.
?>
<div class="wkmp-filter-product-container">
	<?php
	$order_endpoint = wc_get_endpoint_url( get_option( '_wkmp_order_history_endpoint', 'vendors-orders' ) );

	foreach ( $cards as $key => $card ) {
		?>
		<a href="<?php echo esc_url( $order_endpoint . 'filter/' . $key ); ?>">
			<div class="card<?php echo ( $key === $filter ) ? ' wkmp-active-grid' : ''; ?>">
				<?php echo ( $key === $filter ) ? '<span data-url="' . esc_url( $order_endpoint ) . '" title="' . esc_attr__( 'Clear filters', 'wk-marketplace' ) . '" class="wkmp-clear-filter dashicons-no-alt dashicons"></span>' : ''; ?>
				<p class="wkmp-filter-grid-value"><?php echo esc_html( $card['value'] ); ?></p>
				<p class="wkmp-filter-grid-label"><?php echo esc_html( $card['label'] ); ?></p>
			</div>
		</a>
		<?php
	}
	?>
</div>
