<?php
/**
 * Seller product at front.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.6.1
 */

namespace WkMarketplacePro\Templates\Front\Seller\News;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Admin_News' ) ) {
	/**
	 * Seller admin news class.
	 */
	class WKMP_Admin_News {
		/**
		 * Seller id.
		 *
		 * @var int $seller_id Seller id.
		 */
		private $seller_id;

		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 *
		 * @param int $seller_id Seller id.
		 */
		public function __construct( $seller_id = 0 ) {
			$this->seller_id = $seller_id;
		}

		/**
		 * Ensures only one instance of this class is loaded or can be loaded.
		 *
		 * @return object
		 */
		public static function get_instance() {
			if ( ! static::$instance ) {
				static::$instance = new self();
			}
			return static::$instance;
		}

		/**
		 * Marketplace Vendor news view.
		 *
		 * @param int $news_id News id.
		 * @param int $seller_id Seller id.
		 */
		public function wkmp_news_view( $news_id, $seller_id ) {
			$news = get_post( $news_id );
			?>
			<div class="wkmp-news-info-box">
				<div>
					<a href="<?php echo esc_url( wc_get_endpoint_url( get_option( '_wkmp_admin_news_endpoint', 'admin-news' ) ) ); ?>" class="wkmp-back-to-list" title="<?php esc_attr_e( 'Back to News List', 'wk-marketplace' ); ?>"><span class="dashicons dashicons-arrow-left-alt"></span></a>
					<h3><?php echo esc_html( $news->post_title ); ?></h3>
				</div>
				<div class="wk-mp-news-content">
					<?php echo apply_filters( 'the_content', $news->post_content ); ?>
				</div>
			</div>
			<?php
			$this->wkmp_pro_mark_news_as_read( $news_id, $seller_id );
			do_action( 'wkmp_pro_after_news_views', $news_id, $seller_id );
		}

		/**
		 * Marketplace Vendor transaction list.
		 *
		 * @param int $seller_id Seller id.
		 * @param int $news_id News id.
		 * @param int $page_no Page no.
		 *
		 * @return void
		 */
		public function wkmp_news_list( $seller_id, $news_id = 0, $page_no = 1 ) {
			global $wkmarketplace;

			$this->seller_id = empty( $seller_id ) ? ( empty( $this->seller_id ) ? get_current_user_id() : $this->seller_id ) : $seller_id;

			if ( empty( $news_id ) ) {
				$search = '';
				$nonce  = \WKPU_Updates::wkwc_get_request_data( 'wkmp_news_search_nonce' );

				// Filter news.
				if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp_news_search_nonce_action' ) ) {
					$search = \WKPU_Updates::wkwc_get_request_data( 'wkmp_search' );
				}

				$limit     = apply_filters( 'wkmp_front_per_page_news', 20 );
				$from_date = get_option( '_wkmp_pro_show_news_from_date', 30 );

				$args = array(
					'post_type'      => 'wkmp_news',
					'post_status'    => array( 'publish' ),
					's'              => $search,
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'date_query'     => array(
						'after' => is_numeric( $from_date ) ? gmdate( 'Y-m-d', strtotime( "-$from_date days" ) ) : $from_date,
					),
				);

				$all_news_ids = get_posts( $args );
				$news_count   = empty( $all_news_ids ) ? 0 : count( $all_news_ids );

				$args['posts_per_page'] = $limit;
				$args['fields']         = 'all';
				$args['paged']          = $page_no;
				$args['orderby']        = 'dete';
				$args['order']          = 'DESC';

				$news = get_posts( $args );

				$news_list = array();

				foreach ( $news as $news_data ) {
					$news_list[] = array(
						'id'           => $news_data->ID,
						'title'        => $news_data->post_title,
						'description'  => $news_data->post_content,
						'published_on' => $news_data->post_date,
						'read_status'  => get_post_meta( $news_data->ID, '_wkmp_pro_news_read_by_' . $this->seller_id, true ),
						'view'         => wc_get_endpoint_url( get_option( '_wkmp_admin_news_endpoint', 'admin-news' ) ) . $news_data->ID,
					);
				}

				$url        = get_permalink() . get_option( '_wkmp_transaction_endpoint', 'vendor-transactions' );
				$pagination = $wkmarketplace->wkmp_get_pagination( $news_count, $page_no, $limit, $url );

				require_once __DIR__ . '/wkmp-news-list.php';
			} else {
				$this->wkmp_news_view( $news_id, $this->seller_id );
			}
		}

		/**
		 * Mark news as read.
		 *
		 * @param int $news_id News id.
		 * @param int $seller_id Seller id.
		 */
		public function wkmp_pro_mark_news_as_read( $news_id, $seller_id ) {
			update_post_meta( $news_id, '_wkmp_pro_news_read_by_' . $seller_id, 1 );
		}

		/**
		 * Get unread news count for a seller.
		 *
		 * @param int $seller_id Seller id.
		 */
		public function wkmp_pro_get_unread_news_count( $seller_id ) {
			$search = '';
			$nonce  = \WKPU_Updates::wkwc_get_request_data( 'wkmp_news_search_nonce' );

			// Filter news.
			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp_news_search_nonce_action' ) ) {
				$search = \WKPU_Updates::wkwc_get_request_data( 'wkmp_search' );
			}

			$from_date = get_option( '_wkmp_pro_show_news_from_date', 30 );
			$args      = array(
				'post_type'      => 'wkmp_news',
				'post_status'    => array( 'publish' ),
				's'              => $search,
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'date_query'     => array(
					'after' => is_numeric( $from_date ) ? gmdate( 'Y-m-d', strtotime( "-$from_date days" ) ) : $from_date,
				),
				'meta_query'     => array(
					array(
						'key'     => '_wkmp_pro_news_read_by_' . $seller_id,
						'compare' => 'NOT EXISTS',
					),
				),
			);

			$all_news_ids = get_posts( $args );
			return empty( $all_news_ids ) ? 0 : count( $all_news_ids );
		}
	}
}
