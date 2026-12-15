<?php
/**
 * Outfit page: gallery with zoom, live price, per-item sizes, versions, extras.
 *
 * @package Boje
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

while ( have_posts() ) :
	the_post();
	global $product;
	$product = wc_get_product( get_the_ID() );
	$imgs    = array_values( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$cfg     = function_exists( 'boje_fit_get' ) ? boje_fit_get( $product->get_id() ) : null;
	?>
	<div class="wrap">
		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_output_all_notices(); ?>
		<div class="of" id="product-<?php the_ID(); ?>">
			<div class="gal">
				<button type="button" class="main" id="gm" aria-label="Zoom photo">
					<?php if ( $imgs ) : ?>
						<img id="gi" src="<?php echo esc_url( wp_get_attachment_image_url( $imgs[0], 'woocommerce_single' ) ); ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $imgs[0], 'full' ) ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
						<span class="zh">CLICK TO ZOOM</span>
					<?php else : ?>
						<?php echo wc_placeholder_img( 'woocommerce_single' ); // phpcs:ignore ?>
					<?php endif; ?>
				</button>
				<?php if ( count( $imgs ) > 1 ) : ?>
					<div class="thumbs" id="gt">
						<?php foreach ( $imgs as $i => $id ) : ?>
							<button type="button" data-th="<?php echo esc_attr( $i ); ?>" data-src="<?php echo esc_url( wp_get_attachment_image_url( $id, 'woocommerce_single' ) ); ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $id, 'full' ) ); ?>" class="<?php echo 0 === $i ? 'on' : ''; ?>" aria-label="Photo <?php echo esc_attr( $i + 1 ); ?>"><?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="pn">
				<h1><?php the_title(); ?></h1>
				<div class="price">
					<?php if ( $cfg ) : ?>
						<span class="boje-live-price"><?php echo wp_kses_post( wc_price( boje_fit_base_price( $cfg ) ) ); ?></span><small>updates as you choose</small>
					<?php else : ?>
						<?php echo wp_kses_post( $product->get_price_html() ); ?>
					<?php endif; ?>
				</div>
				<?php if ( $product->get_short_description() ) : ?>
					<div class="note desc"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
				<?php endif; ?>
				<?php
				if ( function_exists( 'boje_fit_render_form' ) ) {
					boje_fit_render_form( $product );
				} else {
					woocommerce_template_single_add_to_cart();
				}
				?>
				<?php if ( $product->get_description() && $product->get_description() !== $product->get_short_description() ) : ?>
					<details class="more"><summary>Details</summary><?php echo wp_kses_post( wpautop( $product->get_description() ) ); ?></details>
				<?php endif; ?>
			</div>
		</div>
		<?php
		$related = wc_get_related_products( $product->get_id(), 4 );
		if ( $related ) {
			echo '<section class="s related"><div class="sh"><h2>You may also like</h2></div>';
			boje_grid( array_filter( array_map( 'wc_get_product', $related ) ), 4 );
			echo '</section>';
		}
		?>
	</div>
	<?php
	do_action( 'woocommerce_after_single_product' );
endwhile;

get_footer( 'shop' );
