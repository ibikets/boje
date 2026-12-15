<?php
/**
 * Product card inside WooCommerce loops (related products, shortcodes).
 *
 * @package Boje
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'boje-li', $product ); ?>><?php boje_card( $product ); ?></li>
