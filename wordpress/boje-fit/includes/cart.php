<?php
/**
 * Product page form, cart pricing and order line details for outfits.
 */

defined( 'ABSPATH' ) || exit;

/** Prints the outfit form: version, items with standard or custom sizes, extras, live breakdown, add to bag. */
function boje_fit_render_form( $product ) {
	$cfg = boje_fit_get( $product->get_id() );
	if ( ! $cfg || ! $product->is_purchasable() ) {
		woocommerce_template_single_add_to_cart();
		return;
	}
	if ( ! $product->is_in_stock() ) {
		echo '<p class="stock out-of-stock">Sold out</p>';
		return;
	}
	$kinds = boje_fit_kinds();
	$o     = boje_fit_opt();
	$ranges = array();
	foreach ( $o['ranges'] as $k => $r ) {
		$ranges[ $k ] = array( $r[0], (float) $r[1], (float) $r[2] );
	}
	$data = array(
		'cfg'    => $cfg,
		'fee'    => (float) $o['custom_fee'],
		'ranges' => $ranges,
		'kinds'  => array_map( function ( $k ) { return $k['m']; }, $kinds ),
		'cur'    => html_entity_decode( get_woocommerce_currency_symbol() ),
		'pack'   => (float) $o['packaging_kg'],
	);
	$single = 1 === count( $cfg['versions'] ) && 'Standard' === $cfg['versions'][0]['n'] && ! $cfg['versions'][0]['a'];
	$money  = function ( $n ) {
		return wp_strip_all_tags( wc_price( $n ) );
	};
	?>
	<form class="cart boje-fit" method="post" enctype="multipart/form-data" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" data-boje="<?php echo esc_attr( wp_json_encode( $data ) ); ?>" novalidate>
		<input type="hidden" name="boje[v]" value="0">
		<input type="hidden" name="boje[u]" value="cm">
		<?php if ( ! $single ) : ?>
			<span class="lab">VERSION</span>
			<div class="chips v" role="radiogroup" aria-label="Version">
				<?php foreach ( $cfg['versions'] as $i => $v ) : ?>
					<button type="button" data-v="<?php echo esc_attr( $i ); ?>" class="<?php echo 0 === $i ? 'on' : ''; ?>"><?php echo esc_html( $v['n'] ); ?><?php echo $v['a'] ? esc_html( ' (' . ( $v['a'] > 0 ? '+' : '' ) . $money( $v['a'] ) . ')' ) : ''; ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<span class="lab"><?php echo count( $cfg['items'] ) > 1 ? 'ITEMS IN THIS OUTFIT' : 'SIZE'; ?></span>
		<?php foreach ( $cfg['items'] as $i => $it ) : $ms = $kinds[ $it['k'] ]['m']; ?>
			<div class="item" data-i="<?php echo esc_attr( $i ); ?>">
				<input type="hidden" name="boje[items][<?php echo esc_attr( $i ); ?>][mode]" value="std">
				<input type="hidden" name="boje[items][<?php echo esc_attr( $i ); ?>][size]" value="">
				<div class="ih"><span><?php echo esc_html( ( count( $cfg['items'] ) > 1 ? ( $i + 1 ) . '  ' : '' ) . strtoupper( $it['n'] ) ); ?></span><span><?php echo esc_html( $money( $it['p'] ) ); ?></span></div>
				<?php if ( $ms ) : ?>
					<div class="seg"><button type="button" data-mode="std" class="on">Standard</button><button type="button" data-mode="cus">Custom</button></div>
					<div class="std"><span class="sub">SIZE</span><div class="chips">
						<?php foreach ( $cfg['sizes'] as $s ) : ?>
							<button type="button" data-sz="<?php echo esc_attr( $s ); ?>"><?php echo esc_html( $s ); ?></button>
						<?php endforeach; ?>
					</div></div>
					<div class="cus" hidden><span class="sub">MEASUREMENTS</span><div class="flds">
						<?php foreach ( $ms as $mk ) : ?>
							<label><?php echo esc_html( $o['ranges'][ $mk ][0] ); ?><input name="boje[items][<?php echo esc_attr( $i ); ?>][m][<?php echo esc_attr( $mk ); ?>]" data-m="<?php echo esc_attr( $mk ); ?>" inputmode="decimal" autocomplete="off"></label>
						<?php endforeach; ?>
					</div>
					<div style="margin-top:10px"><span class="seg unit"><button type="button" data-u="cm" class="on">cm</button><button type="button" data-u="in">in</button></span></div>
					<?php if ( $o['custom_fee'] > 0 ) : ?>
						<p class="fee">Custom size: +<?php echo esc_html( $money( $o['custom_fee'] ) ); ?><?php echo $o['custom_days'] ? esc_html( ' and about ' . (int) $o['custom_days'] . ' extra working days' ) : ''; ?>.</p>
					<?php endif; ?>
					<details><summary>How to measure</summary><?php echo esc_html( $o['measure_help'] ); ?></details></div>
				<?php else : ?>
					<p class="note">One size.</p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php if ( $cfg['extras'] ) : ?>
			<span class="lab">OPTIONAL EXTRAS</span>
			<?php foreach ( $cfg['extras'] as $i => $e ) : ?>
				<div class="extra"><label><input type="checkbox" name="boje[ex][]" value="<?php echo esc_attr( $i ); ?>" data-ex="<?php echo esc_attr( $i ); ?>"> <?php echo esc_html( $e['n'] ); ?></label><span>+<?php echo esc_html( $money( $e['p'] ) ); ?></span></div>
			<?php endforeach; ?>
		<?php endif; ?>

		<span class="lab">PRICE BREAKDOWN</span>
		<table class="bk" aria-live="polite"><tbody></tbody></table>
		<p class="note wt" style="margin:8px 0 0"></p>

		<div class="buy">
			<div class="qty"><button type="button" data-q="-1" aria-label="Fewer">−</button><input type="number" name="quantity" value="1" min="1" max="10" aria-label="Quantity" readonly><button type="button" data-q="1" aria-label="More">+</button></div>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="btn single_add_to_cart_button">Add to bag</button>
		</div>
		<div class="err" role="alert"></div>
	</form>
	<?php
	wp_enqueue_script( 'boje-fit', BOJE_FIT_URL . 'assets/fit.js', array(), BOJE_FIT_VERSION, true );
}

/** Reads the posted outfit choices. */
function boje_fit_posted() {
	if ( empty( $_POST['boje'] ) || ! is_array( $_POST['boje'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return array();
	}
	return wc_clean( wp_unslash( $_POST['boje'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

add_filter( 'woocommerce_add_to_cart_validation', function ( $passed, $product_id ) {
	$cfg = boje_fit_get( $product_id );
	if ( ! $cfg ) {
		return $passed;
	}
	$in = boje_fit_posted();
	if ( ! $in ) {
		wc_add_notice( 'Choose your sizes on the outfit page before adding it to your bag.', 'error' );
		return false;
	}
	$res = boje_fit_calc( $cfg, $in );
	if ( ! $res['ok'] ) {
		foreach ( array_unique( $res['errors'] ) as $err ) {
			wc_add_notice( $err, 'error' );
		}
		return false;
	}
	return $passed;
}, 10, 2 );

add_filter( 'woocommerce_add_cart_item_data', function ( $data, $product_id ) {
	$cfg = boje_fit_get( $product_id );
	if ( ! $cfg ) {
		return $data;
	}
	$res          = boje_fit_calc( $cfg, boje_fit_posted() );
	$data['boje'] = array(
		'unit'    => $res['unit'],
		'weight'  => $res['weight'],
		'desc'    => $res['desc'],
		'rows'    => $res['rows'],
		'version' => $res['version'],
		'v'       => $res['v'],
		'custom'  => $res['custom'],
		'single'  => 1 === count( $cfg['versions'] ) && 'Standard' === $cfg['versions'][0]['n'],
	);
	return $data;
}, 10, 2 );

add_filter( 'woocommerce_get_cart_item_from_session', function ( $item, $values ) {
	if ( isset( $values['boje'] ) ) {
		$item['boje'] = $values['boje'];
	}
	return $item;
}, 10, 2 );

add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		if ( isset( $item['boje'] ) ) {
			$item['data']->set_price( $item['boje']['unit'] );
			$item['data']->set_weight( $item['boje']['weight'] );
		}
	}
}, 20 );

add_filter( 'woocommerce_get_item_data', function ( $lines, $item ) {
	if ( empty( $item['boje'] ) ) {
		return $lines;
	}
	if ( empty( $item['boje']['single'] ) ) {
		$lines[] = array( 'key' => 'Version', 'value' => esc_html( $item['boje']['version'] ) );
	}
	foreach ( $item['boje']['desc'] as $d ) {
		$lines[] = array( 'key' => esc_html( $d[0] ), 'value' => esc_html( $d[1] ) );
	}
	if ( ! empty( $item['boje']['rows'] ) && ( is_cart() || is_checkout() ) ) {
		$parts = array();
		foreach ( $item['boje']['rows'] as $r ) {
			$parts[] = esc_html( $r[0] ) . ' ' . wp_strip_all_tags( wc_price( $r[1] ) );
		}
		$lines[] = array( 'key' => 'Price breakdown', 'value' => implode( ' + ', $parts ) );
	}
	$lines[] = array( 'key' => 'Weight', 'value' => esc_html( wc_format_weight( $item['boje']['weight'] ) . ' each' ) );
	return $lines;
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $line, $key, $values ) {
	if ( empty( $values['boje'] ) ) {
		return;
	}
	$b = $values['boje'];
	if ( empty( $b['single'] ) ) {
		$line->add_meta_data( 'Version', $b['version'] );
	}
	foreach ( $b['desc'] as $d ) {
		$line->add_meta_data( $d[0], $d[1] );
	}
	$line->add_meta_data( '_boje_weight', $b['weight'] );
	if ( ! empty( $b['custom'] ) ) {
		$line->add_meta_data( '_boje_custom', 1 );
	}
}, 10, 3 );

/** In shop grids, outfits link to their page instead of adding straight to the bag. */
add_filter( 'woocommerce_product_add_to_cart_url', function ( $url, $product ) {
	return boje_fit_get( $product->get_id() ) ? $product->get_permalink() : $url;
}, 10, 2 );
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return boje_fit_get( $product->get_id() ) ? 'Choose sizes' : $text;
}, 10, 2 );
add_filter( 'woocommerce_product_supports', function ( $supports, $feature, $product ) {
	if ( 'ajax_add_to_cart' === $feature && boje_fit_get( $product->get_id() ) ) {
		return false;
	}
	return $supports;
}, 10, 3 );

/** "From ₦x" for outfits with more than one item. */
add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	if ( is_admin() ) {
		return $html;
	}
	$cfg = boje_fit_get( $product->get_id() );
	if ( $cfg && count( $cfg['items'] ) > 1 ) {
		return 'From ' . wc_price( boje_fit_base_price( $cfg ) );
	}
	return $html;
}, 10, 2 );

/** Admin order screen: flag custom-size lines. */
add_action( 'woocommerce_after_order_itemmeta', function ( $item_id, $item ) {
	if ( $item instanceof WC_Order_Item_Product && $item->get_meta( '_boje_custom' ) ) {
		echo '<p style="color:#6B1D2A;font-weight:600;margin:4px 0 0">Custom-size item: make to the measurements above.</p>';
	}
}, 10, 2 );

/** Total order weight: shown in the cart and checkout totals, saved on the order. */
function boje_fit_cart_weight() {
	if ( ! WC()->cart ) {
		return 0;
	}
	return (float) WC()->cart->get_cart_contents_weight() + (float) boje_fit_opt( 'packaging_kg' );
}
function boje_fit_weight_row() {
	$w = boje_fit_cart_weight();
	if ( $w <= 0 ) {
		return;
	}
	printf(
		'<tr class="boje-weight"><th>Total weight</th><td data-title="Total weight">%s <small>(includes %s packaging)</small></td></tr>',
		esc_html( wc_format_weight( $w ) ),
		esc_html( wc_format_weight( boje_fit_opt( 'packaging_kg' ) ) )
	);
}
add_action( 'woocommerce_cart_totals_before_shipping', 'boje_fit_weight_row' );
add_action( 'woocommerce_review_order_before_shipping', 'boje_fit_weight_row' );

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	$order->update_meta_data( '_boje_total_weight', boje_fit_cart_weight() );
} );

function boje_fit_order_weight( $order ) {
	$w = $order->get_meta( '_boje_total_weight' );
	return '' === $w ? null : (float) $w;
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', function ( $order ) {
	$w = boje_fit_order_weight( $order );
	if ( null !== $w ) {
		echo '<p><strong>Total weight:</strong> ' . esc_html( wc_format_weight( $w ) ) . '</p>';
	}
} );
add_filter( 'woocommerce_get_order_item_totals', function ( $rows, $order ) {
	$w = boje_fit_order_weight( $order );
	if ( null === $w ) {
		return $rows;
	}
	$new = array();
	foreach ( $rows as $k => $r ) {
		if ( 'shipping' === $k ) {
			$new['boje_weight'] = array( 'label' => 'Total weight:', 'value' => esc_html( wc_format_weight( $w ) ) );
		}
		$new[ $k ] = $r;
	}
	if ( ! isset( $new['boje_weight'] ) ) {
		$new = array_merge( array( 'boje_weight' => array( 'label' => 'Total weight:', 'value' => esc_html( wc_format_weight( $w ) ) ) ), $new );
	}
	return $new;
}, 10, 2 );
