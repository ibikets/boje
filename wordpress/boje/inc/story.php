<?php
/**
 * The Boje story: the versions of her, used on the home and About pages.
 */

defined( 'ABSPATH' ) || exit;

/** Each chapter: a day in her life, its mood, a few warm lines, an accent colour and the outfit (by SKU) that suits it. */
function boje_chapters() {
	return apply_filters( 'boje_chapters', array(
		array(
			'when' => 'Friday',
			'mood' => 'Bold',
			'text' => 'The week is done and she is ready to be seen. Colour that turns heads, a silhouette that walks in before she does, and all the confidence she has earned.',
			'sku'  => 'BA-SUNBURST',
			'tone' => 'orange',
		),
		array(
			'when' => 'Sunday',
			'mood' => 'Calm',
			'text' => 'Slow mornings, long lunches, family close by. Soft lines and easy fabric that let her breathe and simply be.',
			'sku'  => 'BA-STRIPE',
			'tone' => 'sage',
		),
		array(
			'when' => 'The wedding',
			'mood' => 'Vivacious',
			'text' => 'The music starts and she is first on the floor. A gown made for celebrating, for dancing and for every photograph that follows.',
			'sku'  => 'BA-IVY',
			'tone' => 'mustard',
		),
		array(
			'when' => 'The boardroom',
			'mood' => 'Poised',
			'text' => 'Quiet strength, clean lines, heritage worn with ease. She leads the room and still carries home with her.',
			'sku'  => 'BA-SAFARI',
			'tone' => 'olive',
		),
	) );
}

/** The chapter's outfit, or null. */
function boje_chapter_product( $ch ) {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return null;
	}
	$id = wc_get_product_id_by_sku( $ch['sku'] );
	$p  = $id ? wc_get_product( $id ) : null;
	return ( $p && 'publish' === $p->get_status() ) ? $p : null;
}

/** The four chapters as full-width alternating rows. */
function boje_render_chapters( $compact = false ) {
	$i = 0;
	echo '<div class="chapters' . ( $compact ? ' compact' : '' ) . '">';
	foreach ( boje_chapters() as $ch ) {
		$i++;
		$p   = boje_chapter_product( $ch );
		$img = $p ? wp_get_attachment_image_url( $p->get_image_id(), 'large' ) : '';
		?>
		<article class="chapter tone-<?php echo esc_attr( $ch['tone'] ); ?> reveal">
			<a class="ch-img" href="<?php echo esc_url( $p ? $p->get_permalink() : wc_get_page_permalink( 'shop' ) ); ?>">
				<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p->get_name() ); ?>" loading="lazy"><?php else : ?><span class="ph-img"></span><?php endif; ?>
			</a>
			<div class="ch-text">
				<span class="ch-num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
				<span class="eyebrow"><?php echo esc_html( $ch['when'] ); ?></span>
				<h3><?php echo esc_html( $ch['mood'] ); ?></h3>
				<p><?php echo esc_html( $ch['text'] ); ?></p>
				<?php if ( $p ) : ?>
					<a class="ch-link" href="<?php echo esc_url( $p->get_permalink() ); ?>">She wears the <?php echo esc_html( $p->get_name() ); ?> <span aria-hidden="true">&rarr;</span></a>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
	echo '</div>';
}
