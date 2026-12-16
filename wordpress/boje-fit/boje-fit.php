<?php
/**
 * Plugin Name: Boje Fit
 * Description: Outfit items with standard or custom sizes, versions and extras, shipping rate tables (Nigeria by state, abroad by country and weight), and the pay-by-transfer flow for the Boje Ambrose store.
 * Version: 1.6.1
 * Author: Boje Ambrose
 * Requires Plugins: woocommerce
 * Requires PHP: 7.4
 * Text Domain: boje-fit
 */

defined( 'ABSPATH' ) || exit;

define( 'BOJE_FIT_VERSION', '1.6.1' );
define( 'BOJE_FIT_FILE', __FILE__ );
define( 'BOJE_FIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'BOJE_FIT_URL', plugin_dir_url( __FILE__ ) );

require_once BOJE_FIT_DIR . 'includes/settings.php';
require_once BOJE_FIT_DIR . 'includes/fit.php';
require_once BOJE_FIT_DIR . 'includes/product-meta.php';
require_once BOJE_FIT_DIR . 'includes/cart.php';
require_once BOJE_FIT_DIR . 'includes/bank-transfer.php';
require_once BOJE_FIT_DIR . 'includes/newsletter.php';
require_once BOJE_FIT_DIR . 'includes/rates.php';
require_once BOJE_FIT_DIR . 'includes/content.php';
require_once BOJE_FIT_DIR . 'includes/setup.php';

add_action( 'woocommerce_shipping_init', function () {
	require_once BOJE_FIT_DIR . 'includes/shipping.php';
} );
add_filter( 'woocommerce_shipping_methods', function ( $methods ) {
	$methods['boje_carriers'] = 'Boje_Carrier_Shipping';
	$methods['boje_rates']    = 'Boje_Rate_Table_Shipping';
	return $methods;
} );

add_action( 'init', function () {
	if ( function_exists( 'WC' ) && false === get_option( 'boje_rates_ng', false ) ) {
		boje_rates_seed();
	}
	// Swap the first sample international table for the Redwood rate card (once).
	$intl = get_option( 'boje_rates_intl' );
	if ( is_array( $intl ) && empty( $intl['source'] ) && empty( $intl['edited'] ) && isset( $intl['rows'][0] ) && ! isset( $intl['rows'][0]['carrier'] ) ) {
		update_option( 'boje_rates_intl', boje_rates_intl_sample(), false );
	}
}, 20 );

register_activation_hook( __FILE__, function () {
	if ( ! wp_next_scheduled( 'boje_fit_hourly' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'boje_fit_hourly' );
	}
} );
register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'boje_fit_hourly' );
} );

/** Declare compatibility with WooCommerce order storage and the cart and checkout blocks. */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', BOJE_FIT_FILE, true );
	}
} );
