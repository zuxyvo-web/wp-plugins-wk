<?php
/**
 * Front ajax functions Pro.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes\Front;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplacePro\Helper\Common;

if ( ! class_exists( 'WKMP_Front_Ajax_Functions_Pro' ) ) {
	/**
	 * Front ajax functions Pro.
	 */
	class WKMP_Front_Ajax_Functions_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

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
		 * Add shipping Class.
		 */
		public function wkmp_pro_add_shipping_class() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$data = empty( $_POST['data'] ) ? '' : $_POST['data'];

				$final_data = array();
				$arr        = array();
				$new_arr    = array();

				$json = array(
					'redirect' => '',
					'success'  => false,
				);

				parse_str( $data, $final_data );

				$final_data = empty( $final_data ) ? array() : $final_data;
				$updated    = 'error';

				foreach ( $final_data as $s_key => $s_value ) {
					$i = 0;
					$j = 0;
					foreach ( $s_value as $main_key => $main_value ) {
						if ( is_int( $main_key ) ) {
							$arr[ $i ][ $s_key ] = $main_value;
							++$i;
						} else {
							$new_arr[ $j ][ $s_key ] = $main_value;
							++$j;
						}
					}
				}

				foreach ( $arr as $arr_value ) {
					if ( array_key_exists( 'term_id', $arr_value ) ) {
						$updated = 'updated';
						wp_update_term( $arr_value['term_id'], 'product_shipping_class', $arr_value );
					}
				}

				$user_id = get_current_user_id();

				foreach ( $new_arr as $new_arr_value ) {
					if ( empty( $new_arr_value['name'] ) ) {
						$updated = 'empty-name';
						continue;
					}
					$wc_term = wp_insert_term( $new_arr_value['name'], 'product_shipping_class', $new_arr_value );

					if ( is_wp_error( $wc_term ) ) {
						wc_add_notice( esc_html( $wc_term->get_error_message() ), 'error' );
						return;
					}

					$seller_classes = get_user_meta( $user_id, 'shipping-classes', true );

					if ( ! empty( $seller_classes ) ) {
						$seller_classes = maybe_unserialize( $seller_classes );
						array_push( $seller_classes, $wc_term['term_id'] );
					} else {
						$seller_classes   = array();
						$seller_classes[] = $wc_term['term_id'];
					}

					$seller_classes = maybe_serialize( $seller_classes );
					update_user_meta( $user_id, 'shipping-classes', $seller_classes );
					$updated = 'added';
				}

				$notice_data = array( 'wkmp_ship_action' => $updated );

				update_user_meta( $user_id, '_wkmp_shipping_notice_data', $notice_data );

				$json['redirect'] = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ) . '/add';
				wp_send_json( $json );
			}
		}

		/**
		 * Add shipping Cost to zone.
		 */
		public function wkmp_pro_seller_save_shipping_cost() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$ship_cost  = empty( $_POST['ship_cost'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['ship_cost'] ) );
				$final_data = array();
				parse_str( $ship_cost, $final_data );
				$instance_id     = empty( $final_data['instance_id'] ) ? 0 : absint( $final_data['instance_id'] );
				$shipping_method = \WC_Shipping_Zones::get_shipping_method( $instance_id );
				$shipping_method->set_post_data( $final_data );
				$shipping_method->process_admin_options();
				die;
			}
		}

		/**
		 * Delete shipping Class.
		 */
		public function wkmp_pro_seller_delete_shipping_class() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$term_id = empty( $_POST['get-term'] ) ? 0 : intval( wp_unslash( $_POST['get-term'] ) );

				$resp = array( 'success' => true );

				if ( ! empty( $term_id ) ) {
					$user_id = get_current_user_id();
					$term_id = $term_id;
					$res     = wp_delete_term( $term_id, 'product_shipping_class' );

					$seller_classes = get_user_meta( $user_id, 'shipping-classes', true );

					if ( ! empty( $seller_classes ) ) {
						$seller_classes = maybe_unserialize( $seller_classes );
						$key            = array_search( $term_id, $seller_classes, true );
						if ( false !== $key ) {
							unset( $seller_classes[ $key ] );
						}
						$seller_classes = array_values( $seller_classes );
						$seller_classes = maybe_serialize( $seller_classes );
						update_user_meta( $user_id, 'shipping-classes', $seller_classes );
					}

					$resp['success'] = $res;

					$notice_data = array( 'wkmp_ship_action' => 'deleted' );
					update_user_meta( $user_id, '_wkmp_shipping_notice_data', $notice_data );
					$resp['redirect'] = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ) . '/add';
				}
				wp_send_json( $resp );
			}
		}

		/**
		 * Add shipping method to zone.
		 */
		public function wkmp_pro_seller_add_shipping_method() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$zone_id = empty( $_POST['zone-id'] ) ? 0 : intval( wp_unslash( $_POST['zone-id'] ) );

				$zone_status = $this->wkmp_pro_is_valid_seller_zone_id( $zone_id );
				$confirm     = 'unauthorized';

				if ( $zone_status ) {
					$ship_method  = empty( $_POST['ship-method'] ) ? 0 : wc_clean( wp_unslash( $_POST['ship-method'] ) );
					$current_zone = new \WC_Shipping_Zone( $zone_id );
					$confirm      = $current_zone->add_shipping_method( $ship_method );
				}

				$result = array( 'success' => $confirm );
				wp_send_json( $result );
			}
		}

		/**
		 * Get seller id base on zone.
		 *
		 * @param int $zon_id zone id.
		 *
		 * @return bool
		 */
		public function wkmp_pro_is_valid_seller_zone_id( $zon_id ) {
			global $wpdb;

			$wpdb_obj    = $wpdb;
			$get_data    = $wpdb_obj->get_row( $wpdb_obj->prepare( "Select * from {$wpdb_obj->prefix}mpseller_meta where zone_id = %d ", $zon_id ) );
			$zon_user_id = empty( $get_data->seller_id ) ? 0 : intval( $get_data->seller_id );
			$seller_id   = get_current_user_id();

			if ( $seller_id === $zon_user_id ) {
				return true;
			}

			return false;
		}

		/**
		 * Delete Shipping Method.
		 */
		public function wkmp_pro_delete_shipping_method() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				global $wpdb;

				$result     = array( 'success' => false );
				$wpdb_obj   = $wpdb;
				$table_name = $wpdb_obj->prefix . 'woocommerce_shipping_zone_methods';
				$zone_id    = empty( $_POST['zone-id'] ) ? 0 : intval( wp_unslash( $_POST['zone-id'] ) );

				$zone_status = $this->wkmp_pro_is_valid_seller_zone_id( $zone_id );

				if ( $zone_status ) {
					$instance_id = empty( $_POST['instance-id'] ) ? 0 : intval( wp_unslash( $_POST['instance-id'] ) );
					$res         = $wpdb_obj->get_row( $wpdb_obj->prepare( "SELECT method_id FROM {$wpdb_obj->prefix}woocommerce_shipping_zone_methods WHERE zone_id = %d AND instance_id = %d", $zone_id, $instance_id ) );

					$response = $wpdb_obj->delete(
						$table_name,
						array(
							'zone_id'     => $zone_id,
							'instance_id' => $instance_id,
						),
						array( '%d' )
					);

					if ( $response ) {
						delete_option( 'woocommerce_' . $res->method_id . '_' . $instance_id . '_settings' );
						$result['success'] = true;
					}
				} else {
					$result['success'] = false;
				}

				wp_send_json( $result );
			}
		}

		/**
		 * Delete Zone details list Ajax.
		 */
		public function wkmp_pro_delete_zone() {
			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				global $wpdb;
				$wpdb_obj          = $wpdb;
				$current_seller_id = get_current_user_id();
				$zone_id           = empty( $_POST['zone-id'] ) ? 0 : intval( wp_unslash( $_POST['zone-id'] ) );

				$json    = array();
				$deleted = false;

				if ( ! empty( $zone_id ) ) {
					$zone_seller_id = $wpdb_obj->get_var( $wpdb_obj->prepare( "SELECT `seller_id` FROM {$wpdb_obj->prefix}mpseller_meta WHERE zone_id = %d", $zone_id ) );
					if ( intval( $zone_seller_id ) === $current_seller_id ) {
						// Using where formatting.
						$zone      = \WC_Shipping_Zones::get_zone( $zone_id );
						$zone_name = $zone->get_data()['zone_name'];

						$wpdb_obj->delete( $wpdb_obj->prefix . 'mpseller_meta', array( 'zone_id' => $zone_id ), array( '%d' ) );
						\WC_Shipping_Zones::delete_zone( $zone_id );

						$notice_data = array(
							'action'    => 'Deleted',
							'zone_name' => $zone_name,
						);
						update_user_meta( $current_seller_id, '_wkmp_shipping_notice_data', $notice_data );
						$deleted = true;
					}
				}

				if ( $deleted ) {
					$json['message']  = esc_html__( 'Shipping zone has been deleted.', 'wk-marketplace' );
					$json['redirect'] = wc_get_endpoint_url( get_option( '_wkmp_shipping_endpoint', 'vendor-shippings' ), '', wc_get_page_permalink( 'myaccount' ) );
				} else {
					$msg             = esc_html__( 'You are not allowed to delete this shipping zone.', 'wk-marketplace' );
					$json['message'] = $msg;
					wc_add_notice( $msg, 'error' );
				}

				wp_send_json( $json );
			}
		}

		/**
		 * Returns the attributes terms for the attributes.
		 *
		 * @return void
		 */
		public function wkmp_pro_get_seller_attribute_terms() {
			$resp = array( 'success' => false );

			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$attr_name    = \WKPU_Updates::wkwc_get_request_data( 'attr_name', array( 'method' => 'post' ) );
				$is_wc_global = \WKPU_Updates::wkwc_get_request_data( 'is_wc_global', array( 'method' => 'post' ) );

				if ( $is_wc_global ) {
					$taxonomy         = wc_attribute_taxonomy_name( $attr_name );
					$resp['taxonomy'] = $taxonomy;

					$wc_terms = get_terms(
						array(
							'taxonomy'   => $taxonomy,
							'hide_empty' => false,
						)
					);
					if ( is_wp_error( $wc_terms ) ) {
						$resp['message'] = __( 'Unable to fetch terms, try again later!!', 'wk-marketplace' );
						wp_send_json( $resp );
					}

					$result = array();

					foreach ( $wc_terms as $wc_term ) {
						$result[ $wc_term->term_id ] = $wc_term->name;
					}

					$resp['terms']   = $result;
					$resp['success'] = true;
				}
			}
			wp_send_json( $resp );
		}

		/**
		 * Save the vendor uploaded invoices.
		 */
		public function wkmp_pro_save_invoices() {
			$json = array();

			if ( ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) || check_ajax_referer( 'wkmp-admin-nonce', 'wkmp_nonce', false ) ) && ( current_user_can( 'wk_marketplace_seller' ) || current_user_can( 'manage_options' ) ) ) {
				$order_id  = empty( $_POST['order_id'] ) ? '' : intval( $_POST['order_id'] );
				$seller_id = empty( $_POST['seller_id'] ) ? '' : intval( $_POST['seller_id'] );

				if ( ! empty( $order_id ) && ! empty( $seller_id ) && ! empty( $_FILES['files'] ) ) {
					$files = wc_clean( $_FILES['files'] );

					if ( ! $this->wkmpsi_validate_files( $files ) ) {
						$invoice_name = empty( $_POST['invoice_name'] ) ? '' : sanitize_text_field( $_POST['invoice_name'] );

						$order = wc_get_order( $order_id );
						$path  = WKMP_UPLOAD_PATH . $order_id . '/';

						if ( ! file_exists( $path ) ) {
							wp_mkdir_p( $path );
						}

						$rand      = wp_rand( 0, 9999 );
						$file_name = $rand . $files['name'];
						$image     = $path . $file_name;
						move_uploaded_file( $files['tmp_name'], $image );
						$save_name = $file_name;

						$attachments = $order->get_meta( '_wkmpsi_attachments', true ) ? $order->get_meta( '_wkmpsi_attachments', true ) : array();

						$attachments[] = array(
							'seller_id'    => $seller_id,
							'invoice_name' => $invoice_name,
							'file_name'    => $save_name,
						);

						$order->update_meta_data( '_wkmpsi_attachments', $attachments );
						$order->save();

						$message = esc_html__( 'Invoice saved Successfully..!!', 'wk-marketplace' );
						set_transient( 'wkmpsi_notice_message', $message, 0 );
						$json = array(
							'success' => true,
							'message' => $message,
						);
					} else {
						$allow = array( 'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'ppt', 'pptx' );
						$allow = get_option( '_wkmpsi_allowed_file_types' ) ? get_option( '_wkmpsi_allowed_file_types' ) : $allow;
						$size  = get_option( '_wkmpsi_allowed_file_size', 5000 );

						$json = array(
							'error'   => true,
							'message' => wp_sprintf( /* Translators: %1$s is the file format, %2$d is the file size in kilobytes. */ esc_html__( 'Please upload the file in %1$s format and Size in %2$d KB', 'wk-marketplace' ), implode( ',', $allow ), $size ),
						);
					}
				} else {
					$json = array(
						'error'   => true,
						'message' => esc_html__( 'Please provide the required data.!', 'wk-marketplace' ),
					);
				}
			} else {
				$json = array(
					'error'   => true,
					'message' => esc_html__( 'Security check failed!', 'wk-marketplace' ),
				);
			}

			wp_send_json( $json );
		}

		/**
		 * Save the vendor uploaded invoices.
		 */
		public function wkmp_pro_delete_invoices() {
			$json = array(
				'success' => false,
				'message' => esc_html__( 'Security check failed!', 'wk-marketplace' ),
			);

			if ( ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) || check_ajax_referer( 'wkmp-admin-nonce', 'wkmp_nonce', false ) ) && ( current_user_can( 'wk_marketplace_seller' ) || current_user_can( 'manage_options' ) ) ) {
				global $wkmarketplace;

				$cur_user_id = get_current_user_id();

				$delete_invoice = empty( $_POST['delete'] ) ? '' : sanitize_text_field( $_POST['delete'] );

				if ( ! empty( $delete_invoice ) ) {
					$arr = explode( '_', $delete_invoice );

					$order_id  = $arr[0] ?? $arr[0];
					$index     = $arr[1] ?? $arr[1];
					$seller_id = $arr[2] ?? $arr[2];

					$order       = wc_get_order( $order_id );
					$attachments = $order->get_meta( '_wkmpsi_attachments', true );

					if ( ! empty( $attachments ) ) {
						array_multisort( array_column( $attachments, 'seller_id' ), SORT_ASC, $attachments );

						if ( $wkmarketplace->wkmp_user_is_seller( $cur_user_id ) ) {
							$non_matched = array_values( array_filter( $attachments, fn( $item ) => (int) $item['seller_id'] !== $cur_user_id ) );
							$matched     = array_values( array_filter( $attachments, fn( $item ) => (int) $item['seller_id'] === $cur_user_id ) );
							$result      = $this->wkmpsi_delete_files( $matched, $index, $seller_id, $order_id );
							$result      = array_values( array_merge( $non_matched, $result ) );
						} else {
							$result = $this->wkmpsi_delete_files( $attachments, $index, $seller_id, $order_id );
						}

						$order->update_meta_data( '_wkmpsi_attachments', $result );
						$order->save();
					}

					$message = esc_html__( 'Invoices deleted successfully..!!', 'wk-marketplace' );
					set_transient( 'wkmpsi_notice_message', $message, 0 );

					$json['success'] = true;
					$json['message'] = $message;
				}
			}
			wp_send_json( $json );
		}

		/**
		 * Delete files.
		 *
		 * @param array $attachments Data.
		 * @param int   $index Index.
		 * @param int   $seller_id Seller ID.
		 * @param int   $order_id Order ID.
		 *
		 * @return array $result
		 */
		public function wkmpsi_delete_files( $attachments, $index, $seller_id, $order_id ) {
			$result = array_values(
				array_filter(
					$attachments,
					function ( $item, $key ) use ( $index, $seller_id, $order_id ) {
						if ( (int) $key === (int) $index && (int) $item['seller_id'] === (int) $seller_id ) {
							$file = WKMP_UPLOAD_PATH . $order_id . '/' . $item['file_name'];

							if ( file_exists( $file ) ) {
								unlink( $file );
							}
							return false;
						}
						return true;
					},
					ARRAY_FILTER_USE_BOTH
				)
			);

			return $result;
		}

		/**
		 * Validate Files.
		 *
		 * @param array $files Files data.
		 *
		 * @return boolean
		 */
		public function wkmpsi_validate_files( $files ) {
			$allow     = array( 'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'ppt', 'pptx' );
			$allow     = get_option( '_wkmpsi_allowed_file_types' ) ? get_option( '_wkmpsi_allowed_file_types' ) : $allow;
			$allow     = array_map( 'trim', $allow );
			$error     = false;
			$file_name = $files['name'];

			if ( ! in_array( strtolower( substr( strrchr( $file_name, '.' ), 1 ) ), $allow, true ) ) {
				$error = true;
			}

			$size = $files['size'] / 1000;

			if ( get_option( '_wkmpsi_allowed_file_size', 5000 ) < $size ) {
				$error = true;
			}

			$content = file_get_contents( $files['tmp_name'] );

			if ( preg_match( '/\<\?php/i', $content ) ) {
				$error = true;
			}

			return $error;
		}

		/**
		 * Dismiss shipping notice.
		 */
		public function wkmp_pro_dismiss_front_shipping_notice() {
			$json = array(
				'success' => false,
				'message' => esc_html__( 'Security check failed!', 'wk-marketplace' ),
			);

			if ( check_ajax_referer( 'wkmp-front-nonce', 'wkmp_nonce', false ) && current_user_can( 'wk_marketplace_seller' ) ) {
				$seller_id = get_current_user_id();
				update_user_meta( $seller_id, '_wkmp_pro_seller_shipping_methods_updated', true );
				$json['success'] = true;
				$json['message'] = esc_html__( 'Shipping notice dismissed successfully!', 'wk-marketplace' );
			}

			wp_send_json( $json );
		}
	}
}
