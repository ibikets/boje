<?php
/**
 * Outfit configuration and the price, weight and validation logic shared by the product page and the cart.
 */

defined( 'ABSPATH' ) || exit;

/**
 * The outfit set-up for a product, or null if the product has none.
 *
 * Stored as JSON in the _boje_fit meta:
 * items    [{n: name, p: price, w: weight kg, k: kind}]
 * versions [{n: name, a: price adjustment, w: weight adjustment, img: gallery index}]
 * extras   [{n: name, p: price, w: weight kg}]
 * sizes    ["XS", "S", ...]
 */
function boje_fit_get( $product_id ) {
	$raw = get_post_meta( $product_id, '_boje_fit', true );
	$cfg = is_string( $raw ) ? json_decode( $raw, true ) : ( is_array( $raw ) ? $raw : null );
	if ( ! is_array( $cfg ) || empty( $cfg['items'] ) ) {
		return null;
	}
	return boje_fit_normalise( $cfg );
}

function boje_fit_normalise( $cfg ) {
	$kinds = boje_fit_kinds();
	$out   = array( 'items' => array(), 'versions' => array(), 'extras' => array(), 'sizes' => array() );
	foreach ( (array) ( $cfg['items'] ?? array() ) as $it ) {
		$n = sanitize_text_field( $it['n'] ?? '' );
		if ( '' === $n ) {
			continue;
		}
		$k               = isset( $kinds[ $it['k'] ?? '' ] ) ? $it['k'] : 'none';
		$out['items'][] = array( 'n' => $n, 'p' => max( 0, (float) ( $it['p'] ?? 0 ) ), 'w' => max( 0, (float) ( $it['w'] ?? 0 ) ), 'k' => $k );
	}
	foreach ( (array) ( $cfg['versions'] ?? array() ) as $v ) {
		$n = sanitize_text_field( $v['n'] ?? '' );
		if ( '' === $n ) {
			continue;
		}
		$out['versions'][] = array( 'n' => $n, 'a' => (float) ( $v['a'] ?? 0 ), 'w' => (float) ( $v['w'] ?? 0 ), 'img' => max( 0, (int) ( $v['img'] ?? 0 ) ) );
	}
	foreach ( (array) ( $cfg['extras'] ?? array() ) as $e ) {
		$n = sanitize_text_field( $e['n'] ?? '' );
		if ( '' === $n ) {
			continue;
		}
		$out['extras'][] = array( 'n' => $n, 'p' => max( 0, (float) ( $e['p'] ?? 0 ) ), 'w' => max( 0, (float) ( $e['w'] ?? 0 ) ) );
	}
	$sizes = $cfg['sizes'] ?? array();
	if ( is_string( $sizes ) ) {
		$sizes = explode( ',', $sizes );
	}
	foreach ( $sizes as $s ) {
		$s = strtoupper( trim( sanitize_text_field( $s ) ) );
		if ( '' !== $s ) {
			$out['sizes'][] = $s;
		}
	}
	if ( ! $out['sizes'] ) {
		$out['sizes'] = array( 'XS', 'S', 'M', 'L', 'XL', 'XXL' );
	}
	if ( ! $out['versions'] ) {
		$out['versions'][] = array( 'n' => 'Standard', 'a' => 0, 'w' => 0, 'img' => 0 );
	}
	return $out;
}

function boje_fit_base_price( $cfg ) {
	return array_sum( wp_list_pluck( $cfg['items'], 'p' ) );
}

function boje_fit_base_weight( $cfg ) {
	return array_sum( wp_list_pluck( $cfg['items'], 'w' ) );
}

/** Measurement range for a key, in cm or inches. */
function boje_fit_range( $key, $unit ) {
	$r = boje_fit_opt( 'ranges' )[ $key ];
	if ( 'in' === $unit ) {
		return array( round( $r[1] / 2.54, 1 ), round( $r[2] / 2.54, 1 ) );
	}
	return array( (float) $r[1], (float) $r[2] );
}

/**
 * Works out the unit price, weight and description for one outfit as chosen.
 *
 * @param array $cfg   Normalised outfit set-up.
 * @param array $input ['v' => version index, 'u' => 'cm'|'in', 'items' => [['mode','size','m' => []]], 'ex' => [extra indexes]].
 */
function boje_fit_calc( $cfg, $input ) {
	$kinds  = boje_fit_kinds();
	$ranges = boje_fit_opt( 'ranges' );
	$fee    = (float) boje_fit_opt( 'custom_fee' );
	$unit   = ( isset( $input['u'] ) && 'in' === $input['u'] ) ? 'in' : 'cm';
	$vi     = isset( $input['v'] ) ? (int) $input['v'] : 0;
	if ( ! isset( $cfg['versions'][ $vi ] ) ) {
		$vi = 0;
	}
	$ver    = $cfg['versions'][ $vi ];
	$res    = array( 'ok' => true, 'errors' => array(), 'unit' => 0, 'weight' => 0, 'rows' => array(), 'desc' => array(), 'custom' => false, 'v' => $vi, 'version' => $ver['n'], 'u' => $unit );
	$items  = isset( $input['items'] ) && is_array( $input['items'] ) ? array_values( $input['items'] ) : array();

	foreach ( $cfg['items'] as $i => $it ) {
		$sel  = isset( $items[ $i ] ) && is_array( $items[ $i ] ) ? $items[ $i ] : array();
		$mode = ( isset( $sel['mode'] ) && 'cus' === $sel['mode'] && $kinds[ $it['k'] ]['m'] ) ? 'cus' : 'std';
		$res['unit']   += $it['p'];
		$res['weight'] += $it['w'];
		if ( 'std' === $mode ) {
			$size = isset( $sel['size'] ) ? strtoupper( sanitize_text_field( $sel['size'] ) ) : '';
			if ( 'none' === $it['k'] ) {
				$size = 'One size';
			} elseif ( ! in_array( $size, $cfg['sizes'], true ) ) {
				$res['ok']       = false;
				$res['errors'][] = sprintf( 'Choose a size for the %s.', strtolower( $it['n'] ) );
				$size            = '';
			}
			$res['rows'][] = array( sprintf( '%s (%s)', $it['n'], 'One size' === $size ? 'one size' : 'size ' . $size ), $it['p'] );
			$res['desc'][] = array( $it['n'], 'One size' === $size ? 'One size' : $size . ' (standard)' );
		} else {
			$res['custom'] = true;
			$parts         = array();
			foreach ( $kinds[ $it['k'] ]['m'] as $mk ) {
				$val       = isset( $sel['m'][ $mk ] ) ? (float) str_replace( ',', '.', (string) $sel['m'][ $mk ] ) : 0;
				list( $a, $b ) = boje_fit_range( $mk, $unit );
				if ( ! ( $val >= $a && $val <= $b ) ) {
					$res['ok']       = false;
					$res['errors'][] = sprintf( '%s for the %s must be between %s and %s %s.', $ranges[ $mk ][0], strtolower( $it['n'] ), $a, $b, $unit );
				}
				$parts[] = strtolower( $ranges[ $mk ][0] ) . ' ' . $val;
			}
			$res['rows'][] = array( $it['n'] . ' (custom size)', $it['p'] );
			$res['desc'][] = array( $it['n'], 'Custom: ' . implode( ', ', $parts ) . ' ' . $unit );
			if ( $fee > 0 ) {
				$res['unit'] += $fee;
			}
		}
	}
	if ( $ver['a'] ) {
		$res['rows'][] = array( 'Version: ' . $ver['n'], $ver['a'] );
		$res['unit']  += $ver['a'];
	}
	$res['weight'] += $ver['w'];
	$fees = 0;
	foreach ( $res['desc'] as $d ) {
		if ( 0 === strpos( $d[1], 'Custom:' ) ) {
			$fees += $fee;
		}
	}
	if ( $fees ) {
		$res['rows'][] = array( 'Custom-size fee', $fees );
	}
	$ex = isset( $input['ex'] ) && is_array( $input['ex'] ) ? array_map( 'intval', $input['ex'] ) : array();
	$res['ex'] = array();
	foreach ( $cfg['extras'] as $i => $e ) {
		if ( in_array( $i, $ex, true ) ) {
			$res['ex'][]    = $i;
			$res['rows'][]  = array( 'Extra: ' . $e['n'], $e['p'] );
			$res['desc'][]  = array( 'Extra', $e['n'] );
			$res['unit']   += $e['p'];
			$res['weight'] += $e['w'];
		}
	}
	$res['weight'] = max( 0, round( $res['weight'], 3 ) );
	$res['unit']   = max( 0, round( $res['unit'], 2 ) );
	return $res;
}
