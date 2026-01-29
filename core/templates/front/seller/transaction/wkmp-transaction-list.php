<?php
/**
 * Seller product at front.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

$total_payout = isset( $sales_data->paid_amount ) ? $sales_data->paid_amount : 0;
$total_sales  = isset( $sales_data->seller_total_ammount ) ? $sales_data->seller_total_ammount : 0;
$total_refund = isset( $sales_data->total_refunded_amount ) ? $sales_data->total_refunded_amount : 0;
$last_paid    = isset( $sales_data->last_paid_ammount ) ? $sales_data->last_paid_ammount : 0;

$remaining_amt = $total_sales - $total_payout;

$withdrawal_settings = get_option( 'wkmp_seller_withdrawal_settings', array() );
$withdrawal_enabled  = $withdrawal_settings['enabled'] ?? false;
$limit               = $withdrawal_settings['limit'] ?? 0;

$withdrawal_endpoint = get_permalink() . get_option( '_wkmp_withdrawal_endpoint', 'vendor-withdrawal' );
?>
<form method="GET" id="wkmp-transaction-list-form">
	<div class="wkmp-table-action-wrap">
		<div class="wkmp-action-section left">
			<input type="text" name="wkmp_search" placeholder="<?php esc_attr_e( 'Search by Transaction ID', 'wk-marketplace' ); ?>" value="<?php echo esc_attr( $filter_name ); ?>">
			<?php wp_nonce_field( 'wkmp_transaction_search_nonce_action', 'wkmp_transaction_search_nonce' ); ?>
			<input type="submit" value="<?php esc_attr_e( 'Search', 'wk-marketplace' ); ?>" data-action="search"/>
		</div>
	</div>
</form>
<?php if ( $withdrawal_enabled ) : ?>
<div class="wkmp-seller-withdrawal-wrap">
	<div class="wkmp-container">
		<!-- First Row -->
		<div class="wkmp-row wkmp-filter-product-container">
			<a>
				<div class="card">
					<p class="wkmp-filter-grid-value wkmp-amount"><?php echo wp_kses_post( $wkmarketplace->get_formatted_price_html( $total_sales, false ) ); ?></p>
					<p class="wkmp-filter-grid-label"><?php esc_html_e( 'Total Earning', 'wk-marketplace' ); ?></p>
				</div>
			</a>
			<a>
				<div class="card">
					<p class="wkmp-filter-grid-value wkmp-amount"><?php echo wp_kses_post( $wkmarketplace->get_formatted_price_html( $total_payout, false ) ); ?></p>
					<p class="wkmp-filter-grid-label"><?php esc_html_e( 'Total Withdrawal', 'wk-marketplace' ); ?></p>
				</div>
			</a>
			<a>
				<div class="card">
					<p class="wkmp-filter-grid-value wkmp-amount"><?php echo wp_kses_post( $wkmarketplace->get_formatted_price_html( $remaining_amt, false ) ); ?></p>
					<p class="wkmp-filter-grid-label"><?php esc_html_e( 'Total Pending', 'wk-marketplace' ); ?></p>
				</div>
			</a>
			<a>
				<div class="card">
					<p class="wkmp-filter-grid-value wkmp-amount"><?php echo wp_kses_post( $wkmarketplace->get_formatted_price_html( $total_refund, false ) ); ?></p>
					<p class="wkmp-filter-grid-label"><?php esc_html_e( 'Total Refunded', 'wk-marketplace' ); ?></p>
				</div>
			</a>
			<a>
				<div class="card">
					<p class="wkmp-filter-grid-value wkmp-amount"><?php echo wp_kses_post( $wkmarketplace->get_formatted_price_html( $last_paid, false ) ); ?></p>
					<p class="wkmp-filter-grid-label"><?php esc_html_e( 'Last Withdrawal', 'wk-marketplace' ); ?></p>
				</div>
			</a>
		</div>

		<!-- Second Row -->
		<div class="wkmp-row wkmp-withdrawal-row">
			<div class="wkmp-box">
				<p class="wkmp-seller-withdraw-min-amount wkmp-amount"><?php echo wp_sprintf( /* translators: %s: Withdrawal threshold amount. */ esc_html__( 'Minimum Withdrawal Amount: %s', 'wk-marketplace' ), wp_kses_post( $wkmarketplace->get_formatted_price_html( $limit, false ) ) ); ?><a href="<?php echo esc_url( $withdrawal_endpoint ); ?>" class="wkmp-seller-withdraw-btn button"><?php esc_html_e( 'Withdrawals', 'wk-marketplace' ); ?></a></p>
			</div>
		</div>
	</div>

</div>
<?php endif; ?>

<div class="wkmp-table-responsive">
	<table class="table table-bordered table-hover">
		<thead>
		<tr>
			<td><?php esc_html_e( 'Transaction ID', 'wk-marketplace' ); ?></td>
			<td><?php esc_html_e( 'Date', 'wk-marketplace' ); ?></td>
			<td><?php esc_html_e( 'Amount', 'wk-marketplace' ); ?></td>
			<td><?php esc_html_e( 'Action', 'wk-marketplace' ); ?></td>
		</tr>
		</thead>
		<tbody>
		<?php if ( $transactions ) { ?>
			<?php foreach ( $transactions as $key => $transaction ) { ?>
				<tr>
					<td><a href="<?php echo esc_url( $transaction['view'] ); ?>"><?php echo esc_html( $transaction['transaction_id'] ); ?></a></td>
					<td><?php echo esc_html( $transaction['created_on'] ); ?></td>
					<td><?php echo wp_kses_post( $transaction['amount'] ); ?></td>
					<td><a href="<?php echo esc_url( $transaction['view'] ); ?>" class="button wkmp-view-transaction"><span class="dashicons dashicons-visibility"></span></a></td>
				</tr>
			<?php } ?>
		<?php } else { ?>
			<tr>
				<td colspan="4" class="wkmp-text-center"><?php esc_html_e( 'No Data Found', 'wk-marketplace' ); ?></td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div><!-- wkmp-overflow x-a uot end here-->
<?php
echo wp_kses_post( $pagination['results'] );
echo wp_kses_post( $pagination['pagination'] );
