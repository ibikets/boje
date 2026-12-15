<?php
/**
 * "Outfit set-up" box on the product edit screen.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'boje_fit_box', 'Outfit set-up (items, sizes, versions, extras)', 'boje_fit_metabox', 'product', 'normal', 'high' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	global $post_type;
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'product' === $post_type ) {
		wp_enqueue_script( 'boje-fit-admin', BOJE_FIT_URL . 'assets/admin.js', array(), BOJE_FIT_VERSION, true );
		wp_add_inline_style( 'wp-admin', '.boje-t{width:100%;border-collapse:collapse;margin:4px 0 6px}.boje-t th{text-align:left;font-weight:600;padding:4px}.boje-t td{padding:3px 4px}.boje-t input,.boje-t select{width:100%}.boje-t .n{width:34%}.boje-t .x{width:36px}.boje-h{margin:16px 0 2px;font-size:13px}.boje-box p.description{margin:2px 0 8px}' );
	}
} );

function boje_fit_rows_table( $key, $cols, $rows ) {
	$kinds = boje_fit_kinds();
	echo '<table class="boje-t" data-key="' . esc_attr( $key ) . '"><thead><tr>';
	foreach ( $cols as $c ) {
		echo '<th>' . esc_html( $c[1] ) . '</th>';
	}
	echo '<th class="x"></th></tr></thead><tbody>';
	$render = function ( $row ) use ( $key, $cols, $kinds ) {
		echo '<tr>';
		foreach ( $cols as $c ) {
			list( $f, , $type ) = $c;
			$val  = $row[ $f ] ?? '';
			$name = 'boje_' . $key . '[' . $f . '][]';
			echo '<td' . ( 'n' === $f ? ' class="n"' : '' ) . '>';
			if ( 'kind' === $type ) {
				echo '<select name="' . esc_attr( $name ) . '">';
				foreach ( $kinds as $kk => $kd ) {
					echo '<option value="' . esc_attr( $kk ) . '"' . selected( $val, $kk, false ) . '>' . esc_html( $kd['label'] ) . '</option>';
				}
				echo '</select>';
			} else {
				$step = 'number' === $type ? ' step="any"' : '';
				echo '<input type="' . esc_attr( $type ) . '"' . $step . ' name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">'; // phpcs:ignore
			}
			echo '</td>';
		}
		echo '<td class="x"><button type="button" class="button-link boje-del" aria-label="Remove row">✕</button></td></tr>';
	};
	foreach ( $rows as $row ) {
		$render( $row );
	}
	echo '</tbody></table><template class="boje-tpl">';
	$render( array() );
	echo '</template><button type="button" class="button boje-add">Add row</button>';
}

function boje_fit_metabox( $post ) {
	wp_nonce_field( 'boje_fit_meta', 'boje_fit_nonce' );
	$cfg = boje_fit_get( $post->ID );
	$raw = $cfg ? $cfg : array( 'items' => array( array( 'n' => '', 'p' => '', 'w' => '', 'k' => 'dress' ) ), 'versions' => array(), 'extras' => array(), 'sizes' => array( 'XS', 'S', 'M', 'L', 'XL', 'XXL' ) );
	$fee = boje_fit_opt( 'custom_fee' );
	?>
	<div class="boje-box">
		<p class="description">When this box has at least one item, the product price and weight are worked out from it. The price you see in the shop is the total of the items. Customers choose a standard size or enter custom measurements for each item. Custom sizes add ₦<?php echo esc_html( number_format( (float) $fee ) ); ?> per item (change this in WooCommerce, Boje Fit).</p>

		<h4 class="boje-h">Items in this outfit</h4>
		<?php boje_fit_rows_table( 'items', array( array( 'n', 'Item name', 'text' ), array( 'p', 'Price (₦)', 'number' ), array( 'w', 'Weight (kg)', 'number' ), array( 'k', 'Measurements needed', 'kind' ) ), $raw['items'] ); ?>

		<h4 class="boje-h">Standard sizes offered</h4>
		<input type="text" class="regular-text" name="boje_sizes" value="<?php echo esc_attr( implode( ', ', $raw['sizes'] ) ); ?>">
		<p class="description">Separate with commas, for example XS, S, M, L, XL, XXL.</p>

		<h4 class="boje-h">Versions (fabric or colour options)</h4>
		<p class="description">Leave empty if there is only one version. Photo number: 1 is the main product image, 2 is the first gallery image, and so on.</p>
		<?php
		$vers = array_map(
			function ( $v ) {
				$v['img'] = (int) $v['img'] + 1;
				return $v;
			},
			( $cfg && ! ( 1 === count( $cfg['versions'] ) && 'Standard' === $cfg['versions'][0]['n'] && ! $cfg['versions'][0]['a'] ) ) ? $raw['versions'] : array()
		);
		boje_fit_rows_table( 'versions', array( array( 'n', 'Version name', 'text' ), array( 'a', 'Price change (₦)', 'number' ), array( 'w', 'Weight change (kg)', 'number' ), array( 'img', 'Photo number', 'number' ) ), $vers );
		?>

		<h4 class="boje-h">Optional extras</h4>
		<?php boje_fit_rows_table( 'extras', array( array( 'n', 'Extra name', 'text' ), array( 'p', 'Price (₦)', 'number' ), array( 'w', 'Weight (kg)', 'number' ) ), $raw['extras'] ); ?>

		<h4 class="boje-h">Shop filters and display</h4>
		<p>
			<label>Colour group <input type="text" name="boje_colour" value="<?php echo esc_attr( get_post_meta( $post->ID, '_boje_colour', true ) ); ?>" placeholder="green, white, cream or multi"></label>
			&nbsp; <label>Swatch colours <input type="text" name="boje_swatches" value="<?php echo esc_attr( get_post_meta( $post->ID, '_boje_swatches', true ) ); ?>" placeholder="#8fb339, #1c1c1a"></label>
			&nbsp; <label><input type="checkbox" name="boje_new" value="1" <?php checked( get_post_meta( $post->ID, '_boje_new', true ), '1' ); ?>> Show "NEW" badge</label>
		</p>
	</div>
	<?php
}

/** Turns parallel arrays from the form into a list of rows. */
function boje_fit_collect( $src, $fields ) {
	$rows = array();
	if ( ! is_array( $src ) || empty( $src[ $fields[0] ] ) ) {
		return $rows;
	}
	foreach ( array_keys( (array) $src[ $fields[0] ] ) as $i ) {
		$row = array();
		foreach ( $fields as $f ) {
			$row[ $f ] = isset( $src[ $f ][ $i ] ) ? $src[ $f ][ $i ] : '';
		}
		$rows[] = $row;
	}
	return $rows;
}

add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
	if ( ! isset( $_POST['boje_fit_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['boje_fit_nonce'] ), 'boje_fit_meta' ) ) {
		return;
	}
	$in       = wp_unslash( $_POST );
	$versions = boje_fit_collect( $in['boje_versions'] ?? array(), array( 'n', 'a', 'w', 'img' ) );
	foreach ( $versions as &$v ) {
		$v['img'] = max( 0, (int) $v['img'] - 1 );
	}
	unset( $v );
	$cfg = array(
		'items'    => boje_fit_collect( $in['boje_items'] ?? array(), array( 'n', 'p', 'w', 'k' ) ),
		'versions' => $versions,
		'extras'   => boje_fit_collect( $in['boje_extras'] ?? array(), array( 'n', 'p', 'w' ) ),
		'sizes'    => (string) ( $in['boje_sizes'] ?? '' ),
	);
	$product->update_meta_data( '_boje_colour', sanitize_text_field( strtolower( $in['boje_colour'] ?? '' ) ) );
	$product->update_meta_data( '_boje_swatches', sanitize_text_field( $in['boje_swatches'] ?? '' ) );
	$product->update_meta_data( '_boje_new', empty( $in['boje_new'] ) ? '0' : '1' );
	boje_fit_apply_config( $product, $cfg );
} );

/** Saves an outfit set-up on a product and syncs its price, weight and size filter. */
function boje_fit_apply_config( $product, $cfg ) {
	$norm = boje_fit_normalise( $cfg );
	if ( ! $norm['items'] ) {
		$product->delete_meta_data( '_boje_fit' );
		$product->delete_meta_data( '_boje_sizes' );
		return;
	}
	$product->update_meta_data( '_boje_fit', wp_json_encode( $norm ) );
	$product->update_meta_data( '_boje_sizes', ',' . implode( ',', $norm['sizes'] ) . ',' );
	// Outfit prices come from the items, so a separate sale price would not apply.
	$product->set_regular_price( (string) boje_fit_base_price( $norm ) );
	$product->set_sale_price( '' );
	$product->set_weight( (string) round( boje_fit_base_weight( $norm ), 3 ) );
}
