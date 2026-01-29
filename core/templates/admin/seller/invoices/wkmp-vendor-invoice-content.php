<?php
/**
 * Templates Handler Class.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 6.3.0
 */

defined( 'ABSPATH' ) || exit; // Exit if direct access.

$allow = array( 'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'ppt', 'pptx' );
settings_errors();
?>
<div class="wrap">
	<form method="POST" action="options.php" id="wkmpsi-configuration-form">
		<?php settings_fields( 'wkmpsi-settings-group' ); ?>
		<table class="form-table">
			<tbody>
				<tr>
					<th scope="row" class="titledesc">
						<label for="wkmpsi-allow-seller"><?php esc_html_e( 'Allow For Seller', 'wk-marketplace' ); ?></label>
					</th>
					<td>
						<?php echo wc_help_tip( esc_html__( 'If checked then seller can upload his invoice.', 'wk-marketplace' ) ); ?>
						<input name="_wkmpsi_allow_seller" type="checkbox" id="wkmpsi-allow-seller" value="1" <?php checked( get_option( '_wkmpsi_allow_seller', true ), 1 ); ?> />
					</td>
				</tr>
				<tr>
					<th scope="row" class="titledesc">
						<label for="wkmpsi-attach-in-mail"><?php esc_html_e( 'Attach in mail', 'wk-marketplace' ); ?></label>
					</th>
					<td>
						<?php echo wc_help_tip( esc_html__( 'If checked then uploaded invoices will be attach in customer order mail.', 'wk-marketplace' ) ); ?>
						<input name="_wkmpsi_attach_in_mail" type="checkbox" id="wkmpsi-attach-in-mail" value="1" <?php checked( get_option( '_wkmpsi_attach_in_mail', true ), 1 ); ?> />
					</td>
				</tr>
				<tr>
					<th scope="row" class="titledesc">
						<label for="wkmpsi-allow-file-types"><?php esc_html_e( 'Allow File Types', 'wk-marketplace' ); ?></label>
					</th>
					<td>
						<?php echo wc_help_tip( esc_html__( 'Allow which file type user can attached invoice. If blank then user can upload any file type.', 'wk-marketplace' ) ); ?>
						<?php $allowed_allow_file_types = ! empty( get_option( '_wkmpsi_allowed_file_types' ) ) ? get_option( '_wkmpsi_allowed_file_types' ) : array(); ?>
						<select name="_wkmpsi_allowed_file_types[]" multiple="true" id="wkmpsi-allow-file-types" data-placeholder="<?php echo esc_attr_e( 'Select File Types', 'wk-marketplace' ); ?>" class="wkmpsi-select2 wkmp-select2 regular-text">
							<?php foreach ( $allow as $key => $value ) { ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php	selected( in_array( $value, $allowed_allow_file_types, true ) ); ?>>
									<?php echo esc_html( $value ); ?>
								</option>
							<?php } ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row" class="titledesc">
						<label for="wkmpsi-allow-file-size"><?php esc_html_e( 'Allow File Size', 'wk-marketplace' ); ?></label>
					</th>
					<td>
						<?php echo wc_help_tip( esc_html__( 'Enter file size in KB. default is 5000 KB.', 'wk-marketplace' ) ); ?>
						<input name="_wkmpsi_allowed_file_size" type="number" min="10" max="20000" id="wkmpsi-allow-file-size" value="<?php echo esc_attr( get_option( '_wkmpsi_allowed_file_size', 5000 ) ); ?>" />
					</td>
				</tr>
				<?php do_action( 'wkmpsi_general_settings_field' ); ?>
			</tbody>
		</table>
		<?php submit_button( esc_html__( 'Save Changes', 'wk-marketplace' ), 'primary' ); ?>
	</form>
</div>
<hr/>
