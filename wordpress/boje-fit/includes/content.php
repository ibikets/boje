<?php
/**
 * Starter page text. Placeholder copy written from the brief; Boje Ambrose's own copy replaces it later.
 */

defined( 'ABSPATH' ) || exit;

function boje_fit_page_content() {
	$sizes = '<table class="size-table"><thead><tr><th>Size</th><th>Bust (cm)</th><th>Waist (cm)</th><th>Hips (cm)</th></tr></thead><tbody>'
		. '<tr><td>XS</td><td>80 to 84</td><td>62 to 66</td><td>86 to 90</td></tr>'
		. '<tr><td>S</td><td>85 to 89</td><td>67 to 71</td><td>91 to 95</td></tr>'
		. '<tr><td>M</td><td>90 to 94</td><td>72 to 76</td><td>96 to 100</td></tr>'
		. '<tr><td>L</td><td>95 to 101</td><td>77 to 83</td><td>101 to 107</td></tr>'
		. '<tr><td>XL</td><td>102 to 108</td><td>84 to 90</td><td>108 to 114</td></tr>'
		. '<tr><td>XXL</td><td>109 to 115</td><td>91 to 97</td><td>115 to 121</td></tr>'
		. '</tbody></table>';

	return array(
		'about'           => array( 'About us',
			'<h2>Our story</h2>'
			. '<p>Boje Ambrose began with a simple idea: what we wear should carry where we come from, and move with where we are going.</p>'
			. '<p>Every collection starts with culture: the prints, the colours and the craft we grew up around. We cut them into bold silhouettes and fluid shapes that feel right at a wedding, at work or on a weekend away. Ivory, burgundy, olive and mustard run through everything we make: warm, grounded, and never loud just for the sake of it.</p>'
			. '<p>Our pieces are made to order. Choose your standard size, or give us your measurements and we make each item to fit you. Sets can be split, so a shirt in one size and trousers in another is never a problem.</p>'
			. '<p>We make clothes for people, place, culture and movement. Most of all, we make them for you.</p>'
			. '<h2>What we stand for</h2>'
			. '<ul><li><strong>Rooted in culture.</strong> Prints and details that honour where they come from.</li>'
			. '<li><strong>Designed for today.</strong> Easy to wear, easy to move in, made to last beyond one season.</li>'
			. '<li><strong>Made for your body.</strong> Standard sizes or your own measurements, at a clear price.</li></ul>' ),
		'contact'         => array( 'Contact us',
			'<p>We would love to hear from you. Our studio address, phone number and email will be listed here shortly.</p>'
			. '<p>Already ordered? Your order number is your reference. Open your order from the link in your confirmation email to see its status or upload your proof of payment.</p>' ),
		'size-guide'      => array( 'Size and fit guide',
			'<p>Use this chart to find your standard size. If you are between sizes, choose the larger one, or choose "Custom" on the outfit page and enter your own measurements.</p>'
			. $sizes
			. '<h2>How to measure</h2>'
			. '<ul><li><strong>Bust:</strong> around the fullest part of your chest, tape level under the arms.</li>'
			. '<li><strong>Waist:</strong> around the narrowest part of your waist.</li>'
			. '<li><strong>Hips:</strong> around the fullest part of your hips.</li>'
			. '<li><strong>Length:</strong> from the top of the shoulder down to where you want the hem to fall.</li></ul>'
			. '<p>Measure over light clothing and keep the tape snug but not tight. Every item in a set can be a different size, or custom.</p>' ),
		'faqs'            => array( 'FAQs',
			'<h3>How do I pay?</h3><p>By bank transfer. After you place your order you get our bank details and your order number. Use the order number as the payment reference, then upload your proof of payment on your order page.</p>'
			. '<h3>When will my order ship?</h3><p>Once your payment is confirmed. Standard sizes are prepared within a few working days. Custom-size items need about ' . (int) boje_fit_opt( 'custom_days' ) . ' extra working days to make.</p>'
			. '<h3>Can I order my own measurements?</h3><p>Yes. On any outfit page, choose "Custom" for an item and enter your measurements. A small custom-size fee is added and shown before you order.</p>'
			. '<h3>Can I mix sizes in a set?</h3><p>Yes. Each item in a set has its own size, so you can wear a small top with medium trousers.</p>'
			. '<h3>Do you ship outside Nigeria?</h3><p>Yes, to Africa, Europe and North America. Choose your carrier at checkout; the price depends on the parcel weight and where it is going.</p>'
			. '<h3>What if I do not pay?</h3><p>Orders without payment or proof of payment are cancelled after ' . (int) boje_fit_opt( 'cancel_hours' ) . ' hours.</p>' ),
		'order-policy'    => array( 'Order policy',
			'<p>Your order is confirmed once we receive your bank transfer. Please use your order number as the payment reference and upload your proof of payment on your order page.</p>'
			. '<p>Orders that are not paid within ' . (int) boje_fit_opt( 'cancel_hours' ) . ' hours are cancelled automatically.</p>'
			. '<p>We start making custom-size items once payment is confirmed, so measurements cannot be changed after that. Please check them carefully before you order.</p>'
			. '<p>Prices are in Nigerian naira (NGN). Shipping is added at checkout.</p>' ),
		'return-policy'   => array( 'Return policy',
			'<p>Standard-size items can be returned within 7 days of delivery if they are unworn, unwashed and have their tags. Contact us first and we will tell you how to send them back.</p>'
			. '<p>Custom-size items are made for you and cannot be returned, unless they arrive faulty or were not made to the measurements you gave.</p>'
			. '<p>If an item is faulty or wrong, we cover the return shipping and repair, remake or refund it. Otherwise return shipping is paid by the customer.</p>'
			. '<p>Refunds are made by bank transfer within 7 working days of receiving the return.</p>' ),
		'shipping-policy' => array( 'Shipping policy',
			'<p>We ship within Nigeria and to Africa, Europe and North America with DHL, FedEx, UPS and Redwood.</p>'
			. '<p>Shipping is worked out from the total weight of your order (packaging included), the destination and the carrier you choose at checkout. The delivery time for each carrier is shown next to its price.</p>'
			. '<p>Orders ship once payment is confirmed. Custom-size items ship after they are made. You will get an email when your order is on its way.</p>'
			. '<p>Any customs duties or import taxes outside Nigeria are paid by the customer.</p>' ),
	);
}
