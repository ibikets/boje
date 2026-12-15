<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if ( boje_mod( 'boje_announce' ) ) : ?>
	<div class="announce"><?php echo esc_html( boje_mod( 'boje_announce' ) ); ?></div>
<?php endif; ?>
<header class="site-header">
	<nav class="tabs" aria-label="Departments"><?php boje_menu( 'primary', 'tabs-list' ); ?></nav>
	<div class="bar">
		<div><button class="ib" id="menuBtn" aria-label="Open menu" aria-controls="drawer" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg></button></div>
		<?php boje_logo(); ?>
		<div class="r">
			<button class="ib" id="searchBtn" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/></svg></button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="ib acc" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="My account and orders"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg></a>
			<?php endif; ?>
			<span class="cur"><?php echo function_exists( 'get_woocommerce_currency' ) ? esc_html( get_woocommerce_currency() ) : 'NGN'; ?></span>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
			<a class="ib bag" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Bag"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2"/></svg><span class="cnt"><?php echo (int) boje_cart_count(); ?></span></a>
			<?php endif; ?>
		</div>
	</div>
</header>
<div class="drawer" id="drawer" hidden>
	<nav aria-label="Menu">
		<button class="x" data-close aria-label="Close menu">×</button>
		<?php
		if ( has_nav_menu( 'drawer' ) ) {
			boje_menu( 'drawer', 'drawer-list' );
		} else {
			boje_menu( 'primary', 'drawer-list' );
			echo '<small>INFORMATION</small>';
			boje_menu( 'info', 'drawer-list sm' );
		}
		?>
	</nav>
</div>
<div class="overlay" id="searchLayer" hidden>
	<div class="modal" role="dialog" aria-label="Search" style="padding:24px;max-width:520px">
		<button class="x" data-close aria-label="Close">×</button>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="lab" for="sq" style="margin-top:0">SEARCH</label>
			<input id="sq" type="search" name="s" placeholder="Try gown, set or stripe" class="sq">
			<input type="hidden" name="post_type" value="product">
		</form>
	</div>
</div>
<main id="main">
