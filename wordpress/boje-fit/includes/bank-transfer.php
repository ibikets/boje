<?php
/**
 * Pay by transfer: instructions, proof-of-payment upload, admin view, and cancelling unpaid orders.
 *
 * Flow: customer places the order with "Direct bank transfer", the order goes On hold and the
 * customer gets the bank details. They pay and upload proof. Admin checks the bank and changes the
 * order to Processing (payment confirmed), then Completed when it ships.
 */

defined( 'ABSPATH' ) || exit;

function boje_fit_is_transfer_order( $order ) {
	return $order && 'bacs' === $order->get_payment_method();
}

/** Can the current visitor manage this order (owner, or has the order key in the URL)? */
function boje_fit_can_access_order( $order ) {
	if ( ! $order ) {
		return false;
	}
	if ( is_user_logged_in() && (int) $order->get_customer_id() === get_current_user_id() ) {
		return true;
	}
	$key = isset( $_REQUEST['key'] ) ? wc_clean( wp_unslash( $_REQUEST['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	return $key && hash_equals( $order->get_order_key(), $key );
}

/** Proof upload box on the thank-you page and on the customer's order page. */
function boje_fit_proof_box( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! boje_fit_is_transfer_order( $order ) || ! boje_fit_can_access_order( $order ) ) {
		return;
	}
	$proof = $order->get_meta( '_boje_proof' );
	echo '<section class="boje-proof"><h2>Proof of payment</h2>';
	if ( isset( $_GET['boje_proof'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ok = 'ok' === $_GET['boje_proof']; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<p class="' . ( $ok ? 'ok' : 'err' ) . '">' . esc_html( $ok ? 'Thank you. We have your proof of payment and will confirm your order shortly.' : 'That file could not be uploaded. Use a JPG, PNG or PDF under 5 MB.' ) . '</p>';
	}
	if ( $order->has_status( array( 'processing', 'completed' ) ) ) {
		echo '<p>Payment confirmed. Thank you.</p></section>';
		return;
	}
	if ( $order->has_status( 'cancelled' ) ) {
		echo '<p>This order was cancelled.</p></section>';
		return;
	}
	if ( $proof ) {
		echo '<p>Received on ' . esc_html( wc_format_datetime( new WC_DateTime( '@' . (int) $proof['time'] ) ) ) . '. We will confirm your payment shortly. You can upload a different file if needed.</p>';
	} else {
		$h = (int) boje_fit_opt( 'cancel_hours' );
		echo '<p>After you pay, upload a screenshot or PDF of the transfer receipt here.' . ( $h ? esc_html( ' Orders without payment are cancelled after ' . $h . ' hours.' ) : '' ) . '</p>';
	}
	?>
	<form method="post" enctype="multipart/form-data" class="boje-proof-form">
		<?php wp_nonce_field( 'boje_proof_' . $order->get_id(), 'boje_proof_nonce' ); ?>
		<input type="hidden" name="boje_proof_order" value="<?php echo esc_attr( $order->get_id() ); ?>">
		<input type="hidden" name="key" value="<?php echo esc_attr( $order->get_order_key() ); ?>">
		<input type="file" name="boje_proof_file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required>
		<button type="submit" class="btn">Upload proof</button>
	</form>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'boje_fit_proof_box', 20 );
add_action( 'woocommerce_view_order', 'boje_fit_proof_box', 5 );

add_action( 'template_redirect', function () {
	if ( empty( $_POST['boje_proof_order'] ) ) {
		return;
	}
	$order_id = absint( $_POST['boje_proof_order'] );
	$order    = wc_get_order( $order_id );
	$back     = wp_validate_redirect( remove_query_arg( 'boje_proof', (string) wp_get_raw_referer() ), $order ? $order->get_checkout_order_received_url() : home_url( '/' ) );
	$fail     = add_query_arg( 'boje_proof', 'fail', $back );
	if ( ! $order || ! isset( $_POST['boje_proof_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['boje_proof_nonce'] ), 'boje_proof_' . $order_id ) || ! boje_fit_can_access_order( $order ) || ! boje_fit_is_transfer_order( $order ) ) {
		wp_safe_redirect( $fail );
		exit;
	}
	if ( empty( $_FILES['boje_proof_file']['name'] ) || (int) $_FILES['boje_proof_file']['size'] > 5 * MB_IN_BYTES ) {
		wp_safe_redirect( $fail );
		exit;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$mimes = array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf' );
	$dir   = function ( $d ) {
		$d['subdir'] = '/boje-proofs';
		$d['path']   = $d['basedir'] . $d['subdir'];
		$d['url']    = $d['baseurl'] . $d['subdir'];
		return $d;
	};
	$name = function ( $dirpath, $filename, $ext ) use ( $order ) {
		return 'proof-' . $order->get_order_number() . '-' . wp_generate_password( 16, false ) . $ext;
	};
	add_filter( 'upload_dir', $dir );
	$up = wp_handle_upload( $_FILES['boje_proof_file'], array( 'test_form' => false, 'mimes' => $mimes, 'unique_filename_callback' => $name ) ); // phpcs:ignore
	remove_filter( 'upload_dir', $dir );
	if ( empty( $up['file'] ) || ! empty( $up['error'] ) ) {
		wp_safe_redirect( $fail );
		exit;
	}
	$order->update_meta_data( '_boje_proof', array( 'url' => $up['url'], 'file' => $up['file'], 'time' => time() ) );
	$order->add_order_note( 'Customer uploaded proof of payment: ' . $up['url'] . '. Check the bank, then change the status to Processing.' );
	$order->save();
	$to = get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) );
	wp_mail(
		$to,
		sprintf( 'Proof of payment for order #%s', $order->get_order_number() ),
		sprintf( "%s uploaded proof of payment for order #%s (%s).\n\nProof: %s\nOrder: %s\n\nCheck that the money has arrived, then change the order status to Processing.", $order->get_formatted_billing_full_name(), $order->get_order_number(), wp_strip_all_tags( wc_price( $order->get_total() ) ), $up['url'], $order->get_edit_order_url() )
	);
	wp_safe_redirect( add_query_arg( 'boje_proof', 'ok', $back ) );
	exit;
} );

/** Stop directory listing of the proofs folder. */
add_action( 'admin_init', function () {
	$u = wp_upload_dir();
	$d = $u['basedir'] . '/boje-proofs';
	if ( is_dir( $d ) && ! file_exists( $d . '/index.html' ) ) {
		@file_put_contents( $d . '/index.html', '' ); // phpcs:ignore
	}
} );

/** Admin: proof box on the order screen. */
add_action( 'add_meta_boxes', function () {
	foreach ( array( 'shop_order', 'woocommerce_page_wc-orders' ) as $screen ) {
		add_meta_box( 'boje_proof_box', 'Bank transfer', 'boje_fit_admin_proof_box', $screen, 'side', 'high' );
	}
} );

function boje_fit_admin_proof_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! boje_fit_is_transfer_order( $order ) ) {
		echo '<p>Not a bank transfer order.</p>';
		return;
	}
	$proof = $order->get_meta( '_boje_proof' );
	if ( $proof ) {
		echo '<p><a class="button" target="_blank" rel="noopener" href="' . esc_url( $proof['url'] ) . '">View proof of payment</a></p>';
		echo '<p>Uploaded ' . esc_html( wc_format_datetime( new WC_DateTime( '@' . (int) $proof['time'] ) ) ) . '</p>';
	} else {
		echo '<p>No proof uploaded yet.</p>';
	}
	echo '<p class="description">Amount due: <strong>' . wp_kses_post( wc_price( $order->get_total() ) ) . '</strong>. Reference: order #' . esc_html( $order->get_order_number() ) . '. When the money is in your account, set the status to <strong>Processing</strong> and save. The customer is emailed automatically.</p>';
}

/** Orders list column. */
foreach ( array( 'manage_edit-shop_order_columns', 'manage_woocommerce_page_wc-orders_columns' ) as $hook ) {
	add_filter( $hook, function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'order_status' === $k ) {
				$new['boje_proof'] = 'Proof';
			}
		}
		return $new;
	} );
}
function boje_fit_proof_column( $col, $order ) {
	if ( 'boje_proof' !== $col ) {
		return;
	}
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! boje_fit_is_transfer_order( $order ) ) {
		echo '–';
		return;
	}
	$proof = $order->get_meta( '_boje_proof' );
	echo $proof ? '<a target="_blank" rel="noopener" href="' . esc_url( $proof['url'] ) . '">View</a>' : ( $order->has_status( 'on-hold' ) ? 'Waiting' : '–' );
}
add_action( 'manage_shop_order_posts_custom_column', 'boje_fit_proof_column', 10, 2 );
add_action( 'manage_woocommerce_page_wc-orders_custom_column', 'boje_fit_proof_column', 10, 2 );

/** Cancel unpaid transfer orders with no proof after the set number of hours. */
add_action( 'boje_fit_hourly', function () {
	$hours = (int) boje_fit_opt( 'cancel_hours' );
	if ( $hours <= 0 ) {
		return;
	}
	$orders = wc_get_orders(
		array(
			'status'         => array( 'on-hold' ),
			'payment_method' => 'bacs',
			'date_created'   => '<' . ( time() - $hours * HOUR_IN_SECONDS ),
			'limit'          => 50,
		)
	);
	foreach ( $orders as $order ) {
		if ( ! $order->get_meta( '_boje_proof' ) ) {
			$order->update_status( 'cancelled', sprintf( 'No payment received within %d hours.', $hours ) );
		}
	}
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'boje_fit_hourly' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'boje_fit_hourly' );
	}
} );
