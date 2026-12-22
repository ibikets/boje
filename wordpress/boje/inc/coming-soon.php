<?php
/**
 * Coming soon mode (Appearance, Customize, Coming soon page).
 * When it is on, visitors see a single coming soon page. Signed-in staff still see the full store,
 * and nothing in the store (products, orders, settings, payments) is changed.
 */

defined( 'ABSPATH' ) || exit;

function boje_coming_soon_on() {
	return (bool) get_theme_mod( 'boje_coming_soon', false );
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'boje_cs', array( 'title' => 'Coming soon page', 'priority' => 29, 'description' => 'When this is on, visitors only see the coming soon page. You still see the full store while you are signed in.' ) );
	$wp->add_setting( 'boje_coming_soon', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp->add_control( 'boje_coming_soon', array( 'label' => 'Show the coming soon page to visitors', 'section' => 'boje_cs', 'type' => 'checkbox' ) );
	$wp->add_setting( 'boje_cs_title', array( 'default' => 'Styles for all shades of you.', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp->add_control( 'boje_cs_title', array( 'label' => 'Headline', 'section' => 'boje_cs', 'type' => 'text' ) );
	$wp->add_setting( 'boje_cs_text', array( 'default' => 'We are putting the finishing touches to something beautiful. Leave your email and you will be the first to know when our doors open.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp->add_control( 'boje_cs_text', array( 'label' => 'Message', 'section' => 'boje_cs', 'type' => 'textarea' ) );
	$wp->add_setting( 'boje_cs_image', array( 'sanitize_callback' => 'absint' ) );
	$wp->add_control( new WP_Customize_Media_Control( $wp, 'boje_cs_image', array( 'label' => 'Photo (leave empty to use hero photo 1)', 'section' => 'boje_cs', 'mime_type' => 'image' ) ) );
} );

/** Who still sees the full store: anyone signed in who can edit the site. */
function boje_coming_soon_bypass() {
	return current_user_can( 'edit_posts' );
}

add_action( 'template_redirect', function () {
	if ( ! boje_coming_soon_on() || boje_coming_soon_bypass() || is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	// Tell search engines the shop is closed for a while, not gone.
	status_header( 503 );
	header( 'Retry-After: 86400' );
	nocache_headers();
	include get_template_directory() . '/coming-soon.php';
	exit;
}, 0 );

add_action( 'admin_bar_menu', function ( $bar ) {
	if ( boje_coming_soon_on() && current_user_can( 'edit_posts' ) ) {
		$bar->add_node( array(
			'id'    => 'boje-cs',
			'title' => 'Coming soon page is ON',
			'href'  => admin_url( 'themes.php?page=boje-cs' ),
			'meta'  => array( 'title' => 'Visitors see the coming soon page. Click to change.' ),
		) );
	}
}, 100 );

add_action( 'wp_head', function () {
	if ( boje_coming_soon_on() && is_admin_bar_showing() ) {
		echo '<style>#wpadminbar #wp-admin-bar-boje-cs>.ab-item{background:#6B1D2A;color:#FFFDE4}</style>';
	}
} );

/** Switch coming soon mode on or off from a link (WP Admin, Appearance, Coming soon page). */
add_action( 'admin_post_boje_cs_toggle', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'boje_cs_toggle' );
	set_theme_mod( 'boje_coming_soon', ! empty( $_GET['on'] ) );
	wp_safe_redirect( admin_url( 'themes.php?page=boje-cs' ) );
	exit;
} );

add_action( 'admin_menu', function () {
	add_theme_page( 'Coming soon page', 'Coming soon page', 'edit_theme_options', 'boje-cs', function () {
		$on  = boje_coming_soon_on();
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=boje_cs_toggle&on=' . ( $on ? 0 : 1 ) ), 'boje_cs_toggle' );
		echo '<div class="wrap"><h1>Coming soon page</h1>';
		echo '<p style="font-size:15px">' . ( $on ? '<strong style="color:#6B1D2A">On.</strong> Visitors see the coming soon page. You still see the full store while you are signed in. Products, orders and settings are untouched.' : '<strong>Off.</strong> The store is open to everyone.' ) . '</p>';
		echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">' . ( $on ? 'Open the store to everyone' : 'Show the coming soon page' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( admin_url( 'customize.php?autofocus[section]=boje_cs' ) ) . '">Edit the text and photo</a></p></div>';
	} );
} );

/** While coming soon is on, the store's public REST routes (cart, checkout, products) are closed to visitors too. */
add_filter( 'rest_pre_dispatch', function ( $result, $server, $request ) {
	if ( null !== $result || ! boje_coming_soon_on() || boje_coming_soon_bypass() ) {
		return $result;
	}
	$route = $request->get_route();
	if ( 0 === strpos( $route, '/wc/store' ) || 0 === strpos( $route, '/wc/v' ) || 0 === strpos( $route, '/wp/v2/product' ) ) {
		return new WP_Error( 'boje_coming_soon', 'The store is opening soon.', array( 'status' => 503 ) );
	}
	return $result;
}, 10, 3 );
