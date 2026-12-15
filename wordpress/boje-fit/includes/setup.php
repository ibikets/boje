<?php
/**
 * One-click store set-up: store settings, bank transfer, shipping zones, categories, sample outfits, pages and menus.
 * Safe to run more than once: anything that already exists is left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Boje store set-up', 'Boje set-up', 'manage_woocommerce', 'boje-setup', 'boje_fit_setup_page' );
}, 62 );

function boje_fit_setup_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$log = array();
	if ( isset( $_POST['boje_run_setup'] ) && check_admin_referer( 'boje_setup' ) ) {
		$parts = isset( $_POST['parts'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['parts'] ) ) : array();
		$log   = boje_fit_run_setup( $parts );
	}
	?>
	<div class="wrap">
		<h1>Boje store set-up</h1>
		<p>Sets up the store the way the prototype works. Anything that already exists is kept, so this is safe to run again.</p>
		<?php if ( $log ) : ?>
			<div class="notice notice-success"><ul style="list-style:disc;padding-left:20px"><?php foreach ( $log as $l ) { echo '<li>' . esc_html( $l ) . '</li>'; } ?></ul></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'boje_setup' ); ?>
			<?php
			$parts = array(
				'settings' => 'Store settings: Naira with no decimals, kg and cm, Nigeria as the store country, guest checkout',
				'payments' => 'Payments: turn on Direct bank transfer only (add your bank account details afterwards)',
				'shipping' => 'Shipping zones: Nigeria, Africa, Europe, North America, each with DHL, FedEx, UPS and Redwood demo rates',
				'catalog'  => 'Categories and the 5 sample outfits from the prototype, with photos',
				'pages'    => 'Pages: home, about, contact, size guide, FAQs and policies; classic cart and checkout; menus',
			);
			foreach ( $parts as $k => $label ) {
				echo '<p><label><input type="checkbox" name="parts[]" value="' . esc_attr( $k ) . '" checked> ' . esc_html( $label ) . '</label></p>';
			}
			?>
			<p><button class="button button-primary" name="boje_run_setup" value="1">Run set-up</button></p>
		</form>
	</div>
	<?php
}

function boje_fit_run_setup( $parts ) {
	$log = array();
	if ( in_array( 'settings', $parts, true ) ) {
		$opts = array(
			'woocommerce_currency'                  => 'NGN',
			'woocommerce_currency_pos'              => 'left',
			'woocommerce_price_num_decimals'        => '0',
			'woocommerce_price_thousand_sep'        => ',',
			'woocommerce_price_decimal_sep'         => '.',
			'woocommerce_weight_unit'               => 'kg',
			'woocommerce_dimension_unit'            => 'cm',
			'woocommerce_enable_guest_checkout'     => 'yes',
			'woocommerce_enable_checkout_login_reminder' => 'yes',
			'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
			'woocommerce_enable_coupons'            => 'no',
			'woocommerce_calc_taxes'                => 'no',
			'woocommerce_ship_to_countries'         => '',
			'woocommerce_shipping_cost_requires_address' => 'no',
			'woocommerce_enable_reviews'            => 'no',
			'woocommerce_cart_redirect_after_add'   => 'yes',
			'woocommerce_hold_stock_minutes'        => '',
			'woocommerce_coming_soon'               => get_option( 'woocommerce_coming_soon', 'no' ),
		);
		if ( ! get_option( 'woocommerce_default_country' ) || 'US:CA' === get_option( 'woocommerce_default_country' ) ) {
			$opts['woocommerce_default_country'] = 'NG:LA';
		}
		foreach ( $opts as $k => $v ) {
			update_option( $k, $v );
		}
		$log[] = 'Store settings updated (NGN, kg, guest checkout, no taxes or coupons for now).';
	}

	if ( in_array( 'payments', $parts, true ) ) {
		$bacs = get_option( 'woocommerce_bacs_settings', array() );
		$bacs = wp_parse_args(
			array(
				'enabled'      => 'yes',
				'title'        => 'Pay by bank transfer',
				'description'  => 'Transfer the order total to our bank account. Your bank details and order number appear after you place the order and in your confirmation email. Your order is confirmed once the payment arrives.',
				'instructions' => boje_fit_opt( 'transfer_note' ),
			),
			$bacs
		);
		update_option( 'woocommerce_bacs_settings', $bacs );
		foreach ( array( 'cod', 'cheque' ) as $g ) {
			$s = get_option( 'woocommerce_' . $g . '_settings', array() );
			if ( is_array( $s ) ) {
				$s['enabled'] = 'no';
				update_option( 'woocommerce_' . $g . '_settings', $s );
			}
		}
		$log[] = 'Direct bank transfer turned on. Add the account name, number and bank in WooCommerce, Settings, Payments, Direct bank transfer.';
	}

	if ( in_array( 'shipping', $parts, true ) && class_exists( 'WC_Shipping_Zone' ) ) {
		$zones = array(
			'Nigeria'       => array( array( 'country', 'NG' ), "DHL | 6000 | 1800 | 1 to 2\nFedEx | 6500 | 1900 | 1 to 2\nUPS | 6300 | 1850 | 1 to 3\nRedwood | 4500 | 1400 | 2 to 4" ),
			'Africa'        => array( array( 'continent', 'AF' ), "DHL | 22000 | 6500 | 3 to 5\nFedEx | 24000 | 7000 | 3 to 5\nUPS | 23500 | 6800 | 3 to 6\nRedwood | 18000 | 5200 | 5 to 8" ),
			'Europe'        => array( array( 'continent', 'EU' ), "DHL | 28000 | 8000 | 2 to 4\nFedEx | 30000 | 8200 | 2 to 4\nUPS | 29500 | 8100 | 2 to 5\nRedwood | 24000 | 6800 | 5 to 8" ),
			'North America' => array( array( 'continent', 'NA' ), "DHL | 32000 | 9000 | 3 to 5\nFedEx | 31000 | 9200 | 3 to 5\nUPS | 30500 | 9100 | 3 to 5\nRedwood | 27000 | 7800 | 6 to 9" ),
		);
		$existing = array();
		foreach ( WC_Shipping_Zones::get_zones() as $z ) {
			$existing[] = $z['zone_name'];
		}
		$order = 0;
		foreach ( $zones as $name => $z ) {
			$order++;
			if ( in_array( $name, $existing, true ) ) {
				continue;
			}
			$zone = new WC_Shipping_Zone();
			$zone->set_zone_name( $name );
			$zone->set_zone_order( $order );
			$zone->add_location( $z[0][1], $z[0][0] );
			$zone->save();
			$iid = $zone->add_shipping_method( 'boje_carriers' );
			update_option( 'woocommerce_boje_carriers_' . $iid . '_settings', array( 'title' => 'Delivery', 'rates' => $z[1] ) );
			$log[] = 'Shipping zone added: ' . $name . '.';
		}
		$log[] = 'Shipping rates are demo values from the prototype. Edit them in WooCommerce, Settings, Shipping.';
	}

	if ( in_array( 'catalog', $parts, true ) ) {
		$log = array_merge( $log, boje_fit_setup_catalog() );
	}
	if ( in_array( 'pages', $parts, true ) ) {
		$log = array_merge( $log, boje_fit_setup_pages() );
	}
	return $log;
}

/** Adds a photo from the plugin's demo folder to the media library once. */
function boje_fit_demo_image( $name ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_boje_demo', 'meta_value' => $name, 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $found ) {
		return (int) $found[0];
	}
	$src = BOJE_FIT_DIR . 'demo/' . $name . '.jpg';
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$up = wp_upload_bits( 'boje-' . $name . '.jpg', null, file_get_contents( $src ) ); // phpcs:ignore
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => ucwords( str_replace( '_', ' ', $name ) ), 'post_status' => 'inherit' ), $up['file'] );
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_boje_demo', $name );
	return (int) $id;
}

function boje_fit_setup_catalog() {
	$log  = array();
	$cats = array( 'dresses' => 'Dresses', 'sets' => 'Sets', 'occasion-wear' => 'Occasion wear', 'accessories' => 'Accessories' );
	$tile = array( 'dresses' => 'green_close', 'sets' => 'safari_lean', 'occasion-wear' => 'tassel_a', 'accessories' => 'blue' );
	$ids  = array();
	foreach ( $cats as $slug => $name ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $t ) {
			$r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			if ( is_wp_error( $r ) ) {
				continue;
			}
			$ids[ $slug ] = (int) $r['term_id'];
			update_term_meta( $ids[ $slug ], 'thumbnail_id', boje_fit_demo_image( $tile[ $slug ] ) );
			$log[] = 'Category added: ' . $name . '.';
		} else {
			$ids[ $slug ] = (int) $t->term_id;
		}
	}
	$todo = '[Description to be supplied.]';
	$products = array(
		array( 'sku' => 'BA-IVY', 'name' => 'Ivy Gown', 'cats' => array( 'dresses' ), 'colour' => 'green', 'sw' => '#8fb339, #1c1c1a', 'new' => 1, 'imgs' => array( 'green_full', 'green_close' ),
			'blurb' => 'Textured knit gown with a striped waist panel and sculpted shoulders.',
			'cfg' => array( 'sizes' => 'XS,S,M,L,XL', 'items' => array( array( 'n' => 'Gown', 'p' => 420000, 'w' => 1.9, 'k' => 'dress' ) ), 'extras' => array(),
				'versions' => array( array( 'n' => 'Lime green', 'a' => 0, 'w' => 0, 'img' => 0 ), array( 'n' => 'Lime green, lined', 'a' => 30000, 'w' => .2, 'img' => 1 ) ) ) ),
		array( 'sku' => 'BA-SAFARI', 'name' => 'Safari Set', 'cats' => array( 'sets' ), 'colour' => 'white', 'sw' => '#ffffff, #d9c7a0', 'new' => 1, 'imgs' => array( 'safari_stand', 'safari_lean' ),
			'blurb' => 'Short-sleeve shirt and wide-leg trousers in cotton, finished with raffia-trimmed pockets.',
			'cfg' => array( 'sizes' => 'XS,S,M,L,XL,XXL', 'items' => array( array( 'n' => 'Shirt', 'p' => 180000, 'w' => .45, 'k' => 'top' ), array( 'n' => 'Wide-leg trousers', 'p' => 210000, 'w' => .7, 'k' => 'bottom' ) ), 'extras' => array( array( 'n' => 'Raffia clutch', 'p' => 45000, 'w' => .3 ) ),
				'versions' => array( array( 'n' => 'White, linen blend', 'a' => 0, 'w' => 0, 'img' => 0 ), array( 'n' => 'White, silk-touch cotton', 'a' => 25000, 'w' => .05, 'img' => 1 ), array( 'n' => 'Sand, linen blend', 'a' => 0, 'w' => 0, 'img' => 0 ) ) ) ),
		array( 'sku' => 'BA-SUNBURST', 'name' => 'Sunburst Set', 'cats' => array( 'sets' ), 'colour' => 'multi', 'sw' => '#2f5da8, #5b7a4b, #b5452f', 'new' => 1, 'imgs' => array( 'colorblock', 'bench' ),
			'blurb' => 'Colour-block shirt with raffia sun discs and cream wide-leg trousers.',
			'cfg' => array( 'sizes' => 'XS,S,M,L,XL,XXL', 'items' => array( array( 'n' => 'Shirt', 'p' => 185000, 'w' => .5, 'k' => 'top' ), array( 'n' => 'Trousers', 'p' => 180000, 'w' => .6, 'k' => 'bottom' ) ), 'extras' => array(),
				'versions' => array( array( 'n' => 'Blue, green and rust', 'a' => 0, 'w' => 0, 'img' => 0 ), array( 'n' => 'Silk-touch cotton', 'a' => 20000, 'w' => .05, 'img' => 1 ) ) ) ),
		array( 'sku' => 'BA-STRIPE', 'name' => 'Stripe Midi', 'cats' => array( 'dresses' ), 'colour' => 'multi', 'sw' => '#2f5da8, #c9822b', 'new' => 0, 'imgs' => array( 'garden', 'pool', 'blue' ),
			'blurb' => 'Printed square-neck top with a striped midi skirt and a raffia sun disc.',
			'cfg' => array( 'sizes' => 'XS,S,M,L,XL,XXL', 'items' => array( array( 'n' => 'Top', 'p' => 120000, 'w' => .3, 'k' => 'top' ), array( 'n' => 'Midi skirt', 'p' => 190000, 'w' => .6, 'k' => 'bottom' ) ), 'extras' => array( array( 'n' => 'Raffia sun disc', 'p' => 40000, 'w' => .25 ) ),
				'versions' => array( array( 'n' => 'Blue print, rainbow stripe', 'a' => 0, 'w' => 0, 'img' => 0 ), array( 'n' => 'Blue print, earth stripe', 'a' => 0, 'w' => 0, 'img' => 1 ) ) ) ),
		array( 'sku' => 'BA-TASSEL', 'name' => 'Tassel Set', 'cats' => array( 'occasion-wear' ), 'colour' => 'cream', 'sw' => '#f3ebd4, #6b3e26', 'new' => 1, 'imgs' => array( 'tassel_a', 'tassel_b', 'tassel_side' ),
			'blurb' => 'Cream tasselled dress with lace-up sides over wide-leg trousers.',
			'cfg' => array( 'sizes' => 'XS,S,M,L,XL,XXL', 'items' => array( array( 'n' => 'Tassel dress', 'p' => 260000, 'w' => .9, 'k' => 'dress' ), array( 'n' => 'Wide-leg trousers', 'p' => 190000, 'w' => .8, 'k' => 'bottom' ) ), 'extras' => array(),
				'versions' => array( array( 'n' => 'Cream with mixed tassels', 'a' => 0, 'w' => 0, 'img' => 0 ), array( 'n' => 'Cream with black tassels', 'a' => 15000, 'w' => 0, 'img' => 1 ) ) ) ),
	);
	foreach ( $products as $i => $p ) {
		if ( wc_get_product_id_by_sku( $p['sku'] ) ) {
			continue;
		}
		$prod = new WC_Product_Simple();
		$prod->set_name( $p['name'] );
		$prod->set_sku( $p['sku'] );
		$prod->set_status( 'publish' );
		$prod->set_catalog_visibility( 'visible' );
		$prod->set_short_description( $p['blurb'] . ' ' . $todo );
		$prod->set_description( $p['blurb'] . ' ' . $todo );
		$prod->set_category_ids( array_values( array_intersect_key( $ids, array_flip( $p['cats'] ) ) ) );
		$imgs = array_filter( array_map( 'boje_fit_demo_image', $p['imgs'] ) );
		if ( $imgs ) {
			$prod->set_image_id( array_shift( $imgs ) );
			$prod->set_gallery_image_ids( $imgs );
		}
		$prod->set_menu_order( $i );
		$prod->update_meta_data( '_boje_colour', $p['colour'] );
		$prod->update_meta_data( '_boje_swatches', $p['sw'] );
		$prod->update_meta_data( '_boje_new', (string) $p['new'] );
		boje_fit_apply_config( $prod, $p['cfg'] );
		$prod->save();
		$log[] = 'Sample outfit added: ' . $p['name'] . '.';
	}
	return $log;
}

function boje_fit_setup_pages() {
	$log   = array();
	$todo  = '<p>[Text to be supplied by Boje Ambrose.]</p>';
	$pages = array(
		'home'               => array( 'Home', '' ),
		'about'              => array( 'About us', '<p>Rooted in culture, designed for today. Bold silhouettes and fluid movement, made for people, place, culture and movement.</p>' . $todo ),
		'contact'            => array( 'Contact us', '<p>Studio: [Studio address]<br>Phone: [Phone number]<br>Email: [Email address]</p>' ),
		'size-guide'         => array( 'Size and fit guide', '<p>' . esc_html( boje_fit_opt( 'measure_help' ) ) . '</p><p>Every outfit can be made to your measurements. Choose "Custom" for any item on the outfit page.</p>' . $todo ),
		'faqs'               => array( 'FAQs', '<h3>How do I pay?</h3><p>By bank transfer. After you place your order you get our bank details and your order number. Use the order number as the payment reference, then upload your proof of payment on your order page.</p><h3>When will my order ship?</h3><p>Once your payment is confirmed. Custom-size items need extra working days to make.</p>' . $todo ),
		'order-policy'       => array( 'Order policy', $todo ),
		'return-policy'      => array( 'Return policy', $todo ),
		'shipping-policy'    => array( 'Shipping policy', '<p>Shipping is worked out from the parcel weight, the destination and the carrier you choose at checkout.</p>' . $todo ),
	);
	$ids = array();
	foreach ( $pages as $slug => $pg ) {
		$ex = get_page_by_path( $slug );
		if ( $ex ) {
			$ids[ $slug ] = $ex->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $pg[0], 'post_content' => $pg[1] ) );
		$log[]        = 'Page added: ' . $pg[0] . '.';
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );

	// Classic cart and checkout, so the theme styles and outfit details show the same everywhere.
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $k => $code ) {
		$pid = wc_get_page_id( $k );
		if ( $pid > 0 && false === strpos( get_post_field( 'post_content', $pid ), $code ) ) {
			wp_update_post( array( 'ID' => $pid, 'post_content' => '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->' ) );
			$log[] = ucfirst( $k ) . ' page switched to the classic layout.';
		}
	}

	$shop = wc_get_page_id( 'shop' );
	$cat  = function ( $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		return $t ? $t : null;
	};
	$menus = array(
		'primary'  => array( 'Main menu', array( array( 'FASHION', 'page', $shop ), array( 'OCCASION WEAR', 'cat', 'occasion-wear' ), array( 'ACCESSORIES', 'cat', 'accessories' ) ) ),
		'shop'     => array( 'Footer: Shop', array( array( 'Fashion', 'page', $shop ), array( 'Occasion wear', 'cat', 'occasion-wear' ), array( 'Accessories', 'cat', 'accessories' ) ) ),
		'info'     => array( 'Footer: Information', array( array( 'About us', 'page', $ids['about'] ), array( 'Contact us', 'page', $ids['contact'] ), array( 'Size and fit guide', 'page', $ids['size-guide'] ), array( 'FAQs', 'page', $ids['faqs'] ) ) ),
		'policies' => array( 'Footer: Policies', array( array( 'Order policy', 'page', $ids['order-policy'] ), array( 'Return policy', 'page', $ids['return-policy'] ), array( 'Shipping policy', 'page', $ids['shipping-policy'] ), array( 'Privacy policy', 'page', $privacy ) ) ),
	);
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $loc => $m ) {
		if ( ! empty( $locs[ $loc ] ) && wp_get_nav_menu_object( $locs[ $loc ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $m[0] );
		$mid      = $existing ? $existing->term_id : wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $mid ) ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $m[1] as $pos => $it ) {
				$args = array( 'menu-item-title' => $it[0], 'menu-item-status' => 'publish', 'menu-item-position' => $pos + 1 );
				if ( 'page' === $it[1] ) {
					if ( ! $it[2] || $it[2] < 1 ) {
						continue;
					}
					$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $it[2] );
				} else {
					$t = $cat( $it[2] );
					if ( ! $t ) {
						continue;
					}
					$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $t->term_id );
				}
				wp_update_nav_menu_item( $mid, 0, $args );
			}
		}
		$locs[ $loc ] = $mid;
		$log[]        = 'Menu set: ' . $m[0] . '.';
	}
	set_theme_mod( 'nav_menu_locations', $locs );

	// Home page photos for the theme.
	if ( ! get_theme_mod( 'boje_hero_1' ) ) {
		foreach ( array( 1 => 'green_full', 2 => 'safari_stand', 3 => 'tassel_b' ) as $n => $img ) {
			set_theme_mod( 'boje_hero_' . $n, boje_fit_demo_image( $img ) );
		}
		set_theme_mod( 'boje_edit_image', boje_fit_demo_image( 'garden' ) );
		foreach ( array( 1 => 'pool', 2 => 'blue', 3 => 'bench', 4 => 'safari_lean' ) as $n => $img ) {
			set_theme_mod( 'boje_look_' . $n, boje_fit_demo_image( $img ) );
		}
		$log[] = 'Home page photos set (change them in Appearance, Customize, Boje home page).';
	}
	return $log;
}
