<?php
/**
 * Boje Ambrose theme set-up.
 */

defined( 'ABSPATH' ) || exit;

define( 'BOJE_THEME_VERSION', '1.5.0' );

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/shop.php';
require_once get_template_directory() . '/inc/story.php';
require_once get_template_directory() . '/inc/coming-soon.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 88, 'width' => 144, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 900, 'product_grid' => array( 'default_columns' => 3 ) ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus(
		array(
			'primary'  => 'Top menu (under the announcement bar)',
			'drawer'   => 'Side menu (opens from the menu button)',
			'shop'     => 'Footer: Shop',
			'info'     => 'Footer: Information',
			'policies' => 'Footer: Policies',
		)
	);
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'boje-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Jost:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'boje', get_template_directory_uri() . '/assets/boje.css', array( 'boje-fonts' ), BOJE_THEME_VERSION );
	wp_enqueue_script( 'boje', get_template_directory_uri() . '/assets/boje.js', array(), BOJE_THEME_VERSION, true );
}, 20 );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Logo: the uploaded custom logo, or the bundled one. */
function boje_logo() {
	if ( has_custom_logo() ) {
		$id  = get_theme_mod( 'custom_logo' );
		$src = wp_get_attachment_image_url( $id, 'full' );
	} else {
		$src = get_template_directory_uri() . '/assets/logo.png';
	}
	printf( '<a class="logo" href="%s" aria-label="%s home"><img src="%s" alt="%s" width="72" height="44"></a>', esc_url( home_url( '/' ) ), esc_attr( get_bloginfo( 'name' ) ), esc_url( $src ), esc_attr( get_bloginfo( 'name' ) ) );
}

function boje_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/** Keep the bag count in the header up to date after AJAX cart changes. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['span.cnt'] = '<span class="cnt">' . boje_cart_count() . '</span>';
	return $f;
} );

/** Menu fallback before menus are set up. */
function boje_menu( $loc, $class = '' ) {
	if ( has_nav_menu( $loc ) ) {
		wp_nav_menu( array( 'theme_location' => $loc, 'container' => false, 'menu_class' => $class, 'depth' => 1, 'fallback_cb' => false ) );
		return;
	}
	if ( function_exists( 'wc_get_page_permalink' ) && in_array( $loc, array( 'primary', 'shop', 'drawer' ), true ) ) {
		echo '<ul class="' . esc_attr( $class ) . '"><li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . ( 'primary' === $loc ? 'SHOP ALL' : 'Shop all' ) . '</a></li></ul>';
	}
}

add_filter( 'body_class', function ( $c ) {
	$c[] = 'boje';
	return $c;
} );

/** Excerpt and page helpers. */
add_filter( 'excerpt_length', function () {
	return 24;
} );

/** Basic SEO: a meta description on every page, unless an SEO plugin already adds one. */
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'AIOSEO\\Plugin\\AIOSEO' ) ) {
		return;
	}
	$desc = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '' );
	} elseif ( is_tax() || is_category() ) {
		$desc = term_description();
	}
	if ( is_front_page() || '' === trim( wp_strip_all_tags( (string) $desc ) ) ) {
		$desc = get_bloginfo( 'name' ) . ': ' . get_bloginfo( 'description' ) . '. Made-to-measure and ready-to-wear outfits, delivered in Nigeria and abroad.';
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	echo '<meta name="description" content="' . esc_attr( mb_substr( $desc, 0, 160 ) ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . "\">\n";
	echo '<meta property="og:description" content="' . esc_attr( mb_substr( $desc, 0, 160 ) ) . "\">\n";
	if ( is_singular() && has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . "\">\n";
	}
}, 2 );

/** Mark that scripts run, so story sections can fade in without hiding them when scripts are off. */
add_action( 'wp_head', function () {
	echo "<script>if('IntersectionObserver' in window){document.documentElement.classList.add('js')}</script>\n";
}, 1 );

/** Favicon and home-screen icons from the Boje Ambrose logo, unless a Site Icon is set in Customize. */
add_action( 'wp_head', 'boje_icons', 3 );
add_action( 'admin_head', 'boje_icons' );
add_action( 'login_head', 'boje_icons' );
function boje_icons() {
	if ( has_site_icon() ) {
		return;
	}
	$u = get_template_directory_uri() . '/assets/icons/';
	$v = '?v=' . BOJE_THEME_VERSION;
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon.ico' . $v ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $u . 'favicon-32.png' . $v ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $u . 'favicon-16.png' . $v ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $u . 'icon-192.png' . $v ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png' . $v ) . '">' . "\n";
	echo '<meta name="theme-color" content="#FFFDE4">' . "\n";
}
