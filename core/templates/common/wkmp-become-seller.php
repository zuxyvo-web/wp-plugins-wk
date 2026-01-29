<?php
/**
 * Seller central.
 *
 * @package Marketplace for WooCommerce
 * @version 6.4.0
 */
defined( 'ABSPATH' ) || exit; // Exit if access directly.

$logo_id          = get_theme_mod( 'custom_logo' );
$logo_id          = empty( $logo_id ) ? get_option( 'site_icon' ) : $logo_id;
$logo_url         = empty( $logo_id ) ? '' : wp_get_attachment_image_url( $logo_id, 'full' );
$termPageID       = $settings['termPageID'] ?? 0;
$show_phone_field = apply_filters( 'wkmp_show_mp_phone_registration_field', true );

$posted_data = array(
	'email'       => '',
	'username'    => '',
	'first_name'  => '',
	'last_name'   => '',
	'shop_name'   => '',
	'shop_url'    => '',
	'shop_phone'  => '',
	'term_accept' => '',
);

$nonce_value = \WKPU_Updates::wkwc_get_request_data( 'wkmp_become_seller_nonce', array( 'method' => 'post' ) );

if ( ! empty( $nonce_value ) && wp_verify_nonce( $nonce_value, 'wkmp_become_seller_action' ) ) {
	$posted_data['email']       = empty( $_POST['wkmp_sc_email'] ) ? '' : sanitize_email( wp_unslash( $_POST['wkmp_sc_email'] ) );
	$posted_data['username']    = empty( $_POST['wkmp_sc_username'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_username'] ) );
	$posted_data['first_name']  = empty( $_POST['wkmp_sc_firstname'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_firstname'] ) );
	$posted_data['last_name']   = empty( $_POST['wkmp_sc_lastname'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_lastname'] ) );
	$posted_data['shop_name']   = empty( $_POST['wkmp_sc_shopname'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_shopname'] ) );
	$posted_data['shop_url']    = empty( $_POST['wkmp_sc_shopurl'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_shopurl'] ) );
	$posted_data['shop_phone']  = empty( $_POST['wkmp_sc_shopphone'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_shopphone'] ) );
	$posted_data['term_accept'] = empty( $_POST['wkmp_sc_term_accept'] ) ? '' : sanitize_text_field( wp_unslash( $_POST['wkmp_sc_term_accept'] ) );
}
?>
<main>
	<!-- login card section -->
	<div class="wkmp-sc-seller-wrapper">
		<div class="wkmp-sc-seller-card woocommerce">
			<div class="wkmp-sc-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wkmp-sc-site-branding-link" rel="home">
					<?php
					if ( empty( $logo_url ) ) {
						?>
						<h2 class="wkmp-site-title"> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
						<p class="wkmp-site-description"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
						<?php
					} else {
						?>
						<img width="230" height="89" src="<?php echo esc_url( $logo_url ); ?>" class="wkmp-sc-site-logo" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" decoding="async">
						<?php
					}
					?>
				</a>
			</div>
			<h2 class="wkmp-sc-title"><?php echo esc_html( $settings['become_vendor_title'] ); ?></h2>
			<p class="wkmp-sc-subtitle"><?php echo esc_html( $settings['registrationSubTitle'] ); ?></p>

			<?php
			if ( is_wp_error( $settings['customer_id'] ) ) {
				wc_print_notice( $settings['customer_id']->get_error_message(), 'error' );
			} elseif ( intval( $settings['customer_id'] ) > 0 ) {
				echo '<span id="wkmp_sc_login_link"></span>';
				wc_print_notice( wp_sprintf( /* translators: %s: link to my account page */ esc_html__( 'Your registration was successful. You\'ll be redirected soon to the %s.', 'wk-marketplace' ), '<a class="wkmp-wc-login-link" href="' . esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id', 0 ) ) ) . '">' . esc_html__( 'login page', 'wk-marketplace' ) . '</a>' ), 'success' );
				return;
			}
			?>
			<form class="register" method="post" id="wkmp-become-seller-form">
				<?php if ( ! wc_string_to_bool( $settings['user_is_customer'] ) ) { ?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['email'] ); ?>" type="email" id="reg_email" name="wkmp_sc_email" autocomplete="email" required />
							<label for="reg_email"><?php echo esc_html( $settings['emailID'] ); ?></label>
						</div>
					</div>

					<?php
					if ( 'no' === $settings['generateUsername'] ) {
						?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['username'] ); ?>" type="text" name="wkmp_sc_username" id="reg_username" required />
							<label for="reg_username"><?php echo esc_html( $settings['username'] ); ?></label>
						</div>
					</div>
						<?php
					}
					if ( 'no' === $settings['passwordGenerated'] ) {
						?>
					<div class="wkmp-sc-form-group wkmp-sc-form-group-password">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" class="woocommerce-Input password-input" type="password" name="wkmp_sc_password" id="reg_password" autocomplete="new-password" required />
							<label for="reg_password"><?php echo esc_html( $settings['password'] ); ?></label>
						</div>
					</div>
						<?php
					}
				}

				if ( isset( $posted_data['first_name'] ) || ( empty( $settings['first_name'] ) || empty( $settings['last_name'] ) ) ) {
					?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['first_name'] ); ?>" type="text" name="wkmp_sc_firstname" id="wkmp-firstname" required />
							<label for="wkmp-firstname"><?php echo esc_html( $settings['firstName'] ); ?></label>
						</div>
					</div>

					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['last_name'] ); ?>" type="text" name="wkmp_sc_lastname" id="wkmp-lastname" required />
							<label for="wkmp-lastname"><?php echo esc_html( $settings['lastName'] ); ?></label>
						</div>
						<div class="wkmp-sc-error" style="display: none;"></div>
					</div>

					<?php
				}
				if ( 'remove' !== $settings['shopNameVisibility'] ) {
					$shop_name_id = apply_filters( 'wkmp_maybe_update_shop_name_id', 'wkmp-shopname' );
					?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['shop_name'] ); ?>" data-is_optional="<?php echo ( 'required' !== $settings['shopNameVisibility'] ) ? true : false; ?>" type="text" name="wkmp_sc_shopname" id="<?php echo esc_attr( $shop_name_id ); ?>" required />
							<label for="wkmp-shopname"><?php echo esc_html( $settings['shopName'] ); ?></label>
						</div>
					</div>
					<?php
					do_action( 'wkmp_after_registration_shop_name_field' );
				}

				if ( 'remove' !== $settings['shopURLVisibility'] ) {
					?>
				<div class="wkmp-sc-form-group">
					<div class="wkmp-sc-input-wrap">
						<input placeholder="" value="<?php echo esc_attr( $posted_data['shop_url'] ); ?>" data-is_optional="<?php echo ( 'required' !== $settings['shopURLVisibility'] ) ? true : false; ?>" type="text" name="wkmp_sc_shopurl" id="wkmp-shopurl" required />
						<label for="wkmp-shopurl"><?php echo esc_html( $settings['shopURL'] ); ?></label>
					</div>
					<strong id="wkmp-shop-url-availability"></strong>
				</div>
					<?php
				}

				if ( $show_phone_field ) {
					?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap">
							<input placeholder="" value="<?php echo esc_attr( $posted_data['shop_phone'] ); ?>" type="text" name="wkmp_sc_shopphone" id="wkmp-shopphone" required />
							<label for="wkmp-shopphone"><?php echo esc_html( $settings['shopPhone'] ) . esc_html__( ' (Enter a valid phone number from 4 to 15 characters.)', 'wk-marketplace' ); ?></label>
						</div>
					</div>
					<?php
				}
				do_action( 'wk_mkt_add_register_field' );

				if ( $termPageID > 0 ) {
					?>
					<div class="wkmp-sc-form-group">
						<div class="wkmp-sc-input-wrap-checkbox">
							<input <?php checked( $posted_data['term_accept'], true ); ?> type="checkbox" name="wkmp_sc_term_accept" id="terms" required placeholder=" " />
							<label for="terms"><?php echo esc_html( $settings['termsText'] ); ?><a href="<?php echo esc_url( get_permalink( $termPageID ) ); ?>" target="_blank"><?php echo esc_html( get_the_title( $termPageID ) ); ?></a></label>
						</div>
					</div>
					<?php
				}
				wp_nonce_field( 'wkmp_become_seller_action', 'wkmp_become_seller_nonce' );
				?>
				<div class="wkmp-CTA-wrap">
					<button type="submit" class="wkmp-sc-btn"><span><?php echo esc_html( $settings['registrationBtnTxt'] ); ?></span></button>
					<span><?php esc_html_e( 'OR', 'wk-marketplace' ); ?></span>
					<?php
					$login_btn_text = esc_html__( 'Go to My Account', 'wk-marketplace' );

					if ( wc_string_to_bool( $settings['user_is_customer'] ) ) {
						echo '<input type="hidden" name="wkmp_sc_customer_id" value="' . esc_attr( $settings['logged_in_user_id'] ) . '" />';
					} else {
						$login_btn_text = esc_html__( 'Login', 'wk-marketplace' );
					}
					?>
					<a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id', 0 ) ) ); ?>"><?php echo esc_html( $login_btn_text ); ?></a>
				</div>
			</form>

			<a href="<?php echo esc_url( $settings['seller_central_link'] ); ?>" class="wkmp-sc-go-back-button" aria-label="Go back to homepage"><?php esc_html_e( 'Back', 'wk-marketplace' ); ?></a>
		</div>
	</div>
</main>
