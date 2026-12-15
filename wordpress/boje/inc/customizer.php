<?php
/**
 * Editable home page text and photos, and footer contact details (Appearance, Customize).
 */

defined( 'ABSPATH' ) || exit;

function boje_defaults() {
	return array(
		'boje_announce'      => 'Every woman is more than one woman · Made for every version of you',
		'boje_hero_eyebrow'  => 'Boje Ambrose',
		'boje_hero_title'    => 'Every woman is more than one woman.',
		'boje_hero_sub'      => 'Rooted in heritage, made with love for every version of you.',
		'boje_hero_button'   => 'Meet her',
		'boje_edit_eyebrow'  => 'Rooted in culture, designed for today',
		'boje_edit_title'    => "Bold silhouettes,\nfluid movement.",
		'boje_edit_text'     => '',
		'boje_edit_button'   => 'Shop dresses',
		'boje_edit_link'     => '',
		'boje_look_title'    => 'Own your elegance. Enjoy your story.',
		'boje_news_eyebrow'  => 'Join her story',
		'boje_address'       => '',
		'boje_phone'         => '',
		'boje_email'         => '',
		'boje_instagram'     => '',
	);
}

function boje_mod( $key ) {
	$d = boje_defaults();
	return get_theme_mod( $key, $d[ $key ] ?? '' );
}

/** Image URL for an image theme mod, or empty. */
function boje_img( $key, $size = 'large' ) {
	$id = (int) get_theme_mod( $key );
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'boje_home', array( 'title' => 'Boje home page', 'priority' => 30 ) );
	$wp->add_section( 'boje_footer', array( 'title' => 'Boje contact details', 'priority' => 31 ) );
	$d = boje_defaults();

	$text = array(
		'boje_announce'     => array( 'Announcement bar', 'boje_home', 'text' ),
		'boje_hero_eyebrow' => array( 'Hero: small line above the title', 'boje_home', 'text' ),
		'boje_hero_title'   => array( 'Hero: title', 'boje_home', 'text' ),
		'boje_hero_sub'     => array( 'Hero: subtitle', 'boje_home', 'text' ),
		'boje_hero_button'  => array( 'Hero: button text', 'boje_home', 'text' ),
		'boje_edit_eyebrow' => array( 'Story block: small line', 'boje_home', 'text' ),
		'boje_edit_title'   => array( 'Story block: title', 'boje_home', 'textarea' ),
		'boje_edit_text'    => array( 'Story block: text', 'boje_home', 'textarea' ),
		'boje_edit_button'  => array( 'Story block: button text', 'boje_home', 'text' ),
		'boje_edit_link'    => array( 'Story block: button link (leave empty for Dresses)', 'boje_home', 'url' ),
		'boje_look_title'   => array( 'Lookbook strip: line', 'boje_home', 'text' ),
		'boje_news_eyebrow' => array( 'Newsletter: line above the form', 'boje_home', 'text' ),
		'boje_address'      => array( 'Studio address', 'boje_footer', 'text' ),
		'boje_phone'        => array( 'Phone number', 'boje_footer', 'text' ),
		'boje_email'        => array( 'Email address', 'boje_footer', 'text' ),
		'boje_instagram'    => array( 'Instagram link', 'boje_footer', 'url' ),
	);
	foreach ( $text as $k => $t ) {
		$wp->add_setting( $k, array( 'default' => $d[ $k ], 'sanitize_callback' => 'url' === $t[2] ? 'esc_url_raw' : ( 'textarea' === $t[2] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
		$wp->add_control( $k, array( 'label' => $t[0], 'section' => $t[1], 'type' => $t[2] ) );
	}
	$imgs = array(
		'boje_hero_1'    => 'Hero photo 1',
		'boje_hero_2'    => 'Hero photo 2',
		'boje_hero_3'    => 'Hero photo 3 (hidden on phones)',
		'boje_edit_image' => 'Story block photo',
		'boje_look_1'    => 'Lookbook photo 1',
		'boje_look_2'    => 'Lookbook photo 2',
		'boje_look_3'    => 'Lookbook photo 3',
		'boje_look_4'    => 'Lookbook photo 4',
	);
	foreach ( $imgs as $k => $label ) {
		$wp->add_setting( $k, array( 'sanitize_callback' => 'absint' ) );
		$wp->add_control( new WP_Customize_Media_Control( $wp, $k, array( 'label' => $label, 'section' => 'boje_home', 'mime_type' => 'image' ) ) );
	}
} );
