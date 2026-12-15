<?php
get_header();
?>
<div class="wrap"><div class="empty" style="padding:90px 0">
	<h1 class="serif" style="font-size:40px">Page not found</h1>
	<p><a class="btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">Shop the collection</a></p>
</div></div>
<?php
get_footer();
