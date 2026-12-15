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
		'about'           => array( 'About us', boje_fit_about_html() ),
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
			'<h3>How do I pay?</h3><p>Online with Paystack (card, bank transfer or USSD), and your order is confirmed straight away. You can also pay by direct bank transfer: after you place your order you get our bank details and your order number. Use the order number as the payment reference, then upload your proof of payment on your order page.</p>'
			. '<h3>When will my order ship?</h3><p>Once your payment is confirmed. Standard sizes are prepared within a few working days. Custom-size items need about ' . (int) boje_fit_opt( 'custom_days' ) . ' extra working days to make.</p>'
			. '<h3>Can I order my own measurements?</h3><p>Yes. On any outfit page, choose "Custom" for an item and enter your measurements. A small custom-size fee is added and shown before you order.</p>'
			. '<h3>Can I mix sizes in a set?</h3><p>Yes. Each item in a set has its own size, so you can wear a small top with medium trousers.</p>'
			. '<h3>How much is delivery?</h3><p>Within Nigeria, delivery is priced by state. Abroad, you choose your courier at checkout (DHL, FedEx, UPS or Aramex, depending on the country), and the price depends on the country and the total weight of your parcel. You see each price and delivery time as soon as you enter your address.</p><h3>Do you ship outside Nigeria?</h3><p>Yes, to the UK, the US, Canada, much of Europe, Ghana, the UAE, China, Japan and Australia. Express couriers take parcels up to 5 kg; heavier parcels to the UK, US and Canada go by cargo. Somewhere else, or a bigger order? Contact us and we will send you a quote.</p><h3>Will I pay customs duty?</h3><p>Where FedEx charges a customs fee before shipping, it is already in the FedEx price you see. For other couriers, any import duty is paid by you when the parcel arrives.</p><h3>What if I do not pay?</h3><p>Bank transfer orders without payment or proof of payment are cancelled after ' . (int) boje_fit_opt( 'cancel_hours' ) . ' hours.</p>' ),
		'order-policy'    => array( 'Order policy',
			'<p>Orders paid online with Paystack are confirmed straight away. If you choose direct bank transfer, your order is confirmed once we receive the payment. Please use your order number as the payment reference and upload your proof of payment on your order page.</p>'
			. '<p>Bank transfer orders that are not paid within ' . (int) boje_fit_opt( 'cancel_hours' ) . ' hours are cancelled automatically.</p>'
			. '<p>We start making custom-size items once payment is confirmed, so measurements cannot be changed after that. Please check them carefully before you order.</p>'
			. '<p>Prices are in Nigerian naira (NGN). Shipping is added at checkout.</p>' ),
		'return-policy'   => array( 'Return policy',
			'<p>Standard-size items can be returned within 7 days of delivery if they are unworn, unwashed and have their tags. Contact us first and we will tell you how to send them back.</p>'
			. '<p>Custom-size items are made for you and cannot be returned, unless they arrive faulty or were not made to the measurements you gave.</p>'
			. '<p>If an item is faulty or wrong, we cover the return shipping and repair, remake or refund it. Otherwise return shipping is paid by the customer.</p>'
			. '<p>Refunds are made by bank transfer within 7 working days of receiving the return.</p>' ),
		'shipping-policy' => array( 'Shipping policy',
			'<p>We deliver to all 36 states of Nigeria and the FCT. Abroad we ship with Redwood Logistics to the UK, the US, Canada, much of Europe, Ghana, the UAE, China, Japan and Australia.</p>'
			. '<p>Within Nigeria, the delivery price depends on your state, with a small charge for each extra kilogram on heavier parcels. Abroad, you choose your courier at checkout (DHL, FedEx, UPS or Aramex, where available). The price depends on the country, the courier and the total weight of your order (packaging included). Express couriers take parcels up to 5 kg; heavier parcels to the UK, US and Canada go by cargo, charged per kg with a 10 kg minimum. Each price and delivery time in working days is shown at checkout before you pay.</p>'
			. '<p>Where FedEx charges a customs fee before shipping, it is included in the FedEx price. Otherwise, customs duties or import taxes outside Nigeria are paid by the customer when the parcel arrives.</p>'
			. '<p>Orders ship once payment is confirmed. Custom-size items ship after they are made. You will get an email when your order is on its way.</p>'
			 ),
	);
}

/** The About us story, from Boje Ambrose's own words. */
function boje_fit_about_html() {
	return '<p class="lede">Welcome to Boje Ambrose. We are a homegrown brand of ethnic fusion and Afrocentric design, and we are so glad you found us.</p>'
		. '<p>We create sustainable African clothing for women, designed with indigenous fabric and shaped by craftsmanship, ingenuity and fresh creative perspectives. Our hope is simple: that every woman finds pieces she truly falls in love with, pieces that let her express herself boldly while she celebrates her heritage.</p>'
		. '<h2>Every woman is more than one woman.</h2>'
		. '<p>She is bold on Friday and calm on Sunday. She is vivacious at the wedding and perhaps a little more conservative in the boardroom. She is a daughter, a friend, a leader, a dreamer, sometimes all before lunch.</p>'
		. '<blockquote>None of these is a costume. Each is a real version of her, and each one is valid and welcome.</blockquote>'
		. '<p>Boje Ambrose was made for that journey. We never ask you to choose who you are. As each version of you shows up, we are here to help you express her fully, through colour, through cut, and through fabric that carries a story of its own.</p>'
		. '<h2>Rooted in heritage, made for today</h2>'
		. '<p>Every piece begins with indigenous fabric: prints and textiles that hold the memory of the hands, places and celebrations that came before us. We honour that heritage, then bring fresh eyes to it, fusing tradition with clean, modern silhouettes. The result is clothing that feels as natural at a Sunday lunch as it does at a wedding or in a meeting room.</p>'
		. '<h2>Made with care, made to last</h2>'
		. '<p>We make each piece to order, in your standard size or to your own measurements, because you deserve clothes that fit the way you live. Making to order also means we only make what is wanted, so less goes to waste. We would rather create fewer, better things that you will reach for again and again.</p>'
		. '<ul>'
		. '<li><strong>Ethnic fusion.</strong> Afrocentric design with a contemporary point of view.</li>'
		. '<li><strong>Indigenous fabric.</strong> Textiles that celebrate where we come from.</li>'
		. '<li><strong>Craftsmanship.</strong> Thoughtful details, finished with care.</li>'
		. '<li><strong>Made for her.</strong> Sizes and custom fits for every woman.</li>'
		. '</ul>'
		. '<h2>A style for every shade of you</h2>'
		. '<p>Your story is still being written, and we want to grow with it. As your needs, your desires and your momentum change, we keep evolving too, so there is always something here that feels like you.</p>'
		. '<p>Come in, take your time, and find the piece that speaks to the woman you are today.</p>'
		. '<p class="signoff">Own your elegance.<br>Enjoy your story.</p>';
}
