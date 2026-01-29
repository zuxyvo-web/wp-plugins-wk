<?php
/**
 * Marketplace Vendor list widget.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 5.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if access directly.

use WkMarketplace\Helper\Admin as AdminHelper;

if ( ! class_exists( 'WKMP_Widget_Seller_List' ) ) {
	/**
	 * Class WKMP_Widget_Seller_List
	 */
	class WKMP_Widget_Seller_List extends WP_Widget {
		/**
		 * WKMP_Widget_Seller_List constructor.
		 */
		public function __construct() {
			parent::__construct(
				'mp_marketplace-seller-widget',
				__( 'Marketplace Vendor list', 'wk-marketplace' ),
				array(
					'classname'   => 'mp_marketplace_list',
					'description' => __( 'Display vendor list.', 'wk-marketplace' ),
				)
			);
		}

		/**
		 * Widget.
		 *
		 * @param array $args Arguments.
		 * @param array $instance Widget instance.
		 */
		public function widget( $args, $instance ) {
			global $wkmarketplace;

			$seller_db_obj = AdminHelper\WKMP_Seller_Data::get_instance();

			$list_count      = empty( $instance['list_count'] ) ? 10 : intval( $instance['list_count'], 10 );
			$no              = 0;
			$check_value     = empty( $instance['check_value'] ) ? false : $instance['check_value'];
			$value           = empty( $instance['value'] ) ? __( 'Vendor List', 'wk-marketplace' ) : $instance['value'];
			$selected        = empty( $instance['display_option'] ) ? 'nick' : $instance['display_option'];
			$current_user_id = get_current_user_id();

			$seller_ids = $seller_db_obj->wkmp_get_sellers(
				array(
					'fields' => 'DISTINCT mp.user_id',
					'role'   => 'seller',
				)
			);

			$seller_ids = wp_list_pluck( $seller_ids, 'user_id' );

			if ( is_array( $seller_ids ) && count( $seller_ids ) > 0 ) {
				echo "<div class='wkmp_seller'><h2>" . esc_html( $value ) . '</h2></div>';
				echo "<ul class='wkmp_sellermenu'>";

				foreach ( $seller_ids as $seller_id ) {
					++$no;

					if ( intval( $seller_id ) === $current_user_id && 'yes' !== $check_value ) {
						continue;
					}

					if ( $seller_id < 2 ) { // Seller can't be admin.
						continue;
					}

					$name = $wkmarketplace->wkmp_get_user_display_name( $seller_id, '', $selected );
					$name = trim( $name );

					if ( ! empty( $name ) ) {
						$product_count = $seller_db_obj->wkmp_get_seller_product_count( $seller_id );
						$name         .= " ($product_count)";
						?>
						<li class="wkmp-selleritem">
							<a href="<?php echo esc_url( $wkmarketplace->wkmp_get_seller_store_url( $seller_id ) ); ?>">
								<?php echo esc_html( $name ); ?>
							</a>
						</li>
						<?php
					}

					if ( $no >= $list_count ) {
						break;
					}
				}
				echo '</ul>';
			}
		}

		/**
		 * Update instance.
		 *
		 * @param array $new_instance New instance.
		 * @param array $old_instance Old instance.
		 *
		 * @return array
		 */
		public function update( $new_instance, $old_instance ) {
			$instance = is_array( $old_instance ) ? $old_instance : array();

			$instance['value']          = empty( $new_instance['value'] ) ? __( 'Vendors List', 'wk-marketplace' ) : $new_instance['value'];
			$instance['check_value']    = empty( $new_instance['check_value'] ) ? false : $new_instance['check_value'];
			$instance['display_option'] = empty( $new_instance['display_option'] ) ? 'nick' : $new_instance['display_option'];
			$instance['list_count']     = empty( $new_instance['list_count'] ) ? 10 : $new_instance['list_count'];

			return $instance;
		}

		/**
		 * Widget form.
		 *
		 * @param array $instance Instance.
		 *
		 * @return string|void
		 */
		public function form( $instance ) {
			$object   = array(
				'value'          => __( 'Vendor list', 'wk-marketplace' ),
				'check_value'    => false,
				'user_msg'       => __( 'Display Vendor Including Current Seller?', 'wk-marketplace' ),
				'list_msg'       => __( 'Enter list Name', 'wk-marketplace' ),
				'name_option'    => __( 'Show Vendor list as:', 'wk-marketplace' ),
				'options'        => array(
					'nick'      => __( 'Nick Name', 'wk-marketplace' ),
					'full'      => __( 'Full Name', 'wk-marketplace' ),
					'shop_name' => __( 'Shop Name', 'wk-marketplace' ),
				),
				'display_option' => ! empty( $instance['display_option'] ) ? $instance['display_option'] : 'nick',
				'no_of_users'    => __( 'No. of Users:', 'wk-marketplace' ),
				'list_count'     => 10,
			);
			$instance = wp_parse_args( (array) $instance, $object );
			?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $instance['value'] ) ); ?>"><?php echo esc_html( $instance['list_msg'] ); ?></label>
				<input class="wkmp-width-100" type="text" name="<?php echo esc_attr( $this->get_field_name( 'value' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'value' ) ); ?>" value="<?php echo esc_attr( $instance['value'] ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'check_value' ) ); ?>"><?php echo esc_html( $instance['user_msg'] ); ?></label>
				<input value="yes" type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'check_value' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'check_value' ) ); ?>" <?php checked( 'yes', $instance['check_value'] ); ?>>
			</p>
			<p>
			<div><b><?php echo esc_html( $instance['name_option'] ); ?></b></div>
			<?php
			foreach ( $instance['options'] as $filed_key => $label ) {
				?>
				<input type="radio" id="<?php echo esc_attr( $this->get_field_id( 'display_option_' . $filed_key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'display_option' ) ); ?>" value="<?php echo esc_attr( $filed_key ); ?>" <?php echo checked( $filed_key, $instance['display_option'] ); ?>>
				<label for="<?php echo esc_attr( $this->get_field_id( $filed_key ) ); ?>"><?php echo esc_html( $label ); ?></label>
				<?php
			}
			?>
			</p>
			<p>
				<b><label for="<?php echo esc_attr( $this->get_field_id( 'list_count' ) ); ?>"><?php echo esc_html( $instance['no_of_users'] ); ?></label></b>
				<input type="text" id="<?php echo esc_attr( $this->get_field_id( 'list_count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'list_count' ) ); ?>" value="<?php echo esc_attr( $instance['list_count'] ); ?>">
			</p>

			<?php
		}
	}
}
