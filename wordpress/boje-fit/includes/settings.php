<?php
/**
 * Store-wide settings: custom-size fee, measurement ranges, packaging weight, unpaid order timeout.
 */

defined( 'ABSPATH' ) || exit;

function boje_fit_defaults() {
	return array(
		'custom_fee'      => 15000,
		'custom_days'     => 7,
		'packaging_kg'    => 0.25,
		'cancel_hours'    => 48,
		'ranges'          => array(
			'bust'   => array( 'Bust', 70, 150 ),
			'waist'  => array( 'Waist', 55, 140 ),
			'hips'   => array( 'Hips', 80, 160 ),
			'length' => array( 'Length', 40, 160 ),
		),
		'measure_help'    => 'Bust: around the fullest part. Waist: around the narrowest point. Hips: around the fullest part. Length: from waist to hem for bottoms, shoulder to hem for tops and dresses, standing.',
		'transfer_note'   => 'Pay by bank transfer to the account below, using your order number as the payment reference. Then upload your proof of payment on your order page. We confirm every payment by hand and start your order as soon as it is confirmed.',
	);
}

function boje_fit_opt( $key = null ) {
	$saved = get_option( 'boje_fit_settings', array() );
	$all   = wp_parse_args( is_array( $saved ) ? $saved : array(), boje_fit_defaults() );
	return null === $key ? $all : ( isset( $all[ $key ] ) ? $all[ $key ] : null );
}

/** Which measurements each kind of item needs. */
function boje_fit_kinds() {
	return array(
		'dress'  => array( 'label' => 'Dress or jumpsuit', 'm' => array( 'bust', 'waist', 'hips', 'length' ) ),
		'top'    => array( 'label' => 'Top, shirt or jacket', 'm' => array( 'bust', 'waist', 'length' ) ),
		'bottom' => array( 'label' => 'Trousers or skirt', 'm' => array( 'waist', 'hips', 'length' ) ),
		'none'   => array( 'label' => 'One size (no measurements)', 'm' => array() ),
	);
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Boje Fit settings', 'Boje Fit', 'manage_woocommerce', 'boje-fit', 'boje_fit_settings_page' );
}, 60 );

function boje_fit_settings_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	if ( isset( $_POST['boje_fit_save'] ) && check_admin_referer( 'boje_fit_settings' ) ) {
		$in  = wp_unslash( $_POST );
		$new = boje_fit_opt();
		foreach ( array( 'custom_fee', 'custom_days', 'cancel_hours' ) as $k ) {
			$new[ $k ] = max( 0, (int) ( $in[ $k ] ?? 0 ) );
		}
		$new['packaging_kg'] = max( 0, (float) ( $in['packaging_kg'] ?? 0 ) );
		foreach ( $new['ranges'] as $k => $r ) {
			$min = (float) ( $in['range'][ $k ]['min'] ?? $r[1] );
			$max = (float) ( $in['range'][ $k ]['max'] ?? $r[2] );
			if ( $max > $min ) {
				$new['ranges'][ $k ] = array( $r[0], $min, $max );
			}
		}
		$new['measure_help']  = sanitize_textarea_field( $in['measure_help'] ?? '' );
		$new['transfer_note'] = sanitize_textarea_field( $in['transfer_note'] ?? '' );
		update_option( 'boje_fit_settings', $new );
		echo '<div class="notice notice-success"><p>Settings saved.</p></div>';
	}
	$o = boje_fit_opt();
	?>
	<div class="wrap">
		<h1>Boje Fit settings</h1>
		<form method="post">
			<?php wp_nonce_field( 'boje_fit_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="custom_fee">Custom-size fee per item (₦)</label></th><td><input type="number" min="0" id="custom_fee" name="custom_fee" value="<?php echo esc_attr( $o['custom_fee'] ); ?>"></td></tr>
				<tr><th><label for="custom_days">Extra working days for custom sizes</label></th><td><input type="number" min="0" id="custom_days" name="custom_days" value="<?php echo esc_attr( $o['custom_days'] ); ?>"></td></tr>
				<tr><th><label for="packaging_kg">Packaging weight per parcel (kg)</label></th><td><input type="number" step="0.01" min="0" id="packaging_kg" name="packaging_kg" value="<?php echo esc_attr( $o['packaging_kg'] ); ?>"></td></tr>
				<tr><th><label for="cancel_hours">Cancel unpaid bank-transfer orders after (hours)</label></th><td><input type="number" min="0" id="cancel_hours" name="cancel_hours" value="<?php echo esc_attr( $o['cancel_hours'] ); ?>"><p class="description">Orders with no proof of payment are cancelled after this many hours. 0 turns this off.</p></td></tr>
				<tr><th>Measurement ranges (cm)</th><td>
					<?php foreach ( $o['ranges'] as $k => $r ) : ?>
						<p><strong style="display:inline-block;width:70px"><?php echo esc_html( $r[0] ); ?></strong>
						from <input type="number" step="0.5" style="width:80px" name="range[<?php echo esc_attr( $k ); ?>][min]" value="<?php echo esc_attr( $r[1] ); ?>">
						to <input type="number" step="0.5" style="width:80px" name="range[<?php echo esc_attr( $k ); ?>][max]" value="<?php echo esc_attr( $r[2] ); ?>"></p>
					<?php endforeach; ?>
				</td></tr>
				<tr><th><label for="measure_help">How to measure</label></th><td><textarea id="measure_help" name="measure_help" rows="4" class="large-text"><?php echo esc_textarea( $o['measure_help'] ); ?></textarea></td></tr>
				<tr><th><label for="transfer_note">Bank transfer instructions</label></th><td><textarea id="transfer_note" name="transfer_note" rows="4" class="large-text"><?php echo esc_textarea( $o['transfer_note'] ); ?></textarea><p class="description">Shown above the bank details at checkout and on the order page. Your bank account details are set in WooCommerce, Settings, Payments, Direct bank transfer.</p></td></tr>
			</table>
			<p><button class="button button-primary" name="boje_fit_save" value="1">Save settings</button></p>
		</form>
	</div>
	<?php
}
