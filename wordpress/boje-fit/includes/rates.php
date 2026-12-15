<?php
/**
 * Shipping rate tables from Boje's shipping agent:
 * Nigeria priced by state, abroad priced by country and weight band (up to 15 kg).
 * Edited in WooCommerce > Shipping rates, or by downloading and uploading a spreadsheet (CSV).
 */

defined( 'ABSPATH' ) || exit;

/** Nigerian states as WooCommerce knows them (36 states and the FCT). */
function boje_rates_ng_states() {
	$s = function_exists( 'WC' ) && WC()->countries ? WC()->countries->get_states( 'NG' ) : array();
	return is_array( $s ) ? $s : array();
}

/** Sample Nigeria rates: price for the first kilos, price for each extra kilo, delivery days. */
function boje_rates_ng_sample() {
	$groups = array(
		array( array( 'LA' ), 3500, 800, '1 to 2' ),
		array( array( 'OG', 'OY', 'OS', 'ON', 'EK' ), 5000, 1000, '2 to 3' ),
		array( array( 'FC' ), 6000, 1200, '2 to 3' ),
		array( array( 'ED', 'DE', 'RI', 'BY', 'AK', 'CR', 'AB', 'IM', 'AN', 'EN', 'EB' ), 6000, 1200, '2 to 4' ),
		array( array( 'KW', 'KO', 'NA', 'NI', 'PL', 'BE' ), 6500, 1300, '3 to 5' ),
		array( array( 'KD', 'KN', 'KT', 'SO', 'KE', 'ZA', 'JI', 'BA', 'GO', 'AD', 'TA', 'BO', 'YO' ), 7500, 1500, '3 to 6' ),
	);
	$out = array();
	foreach ( $groups as $g ) {
		foreach ( $g[0] as $code ) {
			$out[ $code ] = array( 'price' => $g[1], 'extra' => $g[2], 'days' => $g[3] );
		}
	}
	return $out;
}

/** Sample international rates: a price for each weight band, per country. "*" covers every other country. */
function boje_rates_intl_sample() {
	$bands = array( 0.5, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15 );
	$plan  = array(
		'GB' => array( 25000, 9000, '3 to 5' ),
		'IE' => array( 27000, 9500, '3 to 5' ),
		'US' => array( 30000, 11000, '3 to 6' ),
		'CA' => array( 31000, 11500, '4 to 6' ),
		'DE' => array( 28000, 10000, '4 to 6' ),
		'FR' => array( 28000, 10000, '4 to 6' ),
		'NL' => array( 28000, 10000, '4 to 6' ),
		'IT' => array( 29000, 10500, '4 to 7' ),
		'ES' => array( 29000, 10500, '4 to 7' ),
		'GH' => array( 15000, 5500, '2 to 4' ),
		'ZA' => array( 22000, 8000, '3 to 5' ),
		'KE' => array( 22000, 8000, '3 to 5' ),
		'AE' => array( 24000, 8500, '3 to 5' ),
		'AU' => array( 36000, 13000, '5 to 8' ),
		'*'  => array( 40000, 14000, '5 to 10' ),
	);
	$rows = array();
	foreach ( $plan as $code => $p ) {
		$prices = array();
		foreach ( $bands as $b ) {
			$prices[] = (int) ( round( ( $p[0] + $p[1] * max( 0, $b - 0.5 ) ) / 500 ) * 500 );
		}
		$rows[] = array( 'code' => $code, 'days' => $p[2], 'prices' => $prices );
	}
	return array( 'bands' => $bands, 'rows' => $rows );
}

function boje_rates_ng() {
	$r = get_option( 'boje_rates_ng' );
	return is_array( $r ) ? $r : array();
}
function boje_rates_ng_base_kg() {
	return max( 0.1, (float) get_option( 'boje_rates_ng_base_kg', 2 ) );
}
function boje_rates_intl() {
	$r = get_option( 'boje_rates_intl' );
	return ( is_array( $r ) && isset( $r['bands'], $r['rows'] ) ) ? $r : array( 'bands' => array(), 'rows' => array() );
}

/** Seed the sample tables once, so the store has working rates straight away. */
function boje_rates_seed( $force = false ) {
	if ( $force || ! get_option( 'boje_rates_ng' ) ) {
		update_option( 'boje_rates_ng', boje_rates_ng_sample(), false );
		update_option( 'boje_rates_ng_base_kg', 2, false );
	}
	if ( $force || ! get_option( 'boje_rates_intl' ) ) {
		update_option( 'boje_rates_intl', boje_rates_intl_sample(), false );
	}
}

function boje_rates_country_name( $code ) {
	if ( '*' === $code ) {
		return 'All other countries';
	}
	$c = function_exists( 'WC' ) && WC()->countries ? WC()->countries->get_countries() : array();
	return isset( $c[ $code ] ) ? html_entity_decode( $c[ $code ] ) : $code;
}

/**
 * The delivery quote for a destination and weight, or null when there is no rate.
 * Returns array( cost, label, days, note ).
 */
function boje_rates_quote( $country, $state, $kg ) {
	$kg = max( 0, (float) $kg );
	if ( 'NG' === $country ) {
		$t = boje_rates_ng();
		if ( ! $state || empty( $t[ $state ] ) || '' === (string) $t[ $state ]['price'] ) {
			return null;
		}
		$r     = $t[ $state ];
		$base  = boje_rates_ng_base_kg();
		$extra = max( 0, ceil( round( $kg - $base, 3 ) ) );
		$names = boje_rates_ng_states();
		return array(
			'cost'  => (float) $r['price'] + $extra * (float) $r['extra'],
			'label' => ( isset( $names[ $state ] ) ? $names[ $state ] : $state ),
			'days'  => $r['days'],
			'note'  => $extra ? sprintf( 'first %s kg + %d extra kg', $base, $extra ) : sprintf( 'up to %s kg', $base ),
		);
	}
	$t   = boje_rates_intl();
	$row = null;
	foreach ( array( $country, '*' ) as $want ) {
		foreach ( $t['rows'] as $r ) {
			if ( $r['code'] === $want ) {
				$row = $r;
				break 2;
			}
		}
	}
	if ( ! $row ) {
		return null;
	}
	foreach ( $t['bands'] as $i => $band ) {
		if ( $kg <= (float) $band + 0.0001 ) {
			if ( ! isset( $row['prices'][ $i ] ) || '' === (string) $row['prices'][ $i ] ) {
				return null;
			}
			return array(
				'cost'  => (float) $row['prices'][ $i ],
				'label' => boje_rates_country_name( $country ),
				'days'  => $row['days'],
				'note'  => 'up to ' . $band . ' kg',
			);
		}
	}
	return null; // Heavier than the largest band.
}

/** The heaviest parcel we can price abroad (the last weight band). */
function boje_rates_intl_max() {
	$b = boje_rates_intl()['bands'];
	return $b ? (float) end( $b ) : 0;
}

/** Friendlier message when no delivery price exists for the address or weight. */
add_filter( 'woocommerce_no_shipping_available_html', 'boje_rates_no_rate_message' );
add_filter( 'woocommerce_cart_no_shipping_available_html', 'boje_rates_no_rate_message' );
function boje_rates_no_rate_message( $html ) {
	$max = boje_rates_intl_max();
	return '<p class="boje-no-rate">We could not find a delivery price for this address yet. Please check the country and state. If your order is over ' . esc_html( $max ) . ' kg, or you are somewhere we do not list, contact us and we will send you a quote.</p>';
}

/* ---------- Admin: WooCommerce > Shipping rates ---------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Shipping rates', 'Shipping rates', 'manage_woocommerce', 'boje-rates', 'boje_rates_page' );
}, 60 );

function boje_rates_money( $v ) {
	$v = preg_replace( '/[^0-9.]/', '', (string) $v );
	return '' === $v ? '' : (float) $v;
}

add_action( 'admin_init', function () {
	if ( empty( $_POST['boje_rates_action'] ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	check_admin_referer( 'boje_rates' );
	$action = sanitize_key( $_POST['boje_rates_action'] );
	$msg    = 'saved';

	if ( 'save_ng' === $action ) {
		$t = array();
		foreach ( boje_rates_ng_states() as $code => $name ) {
			$row        = isset( $_POST['ng'][ $code ] ) ? (array) wp_unslash( $_POST['ng'][ $code ] ) : array();
			$t[ $code ] = array(
				'price' => boje_rates_money( $row['price'] ?? '' ),
				'extra' => boje_rates_money( $row['extra'] ?? '' ),
				'days'  => sanitize_text_field( $row['days'] ?? '' ),
			);
		}
		update_option( 'boje_rates_ng', $t, false );
		update_option( 'boje_rates_ng_base_kg', max( 0.1, (float) ( $_POST['ng_base_kg'] ?? 2 ) ), false );
	} elseif ( 'save_intl' === $action ) {
		$bands = array_values( array_filter( array_map( 'floatval', explode( ',', sanitize_text_field( wp_unslash( $_POST['bands'] ?? '' ) ) ) ) ) );
		sort( $bands );
		$rows = array();
		foreach ( (array) ( $_POST['intl'] ?? array() ) as $r ) {
			$r    = (array) wp_unslash( $r );
			$code = strtoupper( sanitize_text_field( $r['code'] ?? '' ) );
			if ( '' === $code || ! empty( $r['remove'] ) ) {
				continue;
			}
			$prices = array();
			foreach ( $bands as $i => $b ) {
				$prices[] = boje_rates_money( $r['prices'][ $i ] ?? '' );
			}
			$rows[] = array( 'code' => $code, 'days' => sanitize_text_field( $r['days'] ?? '' ), 'prices' => $prices );
		}
		update_option( 'boje_rates_intl', array( 'bands' => $bands, 'rows' => $rows ), false );
	} elseif ( 'upload' === $action && ! empty( $_FILES['csv']['tmp_name'] ) ) {
		$msg = boje_rates_import_csv( $_FILES['csv']['tmp_name'] ) ? 'imported' : 'bad_csv';
	} elseif ( 'reset_samples' === $action ) {
		boje_rates_seed( true );
		$msg = 'reset';
	}
	wp_safe_redirect( admin_url( 'admin.php?page=boje-rates&msg=' . $msg . '&tab=' . ( 'save_intl' === $action ? 'intl' : sanitize_key( $_POST['tab'] ?? 'ng' ) ) ) );
	exit;
} );

/** CSV download. */
add_action( 'admin_init', function () {
	if ( empty( $_GET['boje_rates_csv'] ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	check_admin_referer( 'boje_rates_csv' );
	$which = 'intl' === $_GET['boje_rates_csv'] ? 'intl' : 'ng';
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=boje-shipping-' . ( 'ng' === $which ? 'nigeria' : 'international' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	if ( 'ng' === $which ) {
		$base = boje_rates_ng_base_kg();
		fputcsv( $out, array( 'state_code', 'state', 'price_first_' . $base . 'kg', 'each_extra_kg', 'delivery_days' ) );
		$t = boje_rates_ng();
		foreach ( boje_rates_ng_states() as $code => $name ) {
			$r = $t[ $code ] ?? array( 'price' => '', 'extra' => '', 'days' => '' );
			fputcsv( $out, array( $code, $name, $r['price'], $r['extra'], $r['days'] ) );
		}
	} else {
		$t    = boje_rates_intl();
		$head = array( 'country_code', 'country', 'delivery_days' );
		foreach ( $t['bands'] as $b ) {
			$head[] = 'up_to_' . $b . 'kg';
		}
		fputcsv( $out, $head );
		foreach ( $t['rows'] as $r ) {
			fputcsv( $out, array_merge( array( $r['code'], boje_rates_country_name( $r['code'] ), $r['days'] ), $r['prices'] ) );
		}
	}
	fclose( $out );
	exit;
} );

/** Reads either CSV (it knows which by the first column heading). Returns true on success. */
/** Country code from a CSV row: the code if valid, otherwise looked up from the country name (for rows the agent adds). */
function boje_rates_country_code( $code, $name ) {
	$code      = strtoupper( trim( (string) $code ) );
	$countries = WC()->countries->get_countries();
	if ( '*' === $code || isset( $countries[ $code ] ) ) {
		return $code;
	}
	$want = strtolower( trim( (string) ( '' !== $code ? $code : $name ) ) );
	if ( in_array( $want, array( 'all other countries', 'all others', 'rest of the world', 'others' ), true ) ) {
		return '*';
	}
	foreach ( $countries as $c => $n ) {
		$n = strtolower( html_entity_decode( $n ) );
		if ( $want === $n || $want === trim( preg_replace( '/\s*\(.*\)/', '', $n ) ) ) {
			return $c;
		}
	}
	return '';
}

function boje_rates_import_csv( $file ) {
	$fh = fopen( $file, 'r' );
	if ( ! $fh ) {
		return false;
	}
	$head = fgetcsv( $fh );
	if ( ! $head ) {
		return false;
	}
	$head[0] = preg_replace( '/^\xEF\xBB\xBF/', '', strtolower( trim( $head[0] ) ) );
	if ( 'state_code' === $head[0] ) {
		$t = boje_rates_ng();
		if ( preg_match( '/([0-9.]+)\s*kg/i', $head[2] ?? '', $m ) ) {
			update_option( 'boje_rates_ng_base_kg', (float) $m[1], false );
		}
		while ( ( $r = fgetcsv( $fh ) ) !== false ) {
			$code = strtoupper( trim( $r[0] ?? '' ) );
			if ( isset( boje_rates_ng_states()[ $code ] ) ) {
				$t[ $code ] = array( 'price' => boje_rates_money( $r[2] ?? '' ), 'extra' => boje_rates_money( $r[3] ?? '' ), 'days' => sanitize_text_field( $r[4] ?? '' ) );
			}
		}
		update_option( 'boje_rates_ng', $t, false );
		return true;
	}
	if ( 'country_code' === $head[0] ) {
		$bands = array();
		for ( $i = 3; $i < count( $head ); $i++ ) {
			if ( preg_match( '/([0-9.]+)/', $head[ $i ], $m ) ) {
				$bands[] = (float) $m[1];
			}
		}
		$rows = array();
		while ( ( $r = fgetcsv( $fh ) ) !== false ) {
			$code = boje_rates_country_code( $r[0] ?? '', $r[1] ?? '' );
			if ( '' === $code ) {
				continue;
			}
			$prices = array();
			foreach ( $bands as $i => $b ) {
				$prices[] = boje_rates_money( $r[ 3 + $i ] ?? '' );
			}
			$rows[] = array( 'code' => $code, 'days' => sanitize_text_field( $r[2] ?? '' ), 'prices' => $prices );
		}
		if ( ! $bands || ! $rows ) {
			return false;
		}
		update_option( 'boje_rates_intl', array( 'bands' => $bands, 'rows' => $rows ), false );
		return true;
	}
	return false;
}

function boje_rates_page() {
	$tab  = isset( $_GET['tab'] ) && 'intl' === $_GET['tab'] ? 'intl' : 'ng';
	$msgs = array(
		'saved'    => 'Rates saved.',
		'imported' => 'Spreadsheet imported. The rates below are now live at checkout.',
		'bad_csv'  => 'That file could not be read. Download the current spreadsheet, edit it, and upload it again without changing the first row.',
		'reset'    => 'Sample rates restored.',
	);
	$csv = function ( $w ) {
		return wp_nonce_url( admin_url( 'admin.php?page=boje-rates&boje_rates_csv=' . $w ), 'boje_rates_csv' );
	};
	?>
	<div class="wrap boje-rates">
		<h1>Shipping rates</h1>
		<p>Delivery prices at checkout come from these tables. In Nigeria the price depends on the state. Abroad it depends on the country and the parcel weight (items plus <?php echo esc_html( boje_fit_opt( 'packaging_kg' ) ); ?> kg packaging).</p>
		<?php if ( ! empty( $_GET['msg'] ) && isset( $msgs[ $_GET['msg'] ] ) ) : ?>
			<div class="notice <?php echo 'bad_csv' === $_GET['msg'] ? 'notice-error' : 'notice-success'; ?>"><p><?php echo esc_html( $msgs[ sanitize_key( $_GET['msg'] ) ] ); ?></p></div>
		<?php endif; ?>
		<style>
			.boje-rates table.widefat input[type=text]{width:100%;max-width:120px}
			.boje-rates .intl-wrap{overflow-x:auto;max-width:100%}
			.boje-rates .intl-wrap input[type=text]{width:84px;min-width:84px;max-width:none}
			.boje-rates #boje-intl{width:auto;table-layout:auto}
			.boje-rates #boje-intl select{width:190px}
			.boje-rates #boje-intl th:first-child,.boje-rates #boje-intl td:first-child{position:sticky;left:0;background:#fff;z-index:1}
			.boje-rates .intl-wrap .days input{width:80px;min-width:80px}
			.boje-rates .tools{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin:14px 0;padding:12px;background:#fff;border:1px solid #dcdcde}
		</style>
		<h2 class="nav-tab-wrapper">
			<a class="nav-tab <?php echo 'ng' === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=boje-rates&tab=ng' ) ); ?>">Nigeria (by state)</a>
			<a class="nav-tab <?php echo 'intl' === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=boje-rates&tab=intl' ) ); ?>">International (by country and weight)</a>
		</h2>

		<div class="tools">
			<strong>Spreadsheet:</strong>
			<a class="button" href="<?php echo esc_url( $csv( $tab ) ); ?>">Download this table (CSV)</a>
			<form method="post" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center">
				<?php wp_nonce_field( 'boje_rates' ); ?>
				<input type="hidden" name="boje_rates_action" value="upload"><input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
				<input type="file" name="csv" accept=".csv,text/csv" required>
				<button class="button">Upload and replace</button>
			</form>
			<span class="description">Open the download in Excel or Google Sheets, change the prices, save as CSV and upload it here. Keep the first row as it is.</span>
		</div>

		<?php if ( 'ng' === $tab ) : $t = boje_rates_ng(); ?>
			<form method="post">
				<?php wp_nonce_field( 'boje_rates' ); ?>
				<input type="hidden" name="boje_rates_action" value="save_ng">
				<p><label>The state price covers the first <input type="number" step="0.1" min="0.1" name="ng_base_kg" value="<?php echo esc_attr( boje_rates_ng_base_kg() ); ?>" style="width:70px"> kg. Each extra kg (rounded up) adds the "each extra kg" price.</label></p>
				<table class="widefat striped" style="max-width:820px">
					<thead><tr><th>State</th><th>Price (₦)</th><th>Each extra kg (₦)</th><th>Delivery (working days)</th></tr></thead>
					<tbody>
					<?php foreach ( boje_rates_ng_states() as $code => $name ) : $r = $t[ $code ] ?? array( 'price' => '', 'extra' => '', 'days' => '' ); ?>
						<tr>
							<td><?php echo esc_html( $name ); ?></td>
							<td><input type="text" inputmode="decimal" name="ng[<?php echo esc_attr( $code ); ?>][price]" value="<?php echo esc_attr( $r['price'] ); ?>"></td>
							<td><input type="text" inputmode="decimal" name="ng[<?php echo esc_attr( $code ); ?>][extra]" value="<?php echo esc_attr( $r['extra'] ); ?>"></td>
							<td><input type="text" name="ng[<?php echo esc_attr( $code ); ?>][days]" value="<?php echo esc_attr( $r['days'] ); ?>" placeholder="2 to 3"></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<p class="description">Leave a price empty to stop delivery to that state.</p>
				<p><button class="button button-primary">Save Nigeria rates</button></p>
			</form>
		<?php else : $t = boje_rates_intl(); $countries = WC()->countries->get_countries(); ?>
			<form method="post">
				<?php wp_nonce_field( 'boje_rates' ); ?>
				<input type="hidden" name="boje_rates_action" value="save_intl">
				<p><label>Weight bands (kg), smallest first: <input type="text" name="bands" value="<?php echo esc_attr( implode( ', ', $t['bands'] ) ); ?>" style="width:420px"></label><br><span class="description">Each column is the price for a parcel up to that weight. Parcels over the last band get no price, and the customer is asked to contact you.</span></p>
				<div class="intl-wrap">
				<table class="widefat striped" id="boje-intl">
					<thead><tr><th>Country</th><th class="days">Days</th><?php foreach ( $t['bands'] as $b ) : ?><th>≤ <?php echo esc_html( $b ); ?> kg</th><?php endforeach; ?><th>Remove</th></tr></thead>
					<tbody>
					<?php
					$rows   = $t['rows'];
					$rows[] = array( 'code' => '', 'days' => '', 'prices' => array() );
					foreach ( $rows as $i => $r ) :
						?>
						<tr>
							<td><select name="intl[<?php echo (int) $i; ?>][code]"><option value="">Add a country…</option><option value="*" <?php selected( $r['code'], '*' ); ?>>All other countries</option><?php foreach ( $countries as $cc => $cn ) : if ( 'NG' === $cc ) { continue; } ?><option value="<?php echo esc_attr( $cc ); ?>" <?php selected( $r['code'], $cc ); ?>><?php echo esc_html( html_entity_decode( $cn ) ); ?></option><?php endforeach; ?></select></td>
							<td class="days"><input type="text" name="intl[<?php echo (int) $i; ?>][days]" value="<?php echo esc_attr( $r['days'] ); ?>" placeholder="3 to 5"></td>
							<?php foreach ( $t['bands'] as $j => $b ) : ?>
								<td><input type="text" inputmode="decimal" name="intl[<?php echo (int) $i; ?>][prices][<?php echo (int) $j; ?>]" value="<?php echo esc_attr( $r['prices'][ $j ] ?? '' ); ?>"></td>
							<?php endforeach; ?>
							<td><?php if ( $r['code'] ) : ?><input type="checkbox" name="intl[<?php echo (int) $i; ?>][remove]" value="1" aria-label="Remove this country"><?php endif; ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				</div>
				<p class="description">Prices in ₦. "All other countries" is used for any country not listed. To add a country, pick it in the last row and save; a new empty row appears each time. If you change the weight bands, save first, then fill in the new columns.</p>
				<p><button class="button button-primary">Save international rates</button></p>
			</form>
		<?php endif; ?>

		<form method="post" style="margin-top:30px">
			<?php wp_nonce_field( 'boje_rates' ); ?>
			<input type="hidden" name="boje_rates_action" value="reset_samples"><input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
			<button class="button-link" onclick="return confirm('Replace both tables with the sample rates?')">Restore the sample rates</button>
		</form>
	</div>
	<?php
}

/** Call the shipping row "Delivery" in the cart and checkout. */
add_filter( 'woocommerce_shipping_package_name', function () {
	return 'Delivery';
} );
