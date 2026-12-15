<?php
/**
 * Shop listing: filters by size, price and colour; card markup helpers; WooCommerce tweaks.
 */

defined( 'ABSPATH' ) || exit;

/** Filters from the shop toolbar (?size=M&max=450000&colour=green). */
add_action( 'woocommerce_product_query', function ( $q ) {
	$meta = (array) $q->get( 'meta_query' );
	if ( ! empty( $_GET['size'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta[] = array( 'key' => '_boje_sizes', 'value' => ',' . strtoupper( sanitize_text_field( wp_unslash( $_GET['size'] ) ) ) . ',', 'compare' => 'LIKE' ); // phpcs:ignore
	}
	if ( ! empty( $_GET['colour'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta[] = array( 'key' => '_boje_colour', 'value' => sanitize_text_field( wp_unslash( $_GET['colour'] ) ) ); // phpcs:ignore
	}
	if ( ! empty( $_GET['price'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$p = sanitize_key( $_GET['price'] ); // phpcs:ignore
		if ( 'over' === $p ) {
			$meta[] = array( 'key' => '_price', 'value' => 450000, 'compare' => '>', 'type' => 'NUMERIC' );
		} elseif ( ctype_digit( $p ) ) {
			$meta[] = array( 'key' => '_price', 'value' => (int) $p, 'compare' => '<=', 'type' => 'NUMERIC' );
		}
	}
	$q->set( 'meta_query', $meta );
} );

/** Colour groups that have products, for the filter. */
function boje_colour_options() {
	global $wpdb;
	$vals = $wpdb->get_col( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_boje_colour' AND pm.meta_value <> '' AND p.post_status = 'publish' AND p.post_type = 'product' ORDER BY meta_value" ); // phpcs:ignore
	return $vals ? $vals : array();
}

function boje_size_options() {
	global $wpdb;
	$rows  = $wpdb->get_col( "SELECT pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_boje_sizes' AND p.post_status = 'publish'" ); // phpcs:ignore
	$order = array( 'XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL' );
	$all   = array();
	foreach ( $rows as $r ) {
		foreach ( array_filter( explode( ',', $r ) ) as $s ) {
			$all[ $s ] = true;
		}
	}
	$all = array_keys( $all );
	usort( $all, function ( $a, $b ) use ( $order ) {
		$ia = array_search( $a, $order, true );
		$ib = array_search( $b, $order, true );
		return ( false === $ia ? 99 : $ia ) - ( false === $ib ? 99 : $ib );
	} );
	return $all;
}

/** One product card, as in the prototype. */
function boje_card( $product ) {
	if ( ! $product ) {
		return;
	}
	$id      = $product->get_id();
	$link    = get_permalink( $id );
	$img     = $product->get_image_id();
	$gallery = $product->get_gallery_image_ids();
	$alt     = $gallery ? $gallery[0] : 0;
	$sw      = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, '_boje_swatches', true ) ) ) );
	?>
	<article class="card">
		<a class="cimg" href="<?php echo esc_url( $link ); ?>">
			<?php if ( '1' === get_post_meta( $id, '_boje_new', true ) ) : ?><span class="tag">NEW</span><?php endif; ?>
			<?php if ( ! $product->is_in_stock() ) : ?><span class="tag out">SOLD OUT</span><?php endif; ?>
			<?php echo $img ? wp_get_attachment_image( $img, 'woocommerce_thumbnail', false, array( 'alt' => $product->get_name(), 'loading' => 'lazy' ) ) : wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore ?>
			<?php echo $alt ? wp_get_attachment_image( $alt, 'woocommerce_thumbnail', false, array( 'class' => 'alt', 'alt' => '', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore ?>
		</a>
		<button type="button" class="qv" data-qv="<?php echo esc_attr( $id ); ?>">QUICK VIEW</button>
		<a href="<?php echo esc_url( $link ); ?>"><h3><?php echo esc_html( $product->get_name() ); ?></h3><p><?php echo wp_kses_post( $product->get_price_html() ); ?></p></a>
		<?php if ( $sw ) : ?>
			<div class="dots" aria-hidden="true"><?php foreach ( $sw as $c ) { if ( preg_match( '/^#[0-9a-fA-F]{3,8}$/', $c ) ) { echo '<i style="background:' . esc_attr( $c ) . '"></i>'; } } ?></div>
		<?php endif; ?>
		<template class="qv-tpl">
			<div class="qv-body">
				<div><?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'alt' => $product->get_name() ) ) : ''; // phpcs:ignore ?></div>
				<div class="qv-txt">
					<h2 class="serif"><?php echo esc_html( $product->get_name() ); ?></h2>
					<div class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					<p class="note"><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
					<a class="btn" href="<?php echo esc_url( $link ); ?>">View outfit</a>
				</div>
			</div>
		</template>
	</article>
	<?php
}

function boje_grid( $products, $cols = 4 ) {
	if ( ! $products ) {
		return;
	}
	echo '<div class="grid c' . (int) $cols . '">';
	foreach ( $products as $p ) {
		boje_card( $p );
	}
	echo '</div>';
}

/** WooCommerce: use our own wrappers and breadcrumbs. */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) {
	$d['delimiter']   = ' / ';
	$d['wrap_before'] = '<nav class="crumb" aria-label="Breadcrumb">';
	$d['wrap_after']  = '</nav>';
	return $d;
} );
add_filter( 'loop_shop_per_page', function () {
	return 24;
} );
add_filter( 'woocommerce_catalog_orderby', function () {
	return array(
		'menu_order' => 'Featured',
		'date'       => 'Newest',
		'price'      => 'Price low to high',
		'price-desc' => 'Price high to low',
	);
} );
/** Bag wording. */
add_filter( 'gettext', function ( $t, $text, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $t;
	}
	$map = array(
		'Cart'               => 'Bag',
		'Cart totals'        => 'Order summary',
		'View cart'          => 'View bag',
		'Update cart'        => 'Update bag',
		'Proceed to checkout' => 'Proceed to checkout',
		'Your cart is currently empty.' => 'Your bag is empty.',
		'Return to shop'     => 'Shop the collection',
	);
	return $map[ $text ] ?? $t;
}, 10, 3 );

/** Carrier dropdown text with the price first, so it never gets cut off on phones: "DHL: ₦9,600 (1 to 2 days)". */
function boje_carrier_option_label( $method ) {
	$label = $method->get_label();
	$days  = '';
	if ( preg_match( '/^(.*?)\s*\((.*)\)\s*$/', $label, $m ) ) {
		$label = $m[1];
		$days  = str_replace( ' working days', ' days', $m[2] );
	}
	$cost  = (float) $method->get_cost() + (float) array_sum( $method->get_taxes() );
	$price = $cost > 0 ? html_entity_decode( wp_strip_all_tags( wc_price( $cost ) ) ) : 'Free';
	return $label . ': ' . $price . ( $days ? ' (' . $days . ')' : '' );
}
