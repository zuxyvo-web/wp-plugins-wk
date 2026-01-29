<?php
/**
 * WPML Compatibility scripts.
 *
 * @package Marketplace for WooCommerce
 * @version 6.1.0
 */

namespace WkMarketplacePro\Includes\Compatibility;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

if ( ! class_exists( 'WKMP_WPML_Compatibility' ) ) {
	/**
	 * Front hooks class.
	 *
	 * Class WKMP_WPML_Compatibility
	 *
	 * @package WkMarketplace\Includes\Compatibility
	 */
	class WKMP_WPML_Compatibility {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor.
		 */
		public function __construct() {
			add_filter( 'wpml_current_ls_language_url_endpoint', array( $this, 'wkmp_wpml_add_url_endpoint' ) );
			add_filter( 'wkmp_wcml_is_seller_page', array( $this, 'wkmp_wpml_is_translated_seller_page' ) );
			add_filter( 'wkmp_wcml_validate_seller_page', array( $this, 'wkmp_wpml_validate_for_translated_seller_page' ) );
			add_filter( 'wkmp_wcml_validate_main_page', array( $this, 'wkmp_wpml_validate_for_translated_main_page' ) );
			add_filter( 'wpml_translatable_user_meta_fields', array( $this, 'wkmp_wpml_allow_custom_user_meta_translatable' ) );
			add_filter( 'wkmp_seller_misc_settings', array( $this, 'wkmp_wpml_add_seller_allowed_translation_settings' ), 10, 2 );
			add_filter( 'wkmp_pro_admin_product_settings', array( $this, 'wkmp_wpml_add_seller_allow_product_translation' ) );
			add_filter( 'wkmp_update_seller_profile_url', array( $this, 'wkmp_wpml_update_translated_seller_profile_url' ), 10, 3 );

			add_filter( 'wkmp_validate_seller_collection_url', array( $this, 'wkmp_wpml_update_translated_seller_collection_url' ) );
			add_filter( 'wkmp_wcml_validate_is_seller_for_collection_page', array( $this, 'wkmp_wpml_validate_is_seller_mp_shortcode' ), 10, 4 );
			add_filter( 'wkmp_wcml_validate_seller_id_for_collection_page', array( $this, 'wkmp_wpml_validate_seller_id_mp_shortcode' ), 10, 3 );
			add_filter( 'wkmp_wcml_validate_is_seller_collection_page', array( $this, 'wkmp_wpml_validate_is_seller_collection_page' ), 10, 3 );

			add_filter( 'wkmp_wcml_validate_is_seller_for_store_page', array( $this, 'wkmp_wpml_validate_is_seller_store_page' ), 10, 4 );
			add_filter( 'wkmp_wcml_validate_seller_id_for_store_page', array( $this, 'wkmp_wpml_validate_seller_id_store_page' ), 10, 3 );
			add_filter( 'wkmp_wcml_validate_is_seller_store_page', array( $this, 'wkmp_wpml_validate_seller_is_store_page' ), 10, 3 );
			add_filter( 'wkmp_validate_current_lang_product_id', array( $this, 'wkmp_wpml_validate_current_lang_product_id' ) );
			add_filter( 'wkmp_wpml_get_top_3_products', array( $this, 'wkmp_wpml_validate_top_3_products_seller_dashboard' ) );
			add_filter( 'wkmp_wpml_seller_allowed_categories', array( $this, 'wkmp_wpml_get_translated_allowed_categories' ) );
			add_filter( 'wkmp_wpml_validate_product_terms', array( $this, 'wkmp_wpml_filter_for_current_lang_terms' ) );
			add_filter( 'wkmp_wpml_translated_attributes', array( $this, 'wkmp_wpml_get_translated_attributes' ) );
			add_filter( 'wkmp_wpml_translated_attribute_label', array( $this, 'wkmp_wpml_get_translated_attribute_label' ), 10, 2 );

			// Register order note as a WPML string when saved.
			add_action( 'wp_insert_comment', array( $this, 'wkmp_wpml_register_order_note_string' ), 10, 2 );
			add_action( 'edit_comment', array( $this, 'wkmp_wpml_register_order_note_string' ), 10, 2 );

			// Update product type on for translations after updating for main products.
			add_action( 'wkmp_after_seller_product_update', array( $this, 'wkmp_wpml_update_product_translations_type' ) );
		}

		/**
		 * Add the endpoint to the URL.
		 *
		 * @param string $url URL.
		 *
		 * @return string
		 */
		public function wkmp_wpml_add_url_endpoint( $url ) {
			global $wp;

			$query_vars     = $wp->query_vars;
			$store_endpoint = get_option( '_wkmp_store_endpoint', 'vendor-store' );

			if ( ! empty( $query_vars['pagename'] ) && ! empty( $query_vars['main_page'] ) ) {
				$url .= '?' . $store_endpoint . '=' . $query_vars['main_page'];
			} elseif ( $this->wkmp_wpml_is_translated_seller_page() ) {
				$store_endpoint  = get_option( '_wkmp_store_endpoint', 'vendor-store' );
				$url_parts       = explode( '/', $url );
				$shop_slug_param = end( $url_parts );
				$shop_param      = $url_parts[ count( $url_parts ) - 2 ];

				if ( ! empty( $store_endpoint ) && ! empty( $shop_param ) && ! empty( $shop_slug_param ) && $shop_param === $store_endpoint ) {
					array_pop( $url_parts ); // Remove the slug from the URL.
					array_pop( $url_parts ); // Remove the products endpoint from the URL.
					$url = implode( '/', $url_parts );
					$url = add_query_arg( $store_endpoint, $shop_slug_param, $url );
				}
			}

			return $url;
		}

		/**
		 * Check if page is translated seller page.
		 *
		 * @param bool $is_seller_page Is seller page.
		 *
		 * @return bool
		 */
		public function wkmp_wpml_is_translated_seller_page( $is_seller_page = false ) {
			global $post, $wkmarketplace;
			$original_post_id = empty( $post->ID ) ? 0 : icl_object_id( $post->ID, 'post', true, wpml_get_default_language() );
			$page_name        = empty( $original_post_id ) ? '' : get_post_field( 'post_name', $original_post_id );

			if ( ! empty( $page_name ) && $page_name === $wkmarketplace->seller_page_slug ) {
				$is_seller_page = true;
			}

			return $is_seller_page;
		}

		/**
		 * Validate for translated seller page.
		 *
		 * @param string $seller_page Seller page slug.
		 *
		 * @return string
		 */
		public function wkmp_wpml_validate_for_translated_seller_page( $seller_page = 'seller' ) {
			global $post;
			$original_post_id = empty( $post->ID ) ? 0 : icl_object_id( $post->ID, 'post', true, wpml_get_default_language() );
			return empty( $original_post_id ) ? $seller_page : get_post_field( 'post_name', $original_post_id );
		}

		/**
		 * Validate for translated seller profile page shop name.
		 *
		 * @param string $shop_name Seller page slug.
		 *
		 * @return string
		 */
		public function wkmp_wpml_validate_for_translated_main_page( $shop_name ) {
			if ( $this->wkmp_wpml_is_translated_seller_page() && empty( $shop_name ) ) {
				$store_endpoint = get_option( '_wkmp_store_endpoint', 'vendor-store' );
				$shop_name      = \WKPU_Updates::wkwc_get_request_data( $store_endpoint );
			}
			return $shop_name;
		}

		/**
		 * Allow custom user meta fields to be translatable.
		 *
		 * @param array $fields Fields.
		 *
		 * @return array
		 */
		public function wkmp_wpml_allow_custom_user_meta_translatable( $fields = array() ) {
			$fields = is_array( $fields ) ? $fields : array();

			$fields[] = 'shop_name';
			$fields[] = 'about_shop';
			$fields[] = 'wkmp_return_policy';
			$fields[] = 'wkmp_shipping_policy';
			$fields[] = 'wkmp_privacy_policy';

			return $fields;
		}

		/**
		 * Add seller allowed translation settings.
		 *
		 * @param array $form_fields Form fields.
		 * @param int   $seller_id   Seller Id.
		 *
		 * @return array
		 */
		public function wkmp_wpml_add_seller_allowed_translation_settings( $form_fields = array(), $seller_id = 0 ) {
			$form_fields['entry']['fields']['_wkmp_wcml_translate_product'] = array(
				'title'       => __( 'Translate Products', 'wk-marketplace' ),
				'type'        => 'section_start',
				'description' => esc_html__( 'Disabling this setting will not work if it is enabled globally from Product options in Marketplace settings.', 'wk-marketplace' ),
			);

			$form_fields['entry']['fields']['_wkmp_wcml_allow_product_translate'] = array(
				'type'        => 'checkbox',
				'label'       => esc_html__( 'Allow the vendor to translate their products using WPML', 'wk-marketplace' ),
				'description' => esc_html__( 'If Checked, Vendor can translate their products from their backend dashboard.', 'wk-marketplace' ),
				'value'       => get_user_meta( $seller_id, '_wkmp_wcml_allow_product_translate', true ),
			);

			return $form_fields;
		}

		/**
		 * Add seller allow product translation settings.
		 *
		 * @param array $fields Fields.
		 *
		 * @return array
		 */
		public function wkmp_wpml_add_seller_allow_product_translation( $fields = array() ) {
			$fields['entry']['fields']['_wkmp_wcml_allow_product_translate'] = array(
				'type'        => 'checkbox',
				'label'       => esc_html__( 'Allow all vendors to translate their products using WPML', 'wk-marketplace' ),
				'description' => esc_html__( 'If Checked, Vendor can translate their products from their backend dashboard.', 'wk-marketplace' ),
				'value'       => get_option( '_wkmp_wcml_allow_product_translate', false ),
			);

			return $fields;
		}

		/**
		 * Update translated seller profile URL.
		 *
		 * @param string $url       URL.
		 * @param int    $seller_id Seller ID.
		 * @param string $shop_slug Shop slug.
		 *
		 * @return string
		 */
		public function wkmp_wpml_update_translated_seller_profile_url( $url, $seller_id, $shop_slug ) {
			$url_parts       = explode( '/', $url );
			$shop_slug_param = end( $url_parts );

			if ( $shop_slug === $shop_slug_param && $seller_id > 0 ) {
				$store_endpoint = get_option( '_wkmp_store_endpoint', 'vendor-store' );

				array_pop( $url_parts ); // Remove the slug from the URL.
				$url = implode( '/', $url_parts );
				$url = add_query_arg( $store_endpoint, $shop_slug, $url );
			}

			return $url;
		}

		/**
		 * Update translated seller collection URL.
		 *
		 * @param string $url URL.
		 *
		 * @return string
		 */
		public function wkmp_wpml_update_translated_seller_collection_url( $url ) {
			$product_endpoint = get_option( '_wkmp_seller_product_endpoint', 'vendor-products' );
			$url_parts        = explode( '/', $url );
			$shop_slug_param  = end( $url_parts );
			$product_param    = $url_parts[ count( $url_parts ) - 2 ];

			if ( ! empty( $product_endpoint ) && ! empty( $product_param ) && ! empty( $shop_slug_param ) && $product_param === $product_endpoint ) {
				array_pop( $url_parts ); // Remove the slug from the URL.
				array_pop( $url_parts ); // Remove the products endpoint from the URL.
				$url = implode( '/', $url_parts );
				$url = add_query_arg( $product_endpoint, $shop_slug_param, $url );
			}

			return $url;
		}

		/**
		 * Validate is seller for marketplace shortcode for collection page.
		 *
		 * @param bool   $is_seller Is seller.
		 * @param int    $product_endpoint Product endpoint.
		 * @param object $marketplace Marketplace object.
		 * @param int    $seller_id Seller ID.
		 *
		 * @return bool
		 */
		public function wkmp_wpml_validate_is_seller_mp_shortcode( $is_seller, $product_endpoint, $marketplace, $seller_id ) {
			$shop_slug = get_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id );
			$shop_slug = empty( $shop_slug ) ? \WKPU_Updates::wkwc_get_request_data( $product_endpoint ) : $shop_slug;

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id, $shop_slug, 5 );
				$seller_id = $marketplace->wkmp_get_seller_id_by_shop_address( $shop_slug );
				$is_seller = $marketplace->wkmp_user_is_seller( $seller_id );
			}

			return $is_seller;
		}

		/**
		 * Validate seller id for marketplace shortcode for collection page.
		 *
		 * @param int    $seller_id Seller ID.
		 * @param int    $store_endpoint Product endpoint.
		 * @param object $marketplace Marketplace object.
		 *
		 * @return int
		 */
		public function wkmp_wpml_validate_seller_id_mp_shortcode( $seller_id, $store_endpoint, $marketplace ) {
			$shop_slug = get_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id );
			$shop_slug = empty( $shop_slug ) ? \WKPU_Updates::wkwc_get_request_data( $store_endpoint ) : $shop_slug;

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id, $shop_slug, 5 );
				$seller_id = $marketplace->wkmp_get_seller_id_by_shop_address( $shop_slug );
			}

			return $seller_id;
		}

		/**
		 * Validate is seller collection page.
		 *
		 * @param bool $is_collection_page Is collection page.
		 * @param int  $product_endpoint Product endpoint.
		 * @param int  $seller_id Seller ID.
		 *
		 * @return bool
		 */
		public function wkmp_wpml_validate_is_seller_collection_page( $is_collection_page, $product_endpoint, $seller_id ) {
			$shop_slug = \WKPU_Updates::wkwc_get_request_data( $product_endpoint );

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id, $shop_slug, 5 );
				$is_collection_page = true;
			} else {
				delete_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id );
			}

			if ( ! $is_collection_page ) {
				$shop_slug          = get_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id );
				$is_collection_page = ! empty( $shop_slug );
			}

			return $is_collection_page;
		}

		/**
		 * Validate is seller for marketplace shortcode on seller store page.
		 *
		 * @param bool   $is_seller Is seller.
		 * @param int    $store_endpoint Product endpoint.
		 * @param object $marketplace Marketplace object.
		 * @param int    $seller_id Seller ID.
		 *
		 * @return bool
		 */
		public function wkmp_wpml_validate_is_seller_store_page( $is_seller, $store_endpoint, $marketplace, $seller_id ) {
			$shop_slug = get_transient( 'wkmp_seller_store_shop_slug_' . $seller_id );
			$shop_slug = empty( $shop_slug ) ? \WKPU_Updates::wkwc_get_request_data( $store_endpoint ) : $shop_slug;

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_store_shop_slug_' . $seller_id, $shop_slug, 5 );
				$seller_id = $marketplace->wkmp_get_seller_id_by_shop_address( $shop_slug );
				$is_seller = $marketplace->wkmp_user_is_seller( $seller_id );
			}

			return $is_seller;
		}

		/**
		 * Validate seller id for marketplace shortcode on seller profile page.
		 *
		 * @param int    $seller_id Seller ID.
		 * @param int    $product_endpoint Product endpoint.
		 * @param object $marketplace Marketplace object.
		 *
		 * @return int
		 */
		public function wkmp_wpml_validate_seller_id_store_page( $seller_id, $product_endpoint, $marketplace ) {
			$shop_slug = get_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id );
			$shop_slug = empty( $shop_slug ) ? \WKPU_Updates::wkwc_get_request_data( $product_endpoint ) : $shop_slug;

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_collection_shop_slug_' . $seller_id, $shop_slug, 5 );
				$seller_id = $marketplace->wkmp_get_seller_id_by_shop_address( $shop_slug );
			}

			return $seller_id;
		}

		/**
		 * Validate is seller store page.
		 *
		 * @param bool $is_store_page Is Store page.
		 * @param int  $store_endpoint Store endpoint.
		 * @param int  $seller_id Seller ID.
		 *
		 * @return bool
		 */
		public function wkmp_wpml_validate_seller_is_store_page( $is_store_page, $store_endpoint, $seller_id ) {
			$shop_slug = \WKPU_Updates::wkwc_get_request_data( $store_endpoint );

			if ( ! empty( $shop_slug ) ) {
				set_transient( 'wkmp_seller_store_shop_slug_' . $seller_id, $shop_slug, 5 );
				$is_store_page = true;
			} else {
				delete_transient( 'wkmp_seller_store_shop_slug_' . $seller_id );
			}

			if ( ! $is_store_page ) {
				$shop_slug     = get_transient( 'wkmp_seller_store_shop_slug_' . $seller_id );
				$is_store_page = ! empty( $shop_slug );
			}

			return $is_store_page;
		}

		/**
		 * Validate current language product ID.
		 *
		 * @param int $product_id Product ID.
		 *
		 * @return int
		 */
		public function wkmp_wpml_validate_current_lang_product_id( $product_id ) {
			global $sitepress;
			$current_lang = $sitepress->get_current_language(); // Save current language.

			// Get translated product ID.
			return wpml_object_id_filter( $product_id, 'product', false, $current_lang );
		}

		/**
		 * Validate current language order items.
		 *
		 * @param array $order_items Order items.
		 *
		 * @return array
		 */
		public function wkmp_wpml_validate_top_3_products_seller_dashboard( $order_items ) {
			if ( ! empty( $order_items ) && is_array( $order_items ) ) {
				foreach ( $order_items as $key => $item ) {
					$order_items[ $key ]->ID = $this->wkmp_wpml_validate_current_lang_product_id( $item->ID );
				}

				$result = array();

				foreach ( $order_items as $key => $value ) {
					$id    = $value->ID;
					$sales = $value->sales;
					$total = $value->Total;

					if ( isset( $result[ $id ] ) ) {
						$result[ $id ]->sales += $sales;
						$result[ $id ]->Total += $total;
					} else {
						$result[ $id ] = $value;
					}
				}

				$order_items = array_values( $result );
			}

			return $order_items;
		}

		/**
		 * Register order note string for WPML.
		 *
		 * @param int    $comment_id Comment ID.
		 * @param object $comment Comment object.
		 */
		public function wkmp_wpml_register_order_note_string( $comment_id, $comment ) {
			if ( 'order_note' === $comment->comment_type ) {
				$note = $comment->comment_content;
				if ( ! empty( $note ) ) {
					$string_name = 'order_note_' . $comment_id;
					do_action( 'wpml_register_single_string', 'woocommerce', $string_name, $comment->comment_content );
				}
			}
		}

		/**
		 * Get translated allowed categories.
		 *
		 * @param array $allowed_categories Allowed categories.
		 *
		 * @return array
		 */
		public function wkmp_wpml_get_translated_allowed_categories( $allowed_categories ) {
			$allowed_categories = empty( $allowed_categories ) ? array() : $allowed_categories;
			$translated_cats    = array();

			foreach ( $allowed_categories as $product_cat ) {
				$wc_term = get_term_by( 'slug', $product_cat, 'product_cat' );

				if ( $wc_term instanceof \WP_Term ) {
					$translated_term_id = apply_filters( 'wpml_object_id', $wc_term->term_id, 'product_cat', false, ICL_LANGUAGE_CODE );

					if ( $translated_term_id ) {
						$translated_term   = get_term( $translated_term_id, 'product_cat' );
						$translated_cats[] = $translated_term->slug;
					}
				}
			}

			return empty( $translated_cats ) ? $allowed_categories : $translated_cats;
		}

		/**
		 * Get current language terms and remove others.
		 *
		 * @param array $terms Allowed Terms.
		 *
		 * @return array
		 */
		public function wkmp_wpml_filter_for_current_lang_terms( $terms ) {
			foreach ( $terms as $key => $wc_term ) {
				$term_id = ( $wc_term instanceof \WP_Term ) ? $wc_term->term_id : 0;
				if ( $term_id ) {
					$translated_term_id = apply_filters( 'wpml_object_id', $term_id, 'product_cat', false, ICL_LANGUAGE_CODE );
					if ( $term_id !== $translated_term_id ) {
						unset( $terms[ $key ] );
					}
				}
			}
			return $terms;
		}

		/**
		 * Get translated attributes.
		 *
		 * @param array $attributes Attributes Array.
		 *
		 * @return array
		 */
		public function wkmp_wpml_get_translated_attributes( $attributes ) {
			$attribute_taxonomies = get_taxonomies(
				array(
					'object_type' => array( 'product' ),
				),
				'objects'
			);

			if ( ! empty( $attributes ) && ! empty( $attribute_taxonomies ) ) {
				foreach ( $attributes as $key => $attribute ) {
					$attribute_name = 'pa_' . $attribute->attribute_name;
					$wc_taxonomy    = $attribute_taxonomies[ $attribute_name ];

					if ( $wc_taxonomy instanceof \WP_Taxonomy ) {
						$attributes[ $key ]->attribute_label = $wc_taxonomy->labels->singular_name;
					}
				}
			}

			return $attributes;
		}

		/**
		 * Get translated attribute label.
		 *
		 * @param string $attribute_label Attribute Label.
		 * @param string $attribute_name Attribute name.
		 *
		 *  @return string
		 */
		public function wkmp_wpml_get_translated_attribute_label( $attribute_label, $attribute_name ) {
			if ( ! empty( $attribute_name ) ) {
				$attribute_taxonomies = get_taxonomies(
					array(
						'object_type' => array( 'product' ),
					),
					'objects'
				);

				$wc_taxonomy = $attribute_taxonomies[ $attribute_name ];

				if ( $wc_taxonomy instanceof \WP_Taxonomy ) {
					$attribute_label = $wc_taxonomy->labels->singular_name;
				}
			}

			return $attribute_label;
		}

		/**
		 * Update translations product types.
		 *
		 * @param int $original_product_id Original product ID.
		 */
		public function wkmp_wpml_update_product_translations_type( $original_product_id ) {
			$cpt_type     = apply_filters( 'wpml_element_type', get_post_type( $original_product_id ) );
			$trid         = apply_filters( 'wpml_element_trid', false, $original_product_id, $cpt_type );
			$translations = apply_filters( 'wpml_get_element_translations', array(), $trid, $cpt_type );

			if ( ! empty( $translations ) && is_array( $translations ) ) {
				foreach ( $translations as $translation ) {
					if ( ! empty( $translation->element_id ) && intval( $translation->element_id ) !== intval( $original_product_id ) ) {
						$translated_product = wc_get_product( $translation->element_id );
						if ( $translated_product instanceof \WC_Product ) {
							$original_product = wc_get_product( $original_product_id );

							$original_type   = ( $original_product instanceof \WC_Product ) ? $original_product->get_type() : 'simple';
							$translated_type = $translated_product->get_type();

							if ( ! empty( $original_type ) && $translated_type !== $original_type ) {
								wp_set_object_terms( $translated_product->get_id(), $original_type, 'product_type', false );
							}
						}
					}
				}
			}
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
