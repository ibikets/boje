</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="cols">
			<div><h4>SHOP</h4><?php boje_menu( 'shop', 'fl' ); ?></div>
			<div><h4>INFORMATION</h4><?php boje_menu( 'info', 'fl' ); ?></div>
			<div><h4>POLICIES</h4><?php boje_menu( 'policies', 'fl' ); ?></div>
			<div><h4>VISIT</h4>
				<?php foreach ( array( 'boje_address', 'boje_phone' ) as $k ) : ?>
					<?php if ( boje_mod( $k ) ) : ?><p><?php echo esc_html( boje_mod( $k ) ); ?></p><?php endif; ?>
				<?php endforeach; ?>
				<?php $mail = boje_mod( 'boje_email' ); ?>
				<?php if ( $mail ) : ?><p><?php echo is_email( $mail ) ? '<a href="mailto:' . esc_attr( $mail ) . '">' . esc_html( $mail ) . '</a>' : esc_html( $mail ); ?></p><?php endif; ?>
				<?php if ( ! boje_mod( 'boje_address' ) && ! boje_mod( 'boje_phone' ) && ! $mail ) : ?><p>Studio details coming soon.</p><?php endif; ?>
				<?php if ( boje_mod( 'boje_instagram' ) ) : ?><p><a href="<?php echo esc_url( boje_mod( 'boje_instagram' ) ); ?>" rel="noopener" target="_blank">Instagram</a></p><?php endif; ?>
			</div>
		</div>
		<small>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · Prices in <?php echo function_exists( 'get_woocommerce_currency' ) ? esc_html( get_woocommerce_currency() ) : 'NGN'; ?></small>
	</div>
</footer>
<div id="layer"></div>
<?php wp_footer(); ?>
</body>
</html>
