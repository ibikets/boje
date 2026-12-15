<?php
/**
 * Shop and category pages, with the prototype's filter bar.
 *
 * @package Boje
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
$title = woocommerce_page_title( false );
$base  = is_product_category() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
$get   = function ( $k ) {
	return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
};
$money = function ( $n ) {
	return wp_strip_all_tags( wc_price( $n ) );
};
?>
<div class="wrap">
	<div class="ph">
		<?php woocommerce_breadcrumb(); ?>
		<h1><?php echo esc_html( strtoupper( $title ) ); ?></h1>
		<?php if ( is_product_category() && term_description() ) : ?><div class="note"><?php echo wp_kses_post( term_description() ); ?></div><?php endif; ?>
		<p class="note"><?php global $wp_query; echo esc_html( $wp_query->found_posts . ( 1 === (int) $wp_query->found_posts ? ' outfit' : ' outfits' ) ); ?></p>
	</div>
	<form class="filters" method="get" action="<?php echo esc_url( $base ); ?>">
		<?php if ( is_search() ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product"><?php endif; ?>
		<label>SIZE <select name="size" onchange="this.form.submit()"><option value="">All</option>
			<?php foreach ( boje_size_options() as $s ) : ?><option <?php selected( $get( 'size' ), $s ); ?>><?php echo esc_html( $s ); ?></option><?php endforeach; ?>
		</select></label>
		<label>PRICE <select name="price" onchange="this.form.submit()"><option value="">Any</option>
			<option value="350000" <?php selected( $get( 'price' ), '350000' ); ?>>Up to <?php echo esc_html( $money( 350000 ) ); ?></option>
			<option value="450000" <?php selected( $get( 'price' ), '450000' ); ?>>Up to <?php echo esc_html( $money( 450000 ) ); ?></option>
			<option value="over" <?php selected( $get( 'price' ), 'over' ); ?>>Over <?php echo esc_html( $money( 450000 ) ); ?></option>
		</select></label>
		<label>COLOUR <select name="colour" onchange="this.form.submit()"><option value="">All</option>
			<?php foreach ( boje_colour_options() as $c ) : ?><option value="<?php echo esc_attr( $c ); ?>" <?php selected( $get( 'colour' ), $c ); ?>><?php echo esc_html( $c ); ?></option><?php endforeach; ?>
		</select></label>
		<span class="sp"></span>
		<label>SORT BY <select name="orderby" onchange="this.form.submit()">
			<?php foreach ( apply_filters( 'woocommerce_catalog_orderby', array() ) as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $get( 'orderby' ) ? $get( 'orderby' ) : 'menu_order', $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?>
		</select></label>
		<noscript><button class="btn" type="submit">Apply</button></noscript>
	</form>
	<?php
	woocommerce_output_all_notices();
	if ( woocommerce_product_loop() ) {
		echo '<div class="grid c3">';
		while ( have_posts() ) {
			the_post();
			boje_card( wc_get_product( get_the_ID() ) );
		}
		echo '</div>';
		woocommerce_pagination();
	} else {
		echo '<div class="empty">' . ( is_product_category( 'accessories' ) ? 'Accessories are coming soon. Raffia pieces can be added as extras on outfit pages.' : 'No outfits match these filters.' ) . '</div>';
	}
	?>
</div>
<?php
get_footer( 'shop' );
