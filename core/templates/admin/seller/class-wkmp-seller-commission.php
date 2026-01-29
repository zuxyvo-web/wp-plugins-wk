<?php
/**
 * Admin Seller commission template class.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplace\Templates\Admin\Seller;

use WkMarketplace\Helper;
use WkMarketplace\Helper\Common;
use WkMarketplace\Templates\Admin as AdminTemplates;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Seller_Commission' ) ) {
	/**
	 * Admin Seller commission template class.
	 *
	 * Class WKMP_Seller_Commission
	 *
	 * @package WkMarketplace\Templates\Admin\Seller
	 */
	class WKMP_Seller_Commission {
		/**
		 * Form field builder
		 *
		 * @var object
		 */
		protected $form_helper;

		/**
		 * Seller id.
		 *
		 * @var int $seller_id Seller id.
		 */
		private $seller_id;

		/**
		 * Constructor of the class.
		 *
		 * WKMP_Seller_Commission constructor.
		 *
		 * @param int    $seller_id Seller id.
		 * @param string $wk_page Page name.
		 */
		public function __construct( $seller_id = 0, $wk_page = '' ) {
			$this->seller_id   = $seller_id;
			$this->form_helper = Helper\WKMP_Form_Field_Builder::get_instance();
			$this->wkmp_display_commission_templates( $wk_page );
		}

		/**
		 * Commission templates.
		 *
		 * @param string $wk_page Page name.
		 */
		public function wkmp_display_commission_templates( $wk_page ) {
			$nonce = \WKPU_Updates::wkwc_get_request_data( 'wkmp-admin-seller-commission-nonce-value', array( 'method' => 'post' ) );

			if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wkmp-admin-seller-commission-nonce-action' ) ) {
				$commission = empty( $_POST['wkmp_seller_commission'] ) ? '' : wc_clean( wp_unslash( $_POST['wkmp_seller_commission'] ) );
				$commission = is_null( $commission ) ? '' : wc_format_decimal( trim( stripslashes( $commission ) ) );

				$fixed_commission = empty( $_POST['wkmp_seller_fixed_commission'] ) ? '' : wc_clean( wp_unslash( $_POST['wkmp_seller_fixed_commission'] ) );
				$fixed_commission = is_null( $fixed_commission ) ? '' : wc_format_decimal( trim( stripslashes( $fixed_commission ) ) );

				$valid       = empty( $commission ) || ( is_numeric( $commission ) && $commission >= 0 && $commission <= 100 );
				$valid_fixed = empty( $fixed_commission ) || ( is_numeric( $fixed_commission ) && $fixed_commission >= 0 );

				if ( $valid && $valid_fixed ) {
					$commission_data = array(
						'commision_on_seller' => $commission,
						'fixed_commission'    => $fixed_commission,
					);
					do_action( 'wkmp_save_seller_commission', $commission_data, $this->seller_id );
					?>
					<div class="notice notice-success wkmp-admin-notice is-dismissible">
						<p><?php esc_html_e( 'Commission saved successfully.', 'wk-marketplace' ); ?></p>
					</div>
					<?php
				} else {
					?>
					<div class="notice notice-error wkmp-admin-notice is-dismissible">
						<p><?php printf( /* translators: %s: Commission. */ esc_html__( 'Invalid default commission values for fixed commission %1$s or percentage commission %2$s. Default percentage commission must be between 0 & 100 and fixed commission must be numeric greater than 0.', 'wk-marketplace' ), esc_attr( $fixed_commission ), esc_attr( $commission ) ); ?></p>
					</div>
					<?php
				}
			}

			$commission_helper = Common\WKMP_Commission::get_instance();

			$cur_symbol      = get_woocommerce_currency_symbol( get_option( 'woocommerce_currency' ) );
			$commission_info = $commission_helper->wkmp_get_seller_commission_info( $this->seller_id, 'commision_on_seller, seller_total_ammount, admin_amount, fixed_commission' );

			$form_fields = array(
				'entry' => array(
					'fields' => array(
						'wkmp_total_sale'             => array(
							'type'        => 'text',
							'label'       => esc_html__( 'Total Sale', 'wk-marketplace' ),
							'description' => esc_html__( 'Life time sale by the seller', 'wk-marketplace' ),
							'value'       => ( $commission_info->seller_total_ammount + $commission_info->admin_amount ) . esc_attr( $cur_symbol ),
							'readonly'    => 'readonly',
							'row_class'   => 'wkmp-seller-total-sale-row',
							'placeholder' => esc_html__( 'Total Sale', 'wk-marketplace' ),
						),
						'wkmp_total_admin_commission' => array(
							'type'        => 'text',
							'label'       => esc_html__( 'Total Admin Commission', 'wk-marketplace' ),
							'description' => esc_html__( 'Admin commission paid to admin.', 'wk-marketplace' ),
							'value'       => $commission_info->admin_amount . esc_attr( $cur_symbol ),
							'readonly'    => 'readonly',
							'placeholder' => esc_html__( 'Total Admin Commission', 'wk-marketplace' ),
						),
					),
				),
			);

			$form_fields  = apply_filters( 'wkmp_seller_commission_settings', $form_fields );
			$button_attrs = apply_filters( 'wkmp_seller_save_button_attributes', array() );
			?>
			<div class="wkmp-seller-commission-tab-wrap wrap <?php echo esc_attr( $wk_page ); ?>">
				<h1> <?php esc_html_e( 'Set Vendor Commission', 'wk-marketplace' ); ?> </h1>
				<p></p>
				<hr>
				<form action='' method='post' class="form-table" name='commission-form'>
					<table class="form-table">
						<tr valign="top">
							<th scope="row" class="titledesc"><label for="wkmp-seller-commission"><?php esc_html_e( 'Commission Rate', 'wk-marketplace' ); ?></label></th>
							<td class="forminp forminp-text">
								<?php
								echo wp_kses(
									wc_help_tip( esc_html__( 'In case of empty, the global commission rate will be applied set at Settings -> General.', 'wk-marketplace' ), true ),
									array(
										'span' => array(
											'tabindex'   => array(),
											'aria-label' => array(),
											'data-tip'   => array(),
											'class'      => array(),
										),
									)
								);
								?>
								<div class="wkmp-seller-commission-wrap">
									<div class="wkmp-seller-commission-fixed-wrap">
										<span class="wkmp-seller-commission-prefix-postfix wkmp-seller-commission-fixed"><?php echo esc_html( get_woocommerce_currency_symbol() ); ?></span>
										<input type="number" min=0 step="0.01" class="regular-text wc_input_decimal" id="wkmp-seller-commission-fixed" name="wkmp_seller_fixed_commission" value="<?php echo esc_attr( wc_format_localized_decimal( $commission_info->fixed_commission ) ); ?>"/>
									</div>
									<span class="wkmp-seller-commission-plus">+</span>
									<div class="wkmp-seller-commission-wrap-percent">
										<input type="number" min=0 max=100 step="0.01" class="regular-text wc_input_decimal" id="wkmp-seller-commission" name="wkmp_seller_commission" value="<?php echo esc_attr( wc_format_localized_decimal( $commission_info->commision_on_seller ) ); ?>"/>
										<span class="wkmp-seller-commission-prefix-postfix wkmp-seller-commission-percent">%</span>
									</div>
								</div>
							</td>
						</tr>
					</table>
					<?php
					$this->form_helper->wkmp_form_field_builder( $form_fields );
					wp_nonce_field( 'wkmp-admin-seller-commission-nonce-action', 'wkmp-admin-seller-commission-nonce-value' );

					submit_button( esc_html__( 'Save Changes', 'wk-marketplace' ), 'primary', 'submit', false, $button_attrs );
					?>
				</form>
			</div>
			<?php
		}
	}
}
