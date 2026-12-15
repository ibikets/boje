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

/**
 * International rates from the Redwood Logistics rate card (November 2026), in naira, VAT included.
 * One row per country and carrier. Express carriers go up to 5 kg; Redwood Cargo (UK, US, Canada) is per kg with a 10 kg minimum.
 * The FedEx customs fee, paid in Nigeria, is included in the FedEx price and kept in "fee" so it can be shown.
 */
function boje_rates_intl_sample() {
	$bands = array( 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15 );
	// zone => carrier => array( days, fee per band (4), prices per band 2/3/4/5 kg ).
	$zones = array(
		'us'     => array(
			'FedEx'          => array( '5 to 8', array( 28000, 35000, 40000, 40000 ), array( 101995, 156990, 196990, 217490 ) ),
			'DHL'            => array( '3 to 5', null, array( 107990, 171490, 231990, 290490 ) ),
			'UPS'            => array( '6 to 8', null, array( 140990, 182490, 211990, 246490 ) ),
			'Aramex Premium' => array( '8 to 12', null, array( 283990, 291490, 298990, 306490 ) ),
		),
		'ca'     => array(
			'FedEx'          => array( '6 to 10', array( 40000, 40000, 45000, 45000 ), array( 137990, 169490, 207990, 236490 ) ),
			'DHL'            => array( '3 to 5', null, array( 107990, 171490, 231990, 290490 ) ),
			'Aramex Premium' => array( '8 to 12', null, array( 283990, 291490, 298990, 306490 ) ),
		),
		'gb'     => array(
			'FedEx'          => array( '3 to 5', null, array( 92490, 130990, 174490, 196490 ) ),
			'DHL'            => array( '3 to 5', null, array( 94990, 144490, 190990, 235490 ) ),
			'UPS'            => array( '6 to 8', null, array( 128990, 155490, 193990, 223490 ) ),
			'Aramex Premium' => array( '6 to 8', null, array( 140990, 148490, 155990, 163490 ) ),
		),
		'eu'     => array(
			'FedEx'          => array( '6 to 7', array( 35000, 40000, 50000, 50000 ), array( 102490, 137490, 177990, 196490 ) ),
			'DHL'            => array( '3 to 5', null, array( 114990, 181490, 239990, 296490 ) ),
			'UPS'            => array( '6 to 8', null, array( 142990, 177490, 204990, 234490 ) ),
			'Aramex Premium' => array( '8 to 12', null, array( 245990, 253490, 260990, 268490 ) ),
		),
		'se'     => array(
			'FedEx'          => array( '6 to 8', array( 35000, 40000, 50000, 50000 ), array( 112990, 159490, 190990, 205490 ) ),
			'DHL'            => array( '3 to 5', null, array( 114990, 181490, 239990, 296490 ) ),
			'UPS'            => array( '6 to 8', null, array( 142990, 177490, 204990, 234490 ) ),
			'Aramex Premium' => array( '8 to 12', null, array( 245990, 253490, 260990, 268490 ) ),
		),
		'pl'     => array(
			'DHL'            => array( '3 to 5', null, array( 114990, 181490, 239990, 296490 ) ),
			'UPS'            => array( '6 to 8', null, array( 149990, 200490, 232990, 268490 ) ),
			'Aramex Premium' => array( '8 to 12', null, array( 245990, 253490, 260990, 268490 ) ),
		),
		'gh'     => array(
			'FedEx' => array( '6 to 10', null, array( 111990, 145490, 184990, 217990 ) ),
			'DHL'   => array( '4 to 7', null, array( 95990, 149490, 193990, 236490 ) ),
			'UPS'   => array( '6 to 8', null, array( 126990, 152490, 189990, 219490 ) ),
		),
		'ae'     => array(
			'FedEx' => array( '6 to 10', array( 35000, 40000, 50000, 50000 ), array( 135990, 185490, 235990, 263490 ) ),
			'DHL'   => array( '4 to 6', null, array( 122990, 193490, 256990, 321490 ) ),
			'UPS'   => array( '7 to 10', null, array( 149990, 200490, 232990, 268490 ) ),
		),
		'cn'     => array(
			'FedEx' => array( '6 to 10', array( 35000, 40000, 50000, 50000 ), array( 123990, 169490, 191990, 226490 ) ),
			'DHL'   => array( '4 to 6', null, array( 131990, 202490, 265990, 330490 ) ),
			'UPS'   => array( '7 to 10', null, array( 178990, 212490, 246990, 283490 ) ),
		),
		'jp'     => array(
			'FedEx' => array( '6 to 10', null, array( 123990, 169490, 191990, 226490 ) ),
			'DHL'   => array( '4 to 6', null, array( 131990, 202490, 265990, 330490 ) ),
			'UPS'   => array( '7 to 10', null, array( 178990, 212490, 246990, 283490 ) ),
		),
		'au'     => array(
			'FedEx' => array( '4 to 8', null, array( 123990, 169490, 191990, 226490 ) ),
			'DHL'   => array( '4 to 6', null, array( 131990, 202490, 265990, 330490 ) ),
			'UPS'   => array( '7 to 10', null, array( 193990, 231490, 268990, 309490 ) ),
		),
	);
	$countries = array(
		'us' => array( 'US' ), 'ca' => array( 'CA' ), 'gb' => array( 'GB' ),
		'eu' => array( 'FR', 'DE', 'ES', 'IT', 'NL', 'BE' ), 'se' => array( 'SE' ), 'pl' => array( 'PL' ),
		'gh' => array( 'GH' ), 'ae' => array( 'AE' ), 'cn' => array( 'CN' ), 'jp' => array( 'JP' ), 'au' => array( 'AU' ),
	);
	$cargo = array( 'GB' => 9500, 'US' => 15500, 'CA' => 16500 );
	$rows  = array();
	foreach ( $countries as $zone => $codes ) {
		foreach ( $codes as $code ) {
			foreach ( $zones[ $zone ] as $carrier => $c ) {
				$prices = array_fill( 0, count( $bands ), '' );
				$fees   = array_fill( 0, count( $bands ), '' );
				foreach ( $c[2] as $i => $price ) {
					$fee          = $c[1] ? $c[1][ $i ] : 0;
					$prices[ $i ] = $price + $fee;
					$fees[ $i ]   = $fee ? $fee : '';
				}
				$rows[] = array( 'code' => $code, 'carrier' => $carrier, 'days' => $c[0], 'fees' => $fees, 'prices' => $prices );
			}
			if ( isset( $cargo[ $code ] ) ) {
				$prices = array();
				foreach ( $bands as $b ) {
					$prices[] = $cargo[ $code ] * max( 10, $b );
				}
				$rows[] = array( 'code' => $code, 'carrier' => 'Redwood Cargo', 'days' => '5 to 10', 'fees' => array_fill( 0, count( $bands ), '' ), 'prices' => $prices );
			}
		}
	}
	return array( 'bands' => $bands, 'rows' => $rows, 'source' => 'redwood-2026-11' );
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
	$all = boje_rates_quotes( $country, $kg );
	return $all ? $all[0] : null;
}

/** Every carrier quote abroad for a country and weight, cheapest first. Rows for "*" are used when the country has none. */
function boje_rates_quotes( $country, $kg ) {
	$kg   = max( 0, (float) $kg );
	$t    = boje_rates_intl();
	$band = null;
	foreach ( $t['bands'] as $i => $b ) {
		if ( $kg <= (float) $b + 0.0001 ) {
			$band = $i;
			break;
		}
	}
	if ( null === $band ) {
		return array(); // Heavier than the largest band.
	}
	$out = array();
	foreach ( array( $country, '*' ) as $want ) {
		foreach ( $t['rows'] as $r ) {
			if ( $r['code'] !== $want ) {
				continue;
			}
			$price = $r['prices'][ $band ] ?? '';
			if ( '' === (string) $price ) {
				continue;
			}
			$fee   = $r['fees'][ $band ] ?? '';
			$out[] = array(
				'cost'    => (float) $price,
				'carrier' => ( $r['carrier'] ?? '' ) !== '' ? $r['carrier'] : 'Delivery',
				'label'   => ( ( $r['carrier'] ?? '' ) !== '' ? $r['carrier'] : boje_rates_country_name( $country ) ) . ( (float) $fee > 0 ? ' incl. customs fee' : '' ),
				'days'    => $r['days'],
				'fee'     => (float) $fee,
				'note'    => 'up to ' . $t['bands'][ $band ] . ' kg',
			);
		}
		if ( $out ) {
			break;
		}
	}
	usort( $out, function ( $a, $b ) {
		return $a['cost'] <=> $b['cost'];
	} );
	return $out;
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
	$c = WC()->customer;
	if ( $c && 'NG' === $c->get_shipping_country() && '' === (string) $c->get_shipping_state() ) {
		return '<p class="boje-no-rate">Choose your state above to see the delivery price.</p>';
	}
	return '<p class="boje-no-rate">We could not find a delivery price for this address and parcel weight yet. Please check the country and state. If you are somewhere we do not list, or your order is heavy, contact us and we will send you a quote.</p>';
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
			$fees   = array();
			foreach ( $bands as $i => $b ) {
				$prices[] = boje_rates_money( $r['prices'][ $i ] ?? '' );
				$fees[]   = boje_rates_money( $r['fees'][ $i ] ?? '' );
			}
			$rows[] = array( 'code' => $code, 'carrier' => sanitize_text_field( $r['carrier'] ?? '' ), 'days' => sanitize_text_field( $r['days'] ?? '' ), 'fees' => $fees, 'prices' => $prices );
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
		fputcsv( $out, boje_rates_intl_csv_head( $t['bands'] ) );
		foreach ( $t['rows'] as $r ) {
			fputcsv( $out, boje_rates_intl_csv_row( $r, count( $t['bands'] ) ) );
		}
	}
	fclose( $out );
	exit;
} );

/** International CSV columns: country, carrier, days, then one price column per weight band, then the FedEx-style customs fee included in each price. */
function boje_rates_intl_csv_head( $bands ) {
	$head = array( 'country_code', 'country', 'carrier', 'delivery_days' );
	foreach ( $bands as $b ) {
		$head[] = 'up_to_' . $b . 'kg';
	}
	foreach ( $bands as $b ) {
		$head[] = 'customs_fee_included_' . $b . 'kg';
	}
	return $head;
}
function boje_rates_intl_csv_row( $r, $n ) {
	$prices = array_pad( array_slice( (array) $r['prices'], 0, $n ), $n, '' );
	$fees   = array_pad( array_slice( (array) ( $r['fees'] ?? array() ), 0, $n ), $n, '' );
	return array_merge( array( $r['code'], boje_rates_country_name( $r['code'] ), $r['carrier'] ?? '', $r['days'] ), $prices, $fees );
}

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
		$pcol  = array();
		$fcol  = array();
		$col   = array();
		foreach ( $head as $i => $h ) {
			$h = strtolower( trim( $h ) );
			if ( preg_match( '/^customs_fee\D*([0-9.]+)/', $h, $m ) ) {
				$fcol[ (string) (float) $m[1] ] = $i;
			} elseif ( preg_match( '/^up_to_([0-9.]+)/', $h, $m ) ) {
				$bands[]  = (float) $m[1];
				$pcol[]   = $i;
			} else {
				$col[ $h ] = $i;
			}
		}
		$rows = array();
		while ( ( $r = fgetcsv( $fh ) ) !== false ) {
			$code = boje_rates_country_code( $r[0] ?? '', $r[ $col['country'] ?? 1 ] ?? '' );
			if ( '' === $code ) {
				continue;
			}
			$prices = array();
			$fees   = array();
			foreach ( $bands as $i => $b ) {
				$prices[] = boje_rates_money( $r[ $pcol[ $i ] ] ?? '' );
				$fi       = $fcol[ (string) (float) $b ] ?? null;
				$fees[]   = null === $fi ? '' : boje_rates_money( $r[ $fi ] ?? '' );
			}
			$rows[] = array(
				'code'    => $code,
				'carrier' => isset( $col['carrier'] ) ? sanitize_text_field( $r[ $col['carrier'] ] ?? '' ) : '',
				'days'    => sanitize_text_field( $r[ $col['delivery_days'] ?? 2 ] ?? '' ),
				'fees'    => $fees,
				'prices'  => $prices,
			);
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
			.boje-rates .intl-wrap .carrier input{width:130px;min-width:130px}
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
					<thead><tr><th>Country</th><th class="carrier">Carrier</th><th class="days">Days</th><?php foreach ( $t['bands'] as $b ) : ?><th>≤ <?php echo esc_html( $b ); ?> kg</th><?php endforeach; ?><th>Remove</th></tr></thead>
					<tbody>
					<?php
					$rows   = $t['rows'];
					$rows[] = array( 'code' => '', 'carrier' => '', 'days' => '', 'prices' => array(), 'fees' => array() );
					foreach ( $rows as $i => $r ) :
						?>
						<tr>
							<td><select name="intl[<?php echo (int) $i; ?>][code]"><option value="">Add a country…</option><option value="*" <?php selected( $r['code'], '*' ); ?>>All other countries</option><?php foreach ( $countries as $cc => $cn ) : if ( 'NG' === $cc ) { continue; } ?><option value="<?php echo esc_attr( $cc ); ?>" <?php selected( $r['code'], $cc ); ?>><?php echo esc_html( html_entity_decode( $cn ) ); ?></option><?php endforeach; ?></select></td>
							<td class="carrier"><input type="text" name="intl[<?php echo (int) $i; ?>][carrier]" value="<?php echo esc_attr( $r['carrier'] ?? '' ); ?>" placeholder="DHL"></td>
							<td class="days"><input type="text" name="intl[<?php echo (int) $i; ?>][days]" value="<?php echo esc_attr( $r['days'] ); ?>" placeholder="3 to 5"></td>
							<?php foreach ( $t['bands'] as $j => $b ) : ?>
								<td><input type="text" inputmode="decimal" name="intl[<?php echo (int) $i; ?>][prices][<?php echo (int) $j; ?>]" value="<?php echo esc_attr( $r['prices'][ $j ] ?? '' ); ?>"><input type="hidden" name="intl[<?php echo (int) $i; ?>][fees][<?php echo (int) $j; ?>]" value="<?php echo esc_attr( $r['fees'][ $j ] ?? '' ); ?>"><?php if ( (float) ( $r['fees'][ $j ] ?? 0 ) > 0 ) : ?><br><small>incl. ₦<?php echo esc_html( number_format( (float) $r['fees'][ $j ] ) ); ?> customs</small><?php endif; ?></td>
							<?php endforeach; ?>
							<td><?php if ( $r['code'] ) : ?><input type="checkbox" name="intl[<?php echo (int) $i; ?>][remove]" value="1" aria-label="Remove this country"><?php endif; ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				</div>
				<p class="description">Prices in ₦, one row per country and carrier; shoppers choose between the carriers listed for their country. An empty price means that carrier does not take parcels of that weight. "All other countries" rows are used for any country without its own rows. To add a row, fill in the last row and save; a new empty row appears each time. If you change the weight bands, save first, then fill in the new columns.</p>
				<p><button class="button button-primary">Save international rates</button></p>
			</form>
		<?php endif; ?>

		<form method="post" style="margin-top:30px">
			<?php wp_nonce_field( 'boje_rates' ); ?>
			<input type="hidden" name="boje_rates_action" value="reset_samples"><input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
			<button class="button-link" onclick="return confirm('Replace both tables with the starting rates (sample Nigeria prices, Redwood card abroad)?')">Restore the starting rates</button>
		</form>
	</div>
	<?php
}

/** Call the shipping row "Delivery" in the cart and checkout. */
add_filter( 'woocommerce_shipping_package_name', function () {
	return 'Delivery';
} );

/** Before an address is complete, say exactly what is missing so the delivery price can show. */
add_filter( 'woocommerce_shipping_may_be_available_html', function () {
	$c = WC()->customer;
	if ( $c && 'NG' === $c->get_shipping_country() && '' === (string) $c->get_shipping_state() ) {
		return '<p class="boje-no-rate">Choose your state above to see the delivery price.</p>';
	}
	return '<p class="boje-no-rate">Enter your country (and state in Nigeria) to see delivery prices.</p>';
} );
