<?php
/**
 * Seller news at front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.6.1
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.
?>
<form method="GET" id="wkmp-news-list-form">
	<div class="wkmp-table-action-wrap">
		<div class="wkmp-action-section left">
			<input type="text" name="wkmp_search" placeholder="<?php esc_attr_e( 'Search by news title', 'wk-marketplace' ); ?>" value="<?php echo esc_attr( $search ); ?>">
			<?php wp_nonce_field( 'wkmp_news_search_nonce_action', 'wkmp_news_search_nonce' ); ?>
			<input type="submit" value="<?php esc_attr_e( 'Search', 'wk-marketplace' ); ?>" data-action="search"/>
		</div>
	</div>
</form>
<div class="wkmp-table-responsive wkmp-pro-news-table">
	<table class="table table-bordered table-hover">
		<caption class="wkmp-pro-news-table-caption"><?php esc_html_e( 'Click on the news title to read a news.', 'wk-marketplace' ); ?></caption>
		<thead>
		<tr>
			<td><?php esc_html_e( 'Title', 'wk-marketplace' ); ?></td>
			<td><?php esc_html_e( 'Description', 'wk-marketplace' ); ?></td>
			<td><?php esc_html_e( 'Published On', 'wk-marketplace' ); ?></td>
		</tr>
		</thead>
		<tbody>
		<?php if ( $news_list ) { ?>
			<?php foreach ( $news_list as $key => $news ) { ?>
				<tr class="wkmp-pro-news-read-status-<?php echo esc_attr( wc_bool_to_string( $news['read_status'] ) ); ?>">
					<td><a href="<?php echo esc_url( $news['view'] ); ?>"><?php echo esc_html( $news['title'] ); ?></a></td>
					<td><?php echo esc_html( wp_trim_words( $news['description'], 10, '...' ) ); ?></td>
					<td><?php echo esc_html( $news['published_on'] ); ?></td>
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
