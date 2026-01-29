<?php
/**
 * Seller separate dashboard functions class.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Separate_Dashboard;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Templates\Front\Seller\Dashboard;
use WkMarketplace\Templates\Admin\Notification;
use WkMarketplace\Templates\Admin\Seller;
use WkMarketplace\Templates\Front\Seller\Orders;

if ( ! class_exists( 'WKMP_Seller_Backend_Functions' ) ) {
	/**
	 * Seller dashboard backend class.
	 */
	class WKMP_Seller_Backend_Functions {
		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * WPDB object.
		 *
		 * @var \QM_DB|\wpdb
		 */
		private $wpdb;

		/**
		 * WKMP_Seller_Backend_Functions constructor.
		 */
		public function __construct() {
			global $wpdb;
			$this->wpdb = $wpdb;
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
		 * Hide marketing menu.
		 *
		 * @param array $features Features.
		 *
		 * @return array
		 */
		public function wkmp_hide_marketing_menu( $features ) {
			return array_values(
				array_filter(
					$features,
					function ( $feature ) {
						return ! in_array( $feature, array( 'marketing', 'wc-pay-welcome-page', 'wc-admin&path=/payments/overview' ), true );
					}
				)
			);
		}

		/**
		 * Seller menu at back end.
		 */
		public function wkmp_seller_admin_menu() {
			$slug = 'seller';

			add_menu_page(
				esc_html__( 'Seller', 'wk-marketplace' ),
				esc_html__( 'Marketplace', 'wk-marketplace' ),
				'wk_marketplace_seller',
				$slug,
				array(
					$this,
					'wkmp_seller_admin_dashboard',
				),
				'dashicons-store',
				55
			);

			add_submenu_page(
				$slug,
				esc_html__( 'Seller Dashboard', 'wk-marketplace' ),
				esc_html__( 'Reports', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'seller',
				array(
					$this,
					'wkmp_seller_admin_dashboard',
				)
			);

			$hook_option = add_submenu_page(
				$slug,
				esc_html__( 'Orders', 'wk-marketplace' ),
				esc_html__( 'Order History', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'order-history',
				array(
					$this,
					'wkmp_seller_admin_order_history',
				)
			);

			add_submenu_page(
				$slug,
				esc_html__( 'Transactions', 'wk-marketplace' ),
				esc_html__( 'Transactions', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'seller-transaction',
				array(
					$this,
					'wkmp_seller_admin_transactions',
				)
			);
			add_submenu_page(
				$slug,
				esc_html__( 'Notifications', 'wk-marketplace' ),
				esc_html__( 'Notifications', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'seller-notifications',
				array(
					$this,
					'wkmp_seller_admin_notifications',
				)
			);

			add_submenu_page(
				$slug,
				esc_html__( 'Shop Followers', 'wk-marketplace' ),
				esc_html__( 'Shop Followers', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'seller-shop-followers',
				array(
					$this,
					'wkmp_seller_admin_shop_followers',
				)
			);

			add_submenu_page(
				$slug,
				esc_html__( 'My Profile', 'wk-marketplace' ),
				esc_html__( 'My Profile', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'seller-profile',
				array(
					$this,
					'wkmp_seller_admin_side_profile',
				)
			);

			add_submenu_page(
				$slug,
				esc_html__( 'Ask to admin', 'wk-marketplace' ),
				esc_html__( 'Ask to admin', 'wk-marketplace' ),
				'wk_marketplace_seller',
				'ask-to-admin',
				array(
					$this,
					'wkmp_seller_ask_to_admin',
				)
			);

			do_action( 'wkmp_separate_seller_menu', $slug, 'wk_marketplace_seller' );

			add_action( 'load-' . $hook_option, array( $this, 'wkmp_add_page_option_order_list' ) );

			remove_menu_page( 'tools.php' );
			remove_menu_page( 'upload.php' );
			remove_menu_page( 'edit.php' );
			remove_menu_page( 'woocommerce' );
		}

		/**
		 * Hide publish button.
		 */
		public function wkmp_hide_publish_button() {
			if ( 1 !== intval( get_option( '_wkmp_allow_seller_to_publish', 1 ) ) ) {
				?>
				<script type="text/javascript">
					document.addEventListener('DOMContentLoaded', function () {
						if (document.getElementById('publish')) {
							document.getElementById('publish').disabled = true;
						}
					}, false);
				</script>
				<?php
			}
		}

		/**
		 * Seller shop followers tab.
		 */
		public function wkmp_seller_admin_shop_followers() {
			$obj    = WKMP_Seller_Backend_Shop_Followers::get_instance();
			$search = \WKPU_Updates::wkwc_get_request_data( 's' );

			$obj->prepare_items( $search );
			?>
			<div class="wrap">
				<h1 class="wp-heading-inline"><?php esc_html_e( 'Shop Followers', 'wk-marketplace' ); ?></h1>
				<form method="GET">
					<?php $obj->search_box( esc_html__( 'Search', 'wk-marketplace' ), 'search-id' ); ?>
					<?php $obj->display(); ?>
				</form>
			</div>
			<?php
		}

		/**
		 * Seller notifications menu.
		 */
		public function wkmp_seller_admin_notifications() {
			$dash_obj = Notification\WKMP_Notification_Templates_Handler::get_instance();
		}

		/**
		 * Add option for order list.
		 */
		public function wkmp_add_page_option_order_list() {
			$args = array(
				'label'   => esc_html__( 'Order per page', 'wk-marketplace' ),
				'default' => 20,
				'option'  => 'order_per_page',
			);
			add_screen_option( 'per_page', $args );
		}

		/**
		 * Shows seller transaction.
		 */
		public function wkmp_seller_admin_transactions() {
			$action_name    = \WKPU_Updates::wkwc_get_request_data( 'action' );
			$transaction_id = \WKPU_Updates::wkwc_get_request_data( 'tid', array( 'filter' => 'int' ) );

			if ( 'view' === $action_name && ! empty( $transaction_id ) ) {
				$_GET['seller-id'] = get_current_user_id();
				$obj               = Seller\WKMP_Seller_Transaction_View::get_instance();
				$obj->wkmp_display_seller_transaction_view( $transaction_id );
			} else {
				$obj = WKMP_Seller_Backend_Transaction_List::get_instance();
				$obj->prepare_items();
				$page_name = \WKPU_Updates::wkwc_get_request_data( 'page' );
				?>
				<div class="wrap">
					<h1 class="wp-heading-inline"><?php esc_html_e( 'Transactions', 'wk-marketplace' ); ?></h1>
					<form method="GET">
						<input type="hidden" name="page" value="<?php echo esc_attr( $page_name ); ?>"/>
						<?php $obj->search_box( esc_html__( 'Search', 'wk-marketplace' ), 'search-id' ); ?>
						<?php $obj->display(); ?>
					</form>
				</div>
				<?php
			}
		}

		/**
		 * Admin dashboard.
		 */
		public function wkmp_seller_admin_dashboard() {
			if ( current_user_can( 'manage_woocommerce' ) ) {
				if ( ! class_exists( 'WC_Admin_Report' ) ) {
					require WC_ABSPATH . 'includes/admin/reports/class-wc-admin-report.php';
				}
				$dash_obj = Dashboard\WKMP_Dashboard::get_instance();
				echo '<div class="wrap"><h1>' . esc_html__( 'Dashboard', 'wk-marketplace' ) . '</h1><hr>';
				$dash_obj->wkmp_dashboard_page();
				echo '</div>';
			}
		}

		/**
		 * Admin order history.
		 */
		public function wkmp_seller_admin_order_history() {
			$action_name = \WKPU_Updates::wkwc_get_request_data( 'action' );
			$oid         = \WKPU_Updates::wkwc_get_request_data( 'oid', array( 'filter' => 'int' ) );

			if ( 'view' === $action_name && ! empty( $oid ) ) {
				$wkmp_orders = Orders\WKMP_Orders::get_instance();
				$wkmp_orders->wkmp_order_views( get_current_user_id(), $oid );
			} else {
				$obj    = WKMP_Seller_Backend_Order_List::get_instance();
				$search = \WKPU_Updates::wkwc_get_request_data( 's' );
				$obj->prepare_items( $search );

				$page_name = \WKPU_Updates::wkwc_get_request_data( 'page' );
				?>
				<div class="wrap">
					<h1 class="wp-heading-inline"><?php esc_html_e( 'Orders', 'wk-marketplace' ); ?></h1>
					<hr>
					<form method="GET">
						<input type="hidden" name="page" value="<?php echo esc_attr( $page_name ); ?>"/>
						<?php
						$obj->search_box( esc_html__( 'Search', 'wk-marketplace' ), 'search-id' );
						$obj->display();
						?>
					</form>
				</div>
				<?php
			}
		}

		/**
		 * Admin side profile.
		 */
		public function wkmp_seller_admin_side_profile() {
			$page_name = \WKPU_Updates::wkwc_get_request_data( 'page' );
			if ( 'seller-profile' === $page_name ) {
				$obj = WKMP_Seller_Backend_Profile::get_instance();
				$obj->wkmp_display_backend_profile();
			}
		}

		/**
		 * Product type selector.
		 *
		 * @param array $types Types.
		 *
		 * @return array
		 */
		public function wkmp_seller_product_type_selector( $types ) {
			global $pagenow, $current_user, $post;
			$allowed_product_types = get_option( '_wkmp_seller_allowed_product_types', array() );
			$allowed_product_types = empty( $allowed_product_types ) ? array() : $allowed_product_types;

			if ( $post instanceof \WP_Post && $allowed_product_types && 'post.php' === $pagenow && in_array( 'wk_marketplace_seller', $current_user->roles, true ) && $post instanceof \WP_Post ) {
				$product_id = $post->ID;
				$product    = wc_get_product( $product_id );

				if ( $product instanceof \WC_Product ) {
					$type = $product->get_type();

					if ( ! in_array( $type, $allowed_product_types, true ) ) {
						array_push( $allowed_product_types, $type );
					}

					foreach ( $types as $key => $value ) {
						if ( ! in_array( $key, $allowed_product_types, true ) ) {
							unset( $types[ $key ] );
						}
					}
				}
			}

			return $types;
		}

		/**
		 * Function for overriding terms.
		 *
		 * @param array $args args array.
		 * @param array $taxonomies taxonomies array.
		 *
		 * @return array
		 */
		public function wkmp_override_get_terms_args( $args, $taxonomies ) {
			global $pagenow, $current_user;

			if ( ! in_array( 'product_cat', $taxonomies, true ) ) {
				return $args;
			}

			if ( ( 'post.php' === $pagenow || 'post-new.php' === $pagenow ) && in_array( 'product_cat', $taxonomies, true ) && in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				$allowed_categories = get_user_meta( $current_user->ID, 'wkmp_seller_allowed_categories', true );

				if ( ! $allowed_categories ) {
					$allowed_categories = get_option( '_wkmp_seller_allowed_categories', array() );
				}

				$args['slug'] = $allowed_categories;
			}

			return $args;
		}

		/**
		 * Function for filtering product query.
		 *
		 * @param object $query query object.
		 */
		public function wkmp_products_admin_filter_query( $query ) {
			global $typenow, $current_user;
			if ( 'product' === $typenow && in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				$query->query_vars['author'] = $current_user->ID;
			}
		}

		/**
		 * Ask to admin tab in backend.
		 */
		public function wkmp_seller_ask_to_admin() {
			$page_name = \WKPU_Updates::wkwc_get_request_data( 'page' );

			if ( 'ask-to-admin' === $page_name ) {
				$result      = array();
				$subject     = '';
				$message     = '';
				$nonce_value = \WKPU_Updates::wkwc_get_request_data( 'ask_to_admin_nonce', array( 'method' => 'post' ) );

				if ( ! empty( $nonce_value ) && wp_verify_nonce( $nonce_value, 'ask_to_admin_nonce_action' ) ) {
					$subject = empty( $_POST['subject'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['subject'] ) );
					$message = empty( $_POST['message'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['message'] ) );

					$result = $this->wkmp_admin_mailer( $subject, $message );
				} elseif ( ! empty( $nonce_value ) ) {
					$result['nonce-error'] = esc_html__( 'Security nonce verification check failed!', 'wk-marketplace' );
				}
				?>
				<div class="wrap">
				<?php
				$wk_action = \WKPU_Updates::wkwc_get_request_data( 'wk_action' );

				if ( 'add' === $wk_action && empty( $result['success'] ) ) {
					if ( ! empty( $result ) ) {
						foreach ( $result as $value ) {
							if ( is_admin() ) {
								?>
						<div class="wrap">
							<div class="notice notice-error">
								<p><?php echo esc_html( $value ); ?></p>
							</div>
						</div>
								<?php
							} else {
								wc_print_notice( $value, 'error' );
							}
						}
					}
					?>
					<h1 class="wp-heading-inline"><?php esc_html_e( 'Ask Admin', 'wk-marketplace' ); ?></h1>
					<a class="page-title-action" href="<?php echo esc_url( admin_url( 'admin.php?page=ask-to-admin' ) ); ?>"><?php esc_html_e( 'Back', 'wk-marketplace' ); ?></a>
					<div id="ask-data" class="wkmp-ask-admin-wrap">
						<form id="ask-form" method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=ask-to-admin&wk_action=add' ) ); ?>">
							<p>
								<label class="label" for="query_user_sub"><b><?php esc_html_e( 'Subject', 'wk-marketplace' ); ?></b><span class="required"> *</span></label>
								<input id='query_user_sub' class="wkmp-querysubject regular-text" type="text" name="subject" value="<?php echo esc_attr( $subject ); ?>">
								<span id="askesub_error" class="wkmp-error-class"></span>
							</p>
							<p>
								<label class="label wkmp-seller-ask-label" for="userquery"><b><?php esc_html_e( 'Message', 'wk-marketplace' ); ?><span class="required"> *</span></b></label>
								<textarea id="userquery" rows="10" class="wkmp-queryquestion regular-text" name="message"><?php echo esc_html( $message ); ?></textarea>
								<span id="askquest_error" class="wkmp-error-class"></span>
							</p>
							<div class="wkmp-ask-admin-wrap-action">
							<?php wp_nonce_field( 'ask_to_admin_nonce_action', 'ask_to_admin_nonce' ); ?>
								<input id="askToAdminBtn" type="submit" name="ask_to_admin" value="<?php esc_attr_e( 'Send Your Query', 'wk-marketplace' ); ?>" class="button button-primary">
							</div>
						</form>
					</div>
					<?php
				} else {
					$obj = WKMP_Seller_Backend_Query_List::get_instance();
					$obj->prepare_items();

					if ( ! empty( $result['success'] ) ) {
						if ( is_admin() ) {
							?>
						<div class="notice notice-success">
							<p><?php echo esc_html( $result['success'] ); ?></p>
						</div>
							<?php
						} else {
							wc_print_notice( $result['success'], 'success' );
						}
					}
					?>
						<h1 class="wp-heading-inline"><?php esc_html_e( 'Query list', 'wk-marketplace' ); ?></h1>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=ask-to-admin&wk_action=add' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Ask Query', 'wk-marketplace' ); ?></a>
						<hr>
						<form method="GET">
							<input type="hidden" name="page" value="<?php echo esc_attr( $page_name ); ?>"/>
						<?php
						$obj->search_box( 'Search', 'search-id' );
						$obj->display();
						?>
						</form>
					<?php
				}
				?>
				</div>
				<?php
			}
		}

		/**
		 * Mail to admin.
		 *
		 * @param string $subject Subject.
		 * @param string $message Message.
		 *
		 * @return array
		 */
		public function wkmp_admin_mailer( $subject, $message ) {
			$result = array();

			if ( empty( $subject ) || empty( $message ) ) {
				$result['empty-field'] = __( 'Subject and message both are required fields.', 'wk-marketplace' );
				return $result;
			}

			$current_user   = wp_get_current_user();
			$message_length = strlen( $message );

			if ( ! preg_match( '/^[a-z0-9 .\-_]+$/i', $subject ) ) {
				$result['subject-invalid'] = __( 'Subject Invalid. Accept only alphanumeric, undescores(-) and hyphens (_) upto 100 characters.', 'wk-marketplace' );
				return $result;
			}

			if ( $message_length > 500 ) {
				$result['message-length'] = __( 'Message length should be less than 500.', 'wk-marketplace' );
				return $result;
			}

			$current_time = gmdate( 'Y-m-d H:i:s' );
			$sql          = $this->wpdb->insert(
				$this->wpdb->prefix . 'mpseller_asktoadmin',
				array(
					'seller_id'   => $current_user->ID,
					'subject'     => $subject,
					'message'     => $message,
					'create_date' => $current_time,
				),
				array( '%d', '%s', '%s', '%s' )
			);

			if ( $sql ) {
				do_action( 'wkmp_ask_to_admin', $current_user->user_email, $subject, $message );

				$result['success'] = esc_html__( 'Your query has been received successfully.', 'wk-marketplace' );
			}

			return $result;
		}

		/**
		 * Seller product count.
		 *
		 * @param array $status_count Status post count Array.
		 *
		 * @return mixed
		 */
		public function wkmp_manage_seller_product_count( $status_count ) {
			global $current_user;

			if ( ! in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				return $status_count;
			}

			$seller_id = $current_user->ID;
			$wpdb_obj  = $this->wpdb;

			foreach ( $status_count as $key => $value ) {
				if ( 'all' === $key ) {
					$all_total            = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='product' AND post_author = %d AND post_status!='auto-draft'", esc_attr( $seller_id ) ) );
					$status_count[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $all_total . ')', $value );
				}

				if ( 'publish' === $key ) {
					$publish_total        = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='product' AND post_status = 'publish' AND post_author = %d", esc_attr( $seller_id ) ) );
					$status_count[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $publish_total . ')', $value );
				}

				if ( 'draft' === $key ) {
					$draft_total          = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='product' AND post_status = 'draft' AND post_author = %d", esc_attr( $seller_id ) ) );
					$status_count[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $draft_total . ')', $value );
				}

				if ( 'trash' === $key ) {
					$trash_total          = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='product' AND post_status = 'trash' AND post_author = %d", esc_attr( $seller_id ) ) );
					$status_count[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $trash_total . ')', $value );
				}
			}

			return $status_count;
		}

		/**
		 * Screen
		 *
		 * @param string  $status Status.
		 * @param string  $option Option Name.
		 * @param integer $value Option Value.
		 *
		 * @return $value
		 */
		public function wkmp_set_backend_screen( $status, $option, $value ) {
			$options = array( 'order_per_page' );
			if ( in_array( $option, $options, true ) ) {
				return $value;
			}

			return $status;
		}

		/**
		 * Remove access to tools menu.
		 */
		public function wkmp_remove_tools_access() {
			// Retrieve the current page's ID.
			$current_screen_id = get_current_screen()->id;

			// Compare current screen id against each restricted screen.
			if ( in_array( $current_screen_id, array( 'woocommerce_page_wc-status', 'tools' ), true ) ) {
				wp_die( esc_html__( 'You are not allowed to access this page.', 'wk-marketplace' ) );
			}
		}

		/**
		 * Adding separate dashboard body class.
		 *
		 * @param string $classes Admin body classes.
		 *
		 * @return string
		 */
		public function wkmp_add_separate_dashboard_class( $classes ) {
			return $classes . ' wkmp-separate-dashboard';
		}

		/**
		 * Seller Post count.
		 *
		 * @param array $counts Array.
		 *
		 * @return mixed
		 */
		public function wkmp_manage_seller_post_count( $counts ) {
			global $current_user;

			if ( ! in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				return $counts;
			}

			$seller_id = $current_user->ID;
			$wpdb_obj  = $this->wpdb;

			foreach ( $counts as $key => $value ) {
				if ( 'all' === $key ) {
					$all_total      = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='post' AND post_author = %d AND post_status!='auto-draft'", esc_attr( $seller_id ) ) );
					$counts[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $all_total . ')', $value );
				}

				if ( 'publish' === $key ) {
					$publish_total  = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='post' AND post_status = 'publish' AND post_author = %d", esc_attr( $seller_id ) ) );
					$counts[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $publish_total . ')', $value );
				}

				if ( 'draft' === $key ) {
					$draft_total    = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='post' AND post_status = 'draft' AND post_author = %d", esc_attr( $seller_id ) ) );
					$counts[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $draft_total . ')', $value );
				}

				if ( 'trash' === $key ) {
					$trash_total    = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT COUNT(*) FROM {$wpdb_obj->prefix}posts WHERE post_type='post' AND post_status = 'trash' AND post_author = %d", esc_attr( $seller_id ) ) );
					$counts[ $key ] = preg_replace( '/\s*\([^)]*\)/', '(' . $trash_total . ')', $value );
				}
			}

			return $counts;
		}

		/**
		 * Allowed only MP allowed product types to seller.
		 *
		 * @param array $allowed_types Allowed product types.
		 *
		 * @hooked 'product_type_options' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_pro_seller_backend_allowed_product_types( $allowed_types ) {
			global $current_user;

			if ( ! in_array( 'wk_marketplace_seller', $current_user->roles, true ) ) {
				return $allowed_types;
			}

			$mp_types         = apply_filters( 'wkmp_allowed_product_types', array( 'simple', 'variable', 'grouped', 'external' ) );
			$final_types      = array_intersect_key( $allowed_types, array_flip( $mp_types ) );
			$seller_types     = get_option( '_wkmp_seller_allowed_product_types', array() );
			$mp_product_types = empty( $seller_types ) ? $final_types : array_intersect_key( $final_types, array_flip( $seller_types ) );

			return $mp_product_types;
		}

		/**
		 * Show deprecated notices.
		 */
		public function wkmp_show_deprecated_notices() {
			\WKPU_Updates::wkwc_show_admin_notice( esc_html__( 'Deprecation Notice: This backend dashboard is deprecated. We are no longer adding new features here. It will be disabled in a future version. Kindly manage all the operations from your frontend dashboard only.', 'wk-marketplace' ), 'info' );
		}
	}
}
