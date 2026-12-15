<?php
/**
 * About us: the Boje Ambrose story. The words come from the page editor; this adds the story layout around them.
 */

get_header();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$img      = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : ( boje_img( 'boje_hero_2', 'full' ) ? boje_img( 'boje_hero_2', 'full' ) : boje_img( 'boje_edit_image', 'full' ) );
while ( have_posts() ) :
	the_post();
	?>
	<header class="story-hero">
		<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" fetchpriority="high"><?php endif; ?>
		<div class="t">
			<span class="eyebrow">About Boje Ambrose</span>
			<h1>Our story</h1>
		</div>
	</header>

	<article class="story-body reveal">
		<?php the_content(); ?>
	</article>

	<section class="s-story">
		<div class="wrap">
			<div class="sh center reveal"><span class="eyebrow">Meet her</span><h2>Every version of you is welcome</h2></div>
			<?php boje_render_chapters( true ); ?>
		</div>
	</section>

	<section class="promise reveal">
		<div class="wrap">
			<p class="small">Thank you for being part of our story. We cannot wait to dress the next chapter of yours.</p>
			<p class="big"><?php echo esc_html( boje_mod( 'boje_look_title' ) ); ?></p>
			<a class="btn light" href="<?php echo esc_url( $shop_url ); ?>">Explore the collection</a>
		</div>
	</section>
	<?php
endwhile;
get_footer();
