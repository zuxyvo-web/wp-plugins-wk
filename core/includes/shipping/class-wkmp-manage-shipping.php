<?php
/**
 * Manage shipping Handler.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

namespace WkMarketplace\Includes\Shipping;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Manage_Shipping' ) ) {
	/**
	 * Class WKMP_Manage_Shipping
	 *
	 * @package WkMarketplace\Includes\Shipping
	 */
	class WKMP_Manage_Shipping {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * WKMP_Manage_Shipping constructor.
		 */
		public function __construct() {
			if ( ! is_admin() && 'disabled' !== get_option( 'woocommerce_ship_to_countries', false ) && 'marketplace' === get_option( 'wkmp_shipping_option', 'woocommerce' ) ) {
				add_filter( 'woocommerce_cart_shipping_packages', array( $this, 'wkmp_cart_shipping_packages' ), 99 );
				add_filter( 'woocommerce_shipping_package_name', array( $this, 'wkmp_change_package_name' ), 999, 3 );
				add_filter( 'wk_mp_modify_shipping_session', array( $this, 'wkmp_custom_shipping_in_session' ) );
				add_filter( 'wkmp_shipping_session_seller_id', array( $this, 'wkmp_extract_numeric_seller_id' ) );
				add_filter( 'woocommerce_checkout_create_order_shipping_item', array( $this, 'wkmp_add_shipping_item_meta' ), 10, 4 );
				add_filter( 'woocommerce_package_rates', array( $this, 'wkmp_shipping_rate_handler' ), 10, 2 );
				add_filter( 'wkmp_get_seller_shipping_zones', array( $this, 'wkmp_get_all_vendor_shipping_zone_ids' ), 10, 2 );
			}
		}

		/**
		 * Method wkmp_cart_shipping_packages
		 *
		 * @param array $packages Shipping packages.
		 *
		 * @hooked 'woocommerce_cart_shipping_packages' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_cart_shipping_packages( $packages ) {
			global $wkmarketplace;

			$vendor_items = array();
			$product_ids  = array();

			foreach ( $packages as $package ) {
				if ( ! empty( $package['contents'] ) && is_array( $package['contents'] ) ) {
					foreach ( $package['contents'] as $content ) {
						$product_ids[] = empty( $content['product_id'] ) ? 0 : $content['product_id'];
					}
				}
			}

			foreach ( WC()->cart->get_cart() as $item ) {
				$product_id = intval( $item['product_id'] );
				if ( ! in_array( $product_id, array_map( 'intval', $product_ids ), true ) ) {
					continue;
				}
				$author = get_post_field( 'post_author', $product_id );

				if ( ! $wkmarketplace->wkmp_user_is_seller( $author ) ) {
					$first_admin_id = $wkmarketplace->wkmp_get_first_admin_user_id();

					$vendor_items[ $first_admin_id ][ $product_id ] = $item;
				} else {
					$vendor_items[ $author ][ $product_id ] = $item;
				}
			}

			$packages = array();

			foreach ( $vendor_items as $items ) {
				$packages[] = array(
					'contents'        => $items,
					'contents_cost'   => array_sum( wp_list_pluck( $items, 'line_total' ) ),
					'applied_coupons' => WC()->cart->applied_coupons,
					'destination'     => array(
						'country'   => WC()->customer->get_shipping_country(),
						'state'     => WC()->customer->get_shipping_state(),
						'postcode'  => WC()->customer->get_shipping_postcode(),
						'city'      => WC()->customer->get_shipping_city(),
						'address'   => WC()->customer->get_shipping_address(),
						'address_2' => WC()->customer->get_shipping_address_2(),
					),
				);
			}

			return $packages;
		}

		/**
		 * Method wkmp_change_package_name
		 *
		 * @param string $package_name Package name.
		 * @param array  $idx Ids array.
		 * @param array  $package Package.
		 *
		 * @hooked 'woocommerce_shipping_package_name' Filter hook.
		 *
		 * @return string
		 */
		public function wkmp_change_package_name( $package_name, $idx, $package ) {
			global $wkmarketplace;

			if ( ! empty( $package['contents'] ) ) {
				$product_ids      = array_keys( $package['contents'] );
				$first_product_id = count( $product_ids ) > 0 ? $product_ids[0] : 0;

				if ( $first_product_id > 0 ) {
					$post_author  = get_post_field( 'post_author', $first_product_id );
					$is_seller    = $wkmarketplace->wkmp_user_is_seller( $post_author );
					$seller_name  = $is_seller ? get_the_author_meta( 'shop_name', $post_author ) : esc_html__( 'Admin', 'wk-marketplace' );
					$package_name = wp_sprintf( /* Translators: %s: Seller name. */ esc_html__( 'Shipping: %s', 'wk-marketplace' ), $seller_name );
				}
			}

			return $package_name;
		}

		/**
		 * Method wkmp_custom_shipping_in_session
		 *
		 * @param array $ship_sess Shipping session.
		 *
		 * @hooked 'wk_mp_modify_shipping_session' filter hook.
		 *
		 * @return array
		 */
		public function wkmp_custom_shipping_in_session( $ship_sess ) {
			$custom_chosen_shippings = WC()->session->get( 'wkmp_custom_chosen_shipping', array() );
			$ship_sess               = empty( $custom_chosen_shippings ) ? $ship_sess : $custom_chosen_shippings;
			WC()->session->__unset( 'wkmp_custom_chosen_shipping' );

			return $ship_sess;
		}

		/**
		 * Method wkwc_extract_numeric_seller_id
		 *
		 * @param string $sess_seller_id Seller id.
		 *
		 * @return int
		 */
		public function wkmp_extract_numeric_seller_id( $sess_seller_id ) {
			if ( ! is_numeric( $sess_seller_id ) ) {
				$sess_seller_keys = explode( '_', $sess_seller_id );
				$sess_seller_id   = empty( $sess_seller_keys ) ? 0 : end( $sess_seller_keys );
			}

			return $sess_seller_id;
		}

		/**
		 * Method wkmp_add_shipping_item_meta
		 *
		 * @param Object    $item item.
		 * @param string    $package_key Package key.
		 * @param array     $package Shipping package.
		 * @param \WC_Order $order  Order object.
		 *
		 * @hooked 'woocommerce_checkout_create_order_shipping_item' Action hook.
		 *
		 * @return object
		 */
		public function wkmp_add_shipping_item_meta( $item, $package_key, $package, $order ) {
			global $wkmarketplace;

			if ( ! empty( $package['contents'] ) && $order instanceof \WC_Order ) {
				$product_ids      = array_keys( $package['contents'] );
				$first_product_id = count( $product_ids ) > 0 ? $product_ids[0] : 0;

				if ( $first_product_id > 0 ) {
					$post_author = get_post_field( 'post_author', $first_product_id );
					$is_seller   = $wkmarketplace->wkmp_user_is_seller( $post_author );

					if ( $is_seller ) {
						$shop_name = get_the_author_meta( 'shop_name', $post_author );

						if ( empty( $shop_name ) ) {
							$first_name = get_the_author_meta( 'first_name', $post_author );
							$first_name = empty( $first_name ) ? get_the_author_meta( 'billing_first_name', $post_author ) : $first_name;
							$first_name = empty( $first_name ) ? get_the_author_meta( 'shipping_first_name', $post_author ) : $first_name;

							if ( ! empty( $first_name ) ) {
								$last_name = get_the_author_meta( 'last_name', $post_author );
								$last_name = empty( $last_name ) ? get_the_author_meta( 'billing_last_name', $post_author ) : $last_name;
								$last_name = empty( $last_name ) ? get_the_author_meta( 'shipping_last_name', $post_author ) : $last_name;

								$shop_name = $first_name . ' ' . $last_name;
							}
						}
						$item->update_meta_data( 'Store name', $shop_name );
						$item->update_meta_data( '_wkmp_seller_id', $post_author );
					}
				}
			}
			return $item;
		}

		/**
		 * Function to iterate through all packages.
		 *
		 * @param array $rates Rates array.
		 * @param array $package Package rates.
		 */
		public function wkmp_shipping_rate_handler( $rates, $package ) {
			global $wkmarketplace;
			$seller_ids = array();

			foreach ( $package['contents'] as $values ) {
				$product_id = $values['product_id'];
				$seller_id  = get_post_field( 'post_author', $product_id );

				if ( isset( $values[ "assigned-seller-$product_id" ] ) ) {
					$seller_id = $values[ "assigned-seller-$product_id" ];
				}

				if ( ! in_array( $seller_id, $seller_ids, true ) ) {
					$seller_ids[] = $seller_id;
				}
			}

			$seller_ids = apply_filters( 'wkmp_shipping_seller_id', $seller_ids );
			$seller_id  = empty( $seller_ids ) ? 0 : $seller_ids[0];

			if ( ! $wkmarketplace->wkmp_user_is_seller( $seller_id ) ) {
				return $rates;
			}

			$country          = strtoupper( wc_clean( $package['destination']['country'] ) );
			$state            = strtoupper( wc_clean( $package['destination']['state'] ) );
			$postcode         = wc_normalize_postcode( wc_clean( $package['destination']['postcode'] ) );
			$cache_key        = \WC_Cache_Helper::get_cache_prefix( 'shipping_zones' ) . 'wc_shipping_zone_' . md5( sprintf( '%s+%s+%s+%s', $country, $state, $postcode, $seller_id ) );
			$matching_zone_id = wp_cache_get( $cache_key, 'shipping_zones' );

			wp_cache_delete( $cache_key, 'shipping_zones' );

			if ( empty( $matching_zone_id ) && ! empty( $seller_id ) ) {
				$matching_zone_id = $this->wkmp_get_zone_id_from_package( $package, $seller_id );
				wp_cache_set( $cache_key, $matching_zone_id, 'shipping_zones' );
			}

			if ( empty( $matching_zone_id ) ) {
				$matching_zone_id = 0;
			}

			$zone             = new \WC_Shipping_Zone( $matching_zone_id );
			$shipping_methods = $zone->get_shipping_methods( true );

			$chosen_shipping_method = WC()->session->get( 'chosen_shipping_methods', array() );
			$custom_chosen_shipping = WC()->session->get( 'wkmp_custom_chosen_shipping', array() );
			$shipping_rates         = array();

			foreach ( $shipping_methods as $shipping_method ) {
				if ( ( ! $shipping_method->supports( 'shipping-zones' ) || $shipping_method->get_instance_id() ) ) {
					$shipping_rates += $shipping_method->get_rates_for_package( $package ); // + instead of array_merge maintains numeric keys.
				}
			}

			foreach ( $shipping_rates as $ship_key => $ship_rate ) {
				$ship_keys        = explode( ':', $ship_key );
				$ship_method_slug = count( $ship_keys ) > 0 ? $ship_keys[0] : $ship_key;

				if ( in_array( $ship_key, $chosen_shipping_method, true ) ) {
					$custom_chosen_shipping[ $ship_method_slug . '_' . $seller_id ] = array(
						'cost'  => $ship_rate->get_cost(),
						'title' => $ship_rate->get_label(),
					);
				}
			}

			WC()->session->set( 'wkmp_custom_chosen_shipping', $custom_chosen_shipping );

			return $shipping_rates;
		}

		/**
		 * Function for getting zone id.
		 *
		 * @param array $package Package array.
		 * @param array $seller_ids Seller ids.
		 *
		 * @return string
		 */
		public function wkmp_get_zone_id_from_package( $package, $seller_ids = array() ) {
			global $wpdb;
			$seller_ids = is_array( $seller_ids ) ? $seller_ids : array( $seller_ids );
			$country    = strtoupper( wc_clean( $package['destination']['country'] ) );
			$state      = strtoupper( wc_clean( $package['destination']['state'] ) );
			$continent  = strtoupper( wc_clean( WC()->countries->get_continent_code_for_country( $country ) ) );
			$postcode   = wc_normalize_postcode( wc_clean( $package['destination']['postcode'] ) );

			// Work out criteria for our zone search.
			$criteria   = array();
			$criteria[] = $wpdb->prepare( "( ( location_type = 'country' AND location_code = %s )", $country );
			$criteria[] = $wpdb->prepare( "OR ( location_type = 'state' AND location_code = %s )", $country . ':' . $state );
			$criteria[] = $wpdb->prepare( "OR ( location_type = 'continent' AND location_code = %s )", $continent );
			$criteria[] = 'OR ( location_type IS NULL ) )';

			// Postcode range and wild card matching.
			$postcode_locations = $wpdb->get_results( "SELECT zone_id, location_code FROM {$wpdb->prefix}woocommerce_shipping_zone_locations WHERE location_type = 'postcode';" );

			if ( $postcode_locations ) {
				$zone_postcode_rules = array_map( 'absint', wp_list_pluck( $postcode_locations, 'zone_id' ) );
				$matches             = wc_postcode_location_matcher( $postcode, $postcode_locations, 'zone_id', 'location_code', $country );
				$do_not_match        = array_unique( array_diff( $zone_postcode_rules, array_keys( $matches ) ) );

				if ( ! empty( $do_not_match ) ) {
					$do_not_match_str = implode( ',', $do_not_match );
					$criteria[]       = $wpdb->prepare( 'AND zones.zone_id NOT IN (%1s)', $do_not_match_str );
				}
			}

			$seller_ids_str = implode( ',', $seller_ids );
			$criteria_str   = implode( ' ', $criteria );

			// Get matching zones.
			$query = $wpdb->prepare(
				"SELECT zones.zone_id FROM {$wpdb->prefix}woocommerce_shipping_zones as zones LEFT OUTER JOIN
			{$wpdb->prefix}woocommerce_shipping_zone_locations as locations ON zones.zone_id = locations.zone_id AND location_type != 'postcode'
			JOIN {$wpdb->prefix}mpseller_meta as my_zones on zones.zone_id = my_zones.zone_id and my_zones.seller_id IN ( %1s )
			WHERE %2s  ORDER BY zone_order ASC LIMIT 1",
				stripslashes( $seller_ids_str ),
				stripslashes( $criteria_str )
			);

			return $wpdb->get_var( stripslashes_deep( $query ) ); // phpcs:ignore.
		}

		/**
		 * Method wkmp_get_all_vendor_shipping_zone_ids.
		 *
		 * @param array $zone_ids Zone IDs.
		 * @param int   $seller_id Seller ID.
		 *
		 * @return array
		 */
		public function wkmp_get_all_vendor_shipping_zone_ids( $zone_ids, $seller_id ) {
			global $wpdb;

			$res = $wpdb->get_col( $wpdb->prepare( "SELECT zone_id FROM {$wpdb->prefix}mpseller_meta WHERE seller_id = %d", $seller_id ) );

			return empty( $res ) ? $zone_ids : $res;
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
	}
}
