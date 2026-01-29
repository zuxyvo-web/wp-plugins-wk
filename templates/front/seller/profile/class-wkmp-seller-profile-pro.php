<?php
/**
 * Seller profile form.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.6.0
 */

namespace WkMarketplacePro\Templates\Front\Seller\Profile;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Profile_Pro' ) ) {
	/**
	 * Seller profile class.
	 */
	class WKMP_Seller_Profile_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor of the class.
		 *
		 * @return void
		 */
		public function __construct() {
			add_action( 'wkmp_after_shop_tab_content', array( $this, 'wkmp_pro_seller_profile_fields' ), 10, 2 );
			add_action( 'mkt_before_seller_review_data', array( $this, 'wkmp_pro_seller_show_profile_policies' ) );
			add_action( 'wkmp_show_custom_profile_page', array( $this, 'wkmp_pro_seller_show_new_profile_view' ) );

			add_filter( 'wkmp_seller_default_meta_fields', array( $this, 'wkmp_pro_insert_seller_meta_keys' ) );
			add_filter( 'wkmp_return_parsed_seller_info', array( $this, 'wkmp_pro_get_seller_info' ), 10, 3 );
			add_filter( 'wkmp_show_legacy_seller_profile_view', array( $this, 'wkmp_pro_enable_new_profile_layout' ) );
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
		 * Add seller meta keys to the default meta keys array.
		 *
		 * @param array $meta_keys Default meta keys.
		 *
		 * @return array
		 */
		public function wkmp_pro_insert_seller_meta_keys( $meta_keys = array() ) {
			array_push( $meta_keys, 'wkmp_return_policy', 'wkmp_shipping_policy', 'wkmp_privacy_policy', '_wkmp_pro_seller_fulfillment_image', '_wkmp_pro_seller_fulfillment_id', '_wkmp_pro_seller_fulfillment_text', '_wkmp_pro_seller_fulfillment_enabled' );

			return $meta_keys;
		}

		/**
		 * Modify the seller information array to include additional seller meta keys.
		 *
		 * @param array $seller_info Seller information.
		 * @param int   $seller_id Seller ID.
		 * @param array $posted_data Posted data.
		 *
		 * @return array
		 */
		public function wkmp_pro_get_seller_info( $seller_info, $seller_id, $posted_data ) {
			$user_meta = get_user_meta( $seller_id );

			$seller_info['wkmp_return_policy']   = empty( $posted_data['wkmp_return_policy'] ) ? apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_return_policy', $seller_id ), 'wkmp_return_policy', $seller_id ) : $posted_data['wkmp_return_policy'];
			$seller_info['wkmp_shipping_policy'] = empty( $posted_data['wkmp_shipping_policy'] ) ? apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_shipping_policy', $seller_id ), 'wkmp_shipping_policy', $seller_id ) : $posted_data['wkmp_shipping_policy'];
			$seller_info['wkmp_privacy_policy']  = empty( $posted_data['wkmp_privacy_policy'] ) ? apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_privacy_policy', $seller_id ), 'wkmp_privacy_policy', $seller_id ) : $posted_data['wkmp_privacy_policy'];

			$seller_info['_wkmp_pro_seller_fulfillment_enabled'] = empty( $posted_data['_wkmp_pro_seller_fulfillment_enabled'] ) ? ( empty( $user_meta['_wkmp_pro_seller_fulfillment_enabled'][0] ) ? '' : $user_meta['_wkmp_pro_seller_fulfillment_enabled'][0] ) : $posted_data['_wkmp_pro_seller_fulfillment_enabled'];
			$seller_info['_wkmp_pro_seller_fulfillment_text']    = empty( $posted_data['_wkmp_pro_seller_fulfillment_text'] ) ? ( empty( $user_meta['_wkmp_pro_seller_fulfillment_text'][0] ) ? '' : $user_meta['_wkmp_pro_seller_fulfillment_text'][0] ) : $posted_data['_wkmp_pro_seller_fulfillment_text'];
			$seller_info['_wkmp_pro_seller_fulfillment_id']      = empty( $user_meta['_wkmp_pro_seller_fulfillment_id'][0] ) ? ( empty( $posted_data['_wkmp_pro_seller_fulfillment_id'] ) ? '' : $posted_data['_wkmp_pro_seller_fulfillment_id'] ) : $user_meta['_wkmp_pro_seller_fulfillment_id'][0];

			$fulfillment_file = wp_get_attachment_image_src( $seller_info['_wkmp_pro_seller_fulfillment_id'], array( 133, 33 ) );

			$seller_info['_wkmp_pro_seller_fulfillment_image'] = WKMP_PLUGIN_URL . 'assets/images/shop-logo.png';

			if ( ! empty( $fulfillment_file ) && ! empty( $fulfillment_file[0] ) ) {
				$seller_info['_wkmp_pro_seller_fulfillment_image'] = $fulfillment_file[0];
			}

			return $seller_info;
		}

		/**
		 * Add seller profile fields to the shop tab.
		 *
		 * @param object $seller_info Seller information.
		 * @param object $profile_data Seller profile data.
		 */
		public function wkmp_pro_seller_profile_fields( $seller_info, $profile_data ) {
			$return_policy   = empty( $profile_data['wkmp_return_policy'] ) ? get_the_author_meta( 'wkmp_return_policy', $seller_info['wkmp_seller_id'] ) : $profile_data['wkmp_return_policy'];
			$shipping_policy = empty( $profile_data['wkmp_shipping_policy'] ) ? get_the_author_meta( 'wkmp_shipping_policy', $seller_info['wkmp_seller_id'] ) : $profile_data['wkmp_shipping_policy'];
			$privacy_policy  = empty( $profile_data['wkmp_privacy_policy'] ) ? get_the_author_meta( 'wkmp_privacy_policy', $seller_info['wkmp_seller_id'] ) : $profile_data['wkmp_privacy_policy'];
			?>
			<div class="form-group">
				<label for="return-policy"><?php esc_html_e( 'Return Policy', 'wk-marketplace' ); ?></label>
			<?php
			$settings = array(
				'media_buttons'    => true,
				'textarea_name'    => 'wkmp_return_policy',
				'textarea_rows'    => get_option( 'default_post_edit_rows', 10 ),
				'tabindex'         => '',
				'editor_class'     => 'backend',
				'teeny'            => false,
				'dfw'              => false,
				'tinymce'          => true,
				'quicktags'        => false,
				'drag_drop_upload' => true,
			);

			$content = '';

			if ( ! empty( $return_policy ) ) {
				$content = html_entity_decode( wp_unslash( $return_policy ) );
			}
			wp_editor( $content, 'wkmp_return_policy', $settings );
			?>
			</div>

			<div class="form-group">
				<label for="shipping-policy"><?php esc_html_e( 'Shipping Policy', 'wk-marketplace' ); ?></label>
				<?php
				$settings = array(
					'media_buttons'    => true,
					'textarea_name'    => 'wkmp_shipping_policy',
					'textarea_rows'    => get_option( 'default_post_edit_rows', 10 ),
					'tabindex'         => '',
					'editor_class'     => 'backend',
					'teeny'            => false,
					'dfw'              => false,
					'tinymce'          => true,
					'quicktags'        => false,
					'drag_drop_upload' => true,
				);

				$content = '';

				if ( ! empty( $shipping_policy ) ) {
					$content = html_entity_decode( wp_unslash( $shipping_policy ) );
				}
				wp_editor( $content, 'wkmp_shipping_policy', $settings );
				?>
			</div>

			<div class="form-group">
				<label for="privacy-policy"><?php esc_html_e( 'Privacy Policy', 'wk-marketplace' ); ?></label>
				<?php
				$settings = array(
					'media_buttons'    => true,
					'textarea_name'    => 'wkmp_privacy_policy',
					'textarea_rows'    => get_option( 'default_post_edit_rows', 10 ),
					'tabindex'         => '',
					'editor_class'     => 'backend',
					'teeny'            => false,
					'dfw'              => false,
					'tinymce'          => true,
					'quicktags'        => false,
					'drag_drop_upload' => true,
				);

				$content = '';

				if ( ! empty( $privacy_policy ) ) {
					$content = html_entity_decode( wp_unslash( $privacy_policy ) );
				}
				wp_editor( $content, 'wkmp_privacy_policy', $settings );
				?>
			</div>
				<?php
		}

		/**
		 * Show seller profile policies on the return to shop page.
		 *
		 * @param object $seller_info Seller information.
		 */
		public function wkmp_pro_seller_show_profile_policies( $seller_info = array() ) {
			$wkmp_return_policy   = apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_return_policy', $seller_info->ID ), 'wkmp_return_policy', $seller_info->ID );
			$wkmp_shipping_policy = apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_shipping_policy', $seller_info->ID ), 'wkmp_shipping_policy', $seller_info->ID );
			$wkmp_privacy_policy  = apply_filters( 'wkmp_validate_seller_author_meta', get_the_author_meta( 'wkmp_privacy_policy', $seller_info->ID ), 'wkmp_privacy_policy', $seller_info->ID );

			if ( ! empty( $wkmp_return_policy ) ) {
				?>
				<!-- Return policy -->
				<div class="wkmp-return-policy wkmp-front-seller-textarea-info">
					<h2><?php esc_html_e( 'Return policy', 'wk-marketplace' ); ?></h2>
					<p><?php echo wp_kses_post( nl2br( $wkmp_return_policy ) ); ?></p>
				</div>
				<?php
			}
			if ( ! empty( $wkmp_shipping_policy ) ) {
				?>
				<!-- Shipping policy -->
				<div class="wkmp-shipping-policy wkmp-front-seller-textarea-info">
					<h2><?php esc_html_e( 'Shipping policy', 'wk-marketplace' ); ?></h2>
					<p><?php echo wp_kses_post( nl2br( $wkmp_shipping_policy ) ); ?></p>
				</div>
				<?php
			}
			if ( ! empty( $wkmp_privacy_policy ) ) {
				?>
				<!-- Privacy policy -->
				<div class="wkmp-privacy-policy wkmp-front-seller-textarea-info">
					<h2><?php esc_html_e( 'Privacy policy', 'wk-marketplace' ); ?></h2>
					<p><?php echo wp_kses_post( nl2br( $wkmp_privacy_policy ) ); ?></p>
				</div>
				<?php
			}
		}

		/**
		 * Enable new profile layout.
		 *
		 * @return bool
		 */
		public function wkmp_pro_enable_new_profile_layout() {
			return get_option( '_wkmp_show_legacy_seller_profile_layout', false );
		}

		/**
		 * Show new profile view.
		 */
		public function wkmp_pro_seller_show_new_profile_view() {
			echo '<div id="wkmp_pro_seller_profile_view">';
		}
	}
}
