<?php
/**
 * Newsletter sign-ups from the home page, listed under WooCommerce, Subscribers, with a CSV download.
 */

defined( 'ABSPATH' ) || exit;

function boje_fit_newsletter_form() {
	$state = isset( $_GET['subscribed'] ) ? sanitize_key( $_GET['subscribed'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="boje-nl" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="boje_subscribe">
		<?php wp_nonce_field( 'boje_subscribe', 'boje_nl_nonce' ); ?>
		<input type="text" name="boje_website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
		<input type="email" name="email" placeholder="Email address" aria-label="Email address" required>
		<button class="btn" type="submit">Subscribe</button>
	</form>
	<?php if ( 'yes' === $state ) : ?>
		<p class="note">Thank you. You're on the list.</p>
	<?php elseif ( 'no' === $state ) : ?>
		<p class="note">Enter a valid email address.</p>
	<?php endif;
}

function boje_fit_subscribe() {
	$back = wp_get_referer() ? remove_query_arg( 'subscribed', wp_get_referer() ) : home_url( '/' );
	$ok   = isset( $_POST['boje_nl_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['boje_nl_nonce'] ), 'boje_subscribe' );
	$mail = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! $ok || ! is_email( $mail ) || ! empty( $_POST['boje_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'no', $back ) . '#newsletter' );
		exit;
	}
	$list = get_option( 'boje_subscribers', array() );
	$key  = strtolower( $mail );
	if ( ! isset( $list[ $key ] ) ) {
		$list[ $key ] = time();
		update_option( 'boje_subscribers', $list, false );
	}
	wp_safe_redirect( add_query_arg( 'subscribed', 'yes', $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_boje_subscribe', 'boje_fit_subscribe' );
add_action( 'admin_post_nopriv_boje_subscribe', 'boje_fit_subscribe' );

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Newsletter subscribers', 'Subscribers', 'manage_woocommerce', 'boje-subscribers', function () {
		$list = get_option( 'boje_subscribers', array() );
		arsort( $list );
		echo '<div class="wrap"><h1>Newsletter subscribers (' . count( $list ) . ')</h1>';
		echo '<p><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=boje_subscribers_csv' ), 'boje_csv' ) ) . '">Download CSV</a></p>';
		echo '<table class="widefat striped"><thead><tr><th>Email</th><th>Signed up</th></tr></thead><tbody>';
		foreach ( $list as $mail => $t ) {
			echo '<tr><td>' . esc_html( $mail ) . '</td><td>' . esc_html( wp_date( 'j M Y, H:i', $t ) ) . '</td></tr>';
		}
		echo $list ? '' : '<tr><td colspan="2">No sign-ups yet.</td></tr>';
		echo '</tbody></table></div>';
	} );
}, 61 );

add_action( 'admin_post_boje_subscribers_csv', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'boje_csv' ) ) {
		wp_die( 'Not allowed.' );
	}
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=boje-subscribers.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'signed_up' ) );
	foreach ( get_option( 'boje_subscribers', array() ) as $mail => $t ) {
		fputcsv( $out, array( $mail, gmdate( 'Y-m-d H:i', $t ) ) );
	}
	exit;
} );
