<?php
/**
 * Fallback template: pages, posts, search results.
 */

get_header();
?>
<div class="wrap page">
	<?php if ( is_search() ) : ?>
		<div class="ph"><h1>Search: <?php echo esc_html( get_search_query() ); ?></h1></div>
	<?php elseif ( ! is_singular() ) : ?>
		<div class="ph"><h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1></div>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( is_singular() ) : ?>
				<article <?php post_class( 'prose' ); ?>>
					<?php if ( ! ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) : ?>
						<div class="ph"><h1><?php the_title(); ?></h1></div>
					<?php endif; ?>
					<?php the_content(); ?>
				</article>
			<?php else : ?>
				<article <?php post_class( 'row-item' ); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
			<?php endif; ?>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<div class="empty">Nothing found. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a></div>
	<?php endif; ?>
</div>
<?php
get_footer();
