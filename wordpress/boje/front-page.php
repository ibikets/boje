<?php
/**
 * Home page: the Boje story, told as a journey through the versions of her.
 */

get_header();
$shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$about     = get_page_by_path( 'about' );
$about_url = $about ? get_permalink( $about ) : $shop_url;
$wc        = function_exists( 'wc_get_products' );
?>
<div class="hero">
	<?php for ( $i = 1; $i <= 3; $i++ ) : $src = boje_img( 'boje_hero_' . $i ); ?>
		<?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="" <?php echo 1 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>><?php else : ?><span class="ph-img"></span><?php endif; ?>
	<?php endfor; ?>
	<div class="t">
		<div class="eyebrow"><?php echo esc_html( boje_mod( 'boje_hero_eyebrow' ) ); ?></div>
		<h1><?php echo esc_html( boje_mod( 'boje_hero_title' ) ); ?></h1>
		<p><?php echo esc_html( boje_mod( 'boje_hero_sub' ) ); ?></p>
		<div class="btns">
			<a class="btn" href="#her"><?php echo esc_html( boje_mod( 'boje_hero_button' ) ); ?></a>
			<a class="btn outline" href="<?php echo esc_url( $shop_url ); ?>">Shop the collection</a>
		</div>
	</div>
</div>

<section class="manifesto reveal" id="her">
	<div class="wrap">
		<span class="eyebrow">Welcome, we are so glad you are here</span>
		<p class="big">She is bold on Friday, calm on Sunday, vivacious at the wedding and poised in the boardroom.</p>
		<p class="small">None of these is a costume. Each is a real version of her, and every one of them is welcome here.</p>
	</div>
</section>

<section class="s-story">
	<div class="wrap">
		<div class="sh center reveal"><span class="eyebrow">The many versions of her</span><h2>A week in her life</h2></div>
		<?php boje_render_chapters(); ?>
	</div>
</section>

<?php
// The craft section shows the hand-finished tassel detail, falling back to the editable home photo.
$craft_img = '';
if ( function_exists( 'wc_get_product_id_by_sku' ) && ( $tid = wc_get_product_id_by_sku( 'BA-TASSEL' ) ) ) {
	$gal = wc_get_product( $tid )->get_gallery_image_ids();
	if ( $gal ) {
		$craft_img = wp_get_attachment_image_url( end( $gal ), 'large' );
	}
}
if ( boje_img( 'boje_edit_image' ) && get_theme_mod( 'boje_craft_use_edit' ) ) {
	$craft_img = boje_img( 'boje_edit_image' );
}
$craft_img = $craft_img ? $craft_img : boje_img( 'boje_edit_image' );
?>
<section class="craft">
	<div class="craft-img reveal"><?php if ( $craft_img ) : ?><img src="<?php echo esc_url( $craft_img ); ?>" alt="" loading="lazy"><?php else : ?><span class="ph-img"></span><?php endif; ?></div>
	<div class="craft-text reveal">
		<span class="eyebrow">Rooted in heritage, made for today</span>
		<h2>Made with love, by hand, for you</h2>
		<p>Boje Ambrose is a homegrown brand of ethnic fusion and Afrocentric design. Every piece begins with indigenous fabric and is finished with care by people who love their craft.</p>
		<ul class="pillars">
			<li><strong>Indigenous fabric</strong><span>Prints and textiles that carry our heritage forward.</span></li>
			<li><strong>Made to order</strong><span>Your standard size, or made to your own measurements.</span></li>
			<li><strong>Kind by design</strong><span>We make what is ordered, so less goes to waste.</span></li>
		</ul>
		<p><a class="btn ghost" href="<?php echo esc_url( $about_url ); ?>">Read our story</a></p>
	</div>
</section>

<?php if ( $wc ) : $new = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ) ); ?>
	<?php if ( $new ) : ?>
		<div class="wrap"><section class="s reveal">
			<div class="sh center"><span class="eyebrow">The collection</span><h2>A style for every shade of you</h2></div>
			<?php boje_grid( $new, 4 ); ?>
			<p class="center-btn"><a class="btn" href="<?php echo esc_url( $shop_url ); ?>">See everything</a></p>
		</section></div>
	<?php endif; ?>
<?php endif; ?>

<section class="promise reveal">
	<div class="wrap">
		<p class="small">We will never ask you to choose who you are. As each version of you shows up, we are here to help you express her fully.</p>
		<p class="big"><?php echo esc_html( boje_mod( 'boje_look_title' ) ); ?></p>
		<a class="btn light" href="<?php echo esc_url( $shop_url ); ?>">Find your piece</a>
	</div>
</section>

<div class="news wrap reveal" id="newsletter">
	<div class="eyebrow"><?php echo esc_html( boje_mod( 'boje_news_eyebrow' ) ); ?></div>
	<h2 class="news-title">Come along for the journey</h2>
	<p class="note">New collections, stories from the studio and the first look at every drop. No noise, just good things.</p>
	<?php if ( function_exists( 'boje_fit_newsletter_form' ) ) { boje_fit_newsletter_form(); } ?>
</div>
<?php
get_footer();
