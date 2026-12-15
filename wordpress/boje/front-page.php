<?php
/**
 * Home page.
 */

get_header();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$wc       = function_exists( 'wc_get_products' );
?>
<div class="hero">
	<?php for ( $i = 1; $i <= 3; $i++ ) : $src = boje_img( 'boje_hero_' . $i ); ?>
		<?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="" <?php echo 1 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>><?php else : ?><span class="ph-img"></span><?php endif; ?>
	<?php endfor; ?>
	<div class="t">
		<div class="eyebrow"><?php echo esc_html( boje_mod( 'boje_hero_eyebrow' ) ); ?></div>
		<h1><?php echo esc_html( boje_mod( 'boje_hero_title' ) ); ?></h1>
		<p><?php echo esc_html( boje_mod( 'boje_hero_sub' ) ); ?></p>
		<a class="btn" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( boje_mod( 'boje_hero_button' ) ); ?></a>
	</div>
</div>

<div class="wrap">
	<?php
	$cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ), 'number' => 4, 'orderby' => 'term_order' ) );
	if ( $cats && ! is_wp_error( $cats ) ) :
		?>
		<section class="s"><div class="sh"><h2>Shop by category</h2></div><div class="tiles">
			<?php foreach ( $cats as $c ) : $tid = (int) get_term_meta( $c->term_id, 'thumbnail_id', true ); ?>
				<a class="tile" href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo $tid ? wp_get_attachment_image( $tid, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore ?><span><?php echo esc_html( strtoupper( $c->name ) ); ?></span></a>
			<?php endforeach; ?>
		</div></section>
	<?php endif; ?>

	<?php if ( $wc ) : $new = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ) ); ?>
		<?php if ( $new ) : ?>
			<section class="s"><div class="sh"><h2>Just in</h2><a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop_url ) ); ?>">VIEW ALL</a></div><?php boje_grid( $new, 4 ); ?></section>
		<?php endif; ?>
	<?php endif; ?>
</div>

<?php
$dresses   = get_term_by( 'slug', 'dresses', 'product_cat' );
$edit_link = boje_mod( 'boje_edit_link' ) ? boje_mod( 'boje_edit_link' ) : ( $dresses ? get_term_link( $dresses ) : $shop_url );
?>
<div class="edit">
	<?php if ( boje_img( 'boje_edit_image' ) ) : ?><img src="<?php echo esc_url( boje_img( 'boje_edit_image' ) ); ?>" alt="" loading="lazy"><?php else : ?><span class="ph-img"></span><?php endif; ?>
	<div>
		<span class="eyebrow"><?php echo esc_html( boje_mod( 'boje_edit_eyebrow' ) ); ?></span>
		<h2><?php echo nl2br( esc_html( boje_mod( 'boje_edit_title' ) ) ); ?></h2>
		<?php if ( boje_mod( 'boje_edit_text' ) ) : ?><p><?php echo nl2br( esc_html( boje_mod( 'boje_edit_text' ) ) ); ?></p><?php endif; ?>
		<p><a class="btn ghost" href="<?php echo esc_url( is_wp_error( $edit_link ) ? $shop_url : $edit_link ); ?>"><?php echo esc_html( boje_mod( 'boje_edit_button' ) ); ?></a></p>
	</div>
</div>

<div class="wrap">
	<?php
	if ( $wc ) {
		foreach ( array( 'dresses', 'sets' ) as $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $t ) {
				continue;
			}
			$ps = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'category' => array( $slug ), 'visibility' => 'catalog' ) );
			if ( $ps ) {
				echo '<section class="s"><div class="sh"><h2>' . esc_html( $t->name ) . '</h2><a href="' . esc_url( get_term_link( $t ) ) . '">VIEW ALL</a></div>';
				boje_grid( $ps, 4 );
				echo '</section>';
			}
		}
	}
	?>
</div>

<?php $looks = array_filter( array( boje_img( 'boje_look_1', 'medium_large' ), boje_img( 'boje_look_2', 'medium_large' ), boje_img( 'boje_look_3', 'medium_large' ), boje_img( 'boje_look_4', 'medium_large' ) ) ); ?>
<div class="look"><div class="wrap">
	<?php if ( $looks ) : ?><div class="row"><?php foreach ( $looks as $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy"><?php endforeach; ?></div><?php endif; ?>
	<h2><?php echo esc_html( boje_mod( 'boje_look_title' ) ); ?></h2>
	<a class="btn" href="<?php echo esc_url( $shop_url ); ?>">Shop all</a>
</div></div>

<div class="news wrap" id="newsletter">
	<div class="eyebrow"><?php echo esc_html( boje_mod( 'boje_news_eyebrow' ) ); ?></div>
	<?php if ( function_exists( 'boje_fit_newsletter_form' ) ) { boje_fit_newsletter_form(); } ?>
</div>
<?php
get_footer();
