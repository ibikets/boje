<?php
/**
 * The coming soon page visitors see while coming soon mode is on.
 */

defined( 'ABSPATH' ) || exit;

$cs_img = boje_img( 'boje_cs_image', 'full' );
if ( ! $cs_img ) {
	$cs_img = boje_img( 'boje_hero_1', 'full' );
}
$cs_logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : get_template_directory_uri() . '/assets/logo.png';
$cs_title = get_theme_mod( 'boje_cs_title', 'Styles for all shades of you.' );
$cs_text  = get_theme_mod( 'boje_cs_text', 'We are putting the finishing touches to something beautiful. Leave your email and you will be the first to know when our doors open.' );
$cs_ig    = boje_mod( 'boje_instagram' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo esc_html( get_bloginfo( 'name' ) ); ?> · Coming soon</title>
<meta name="description" content="<?php echo esc_attr( $cs_title . ' ' . $cs_text ); ?>">
<meta property="og:title" content="<?php echo esc_attr( get_bloginfo( 'name' ) . ': coming soon' ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $cs_title ); ?>">
<?php if ( $cs_img ) : ?><meta property="og:image" content="<?php echo esc_url( $cs_img ); ?>"><?php endif; ?>
<?php wp_head(); ?>
<style>
html,body{margin:0;min-height:100%;background:var(--ivory,#FFFDE4)}
body.boje-cs{display:block}
.cs{display:grid;grid-template-columns:1.05fr 1fr;min-height:100vh;min-height:100svh}
.cs-photo{position:relative;overflow:hidden;background:var(--cocoa,#4A3326)}
.cs-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 20%;animation:csZoom 18s ease-out both}
.cs-photo:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(24,18,14,0) 55%,rgba(24,18,14,.45))}
.cs-photo .cs-cap{position:absolute;left:28px;bottom:24px;z-index:1;color:var(--ivory,#FFFDE4);font-family:var(--serif);font-style:italic;font-size:20px}
.cs-panel{display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:56px clamp(24px,6vw,96px);position:relative}
.cs-panel:before{content:"";position:absolute;inset:18px;border:1px solid var(--line,#dccfae);pointer-events:none}
.cs-logo{width:clamp(120px,14vw,170px);height:auto;margin:0 auto 34px}
.cs-eyebrow{font-size:11px;letter-spacing:.32em;text-transform:uppercase;color:var(--burgundy,#6B1D2A);font-weight:500;display:flex;align-items:center;gap:14px}
.cs-eyebrow:before,.cs-eyebrow:after{content:"";width:34px;height:1px;background:var(--camel,#B88A52)}
.cs h1{font-family:var(--serif);font-weight:500;font-size:clamp(38px,5vw,68px);line-height:1.02;margin:18px 0 18px;color:var(--charcoal,#2F2F2F);max-width:12ch}
.cs-text{font-size:16px;line-height:1.7;color:var(--muted,#5f5a4c);max-width:430px;margin:0 auto 30px}
.cs .boje-nl{display:flex;gap:0;max-width:440px;width:100%;margin:0 auto}
.cs .boje-nl input[type=email]{flex:1;min-width:0;border:1px solid var(--charcoal,#2F2F2F);border-right:0;background:transparent;padding:14px 16px;font:inherit;font-size:14px}
.cs .boje-nl .btn{white-space:nowrap}
.cs .note{margin:14px 0 0;font-family:var(--serif);font-style:italic;font-size:18px;color:var(--olive,#6B6B2E)}
.cs-sign{margin-top:38px;font-family:var(--serif);font-style:italic;font-size:22px;color:var(--olive,#6B6B2E)}
.cs-foot{margin-top:28px;font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted,#5f5a4c)}
.cs-foot a{color:var(--burgundy,#6B1D2A)}
.cs-panel>*{animation:csUp .9s ease both}
.cs-panel>*:nth-child(2){animation-delay:.12s}.cs-panel>*:nth-child(3){animation-delay:.24s}.cs-panel>*:nth-child(4){animation-delay:.36s}.cs-panel>*:nth-child(5){animation-delay:.48s}.cs-panel>*:nth-child(6){animation-delay:.6s}
@keyframes csUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes csZoom{from{transform:scale(1.08)}to{transform:scale(1)}}
@media (prefers-reduced-motion:reduce){.cs-panel>*,.cs-photo img{animation:none}}
@media (max-width:820px){
.cs{grid-template-columns:1fr;grid-template-rows:auto 1fr}
.cs-photo{height:52vh;min-height:320px}
.cs-panel{padding:44px 24px 56px}
.cs-panel:before{inset:10px}
.cs-logo{margin-bottom:26px}
}
@media (max-width:420px){.cs .boje-nl{flex-direction:column;gap:10px}.cs .boje-nl input[type=email]{border-right:1px solid var(--charcoal,#2F2F2F)}}
</style>
</head>
<body class="boje-cs">
<main class="cs">
	<div class="cs-photo">
		<?php if ( $cs_img ) : ?><img src="<?php echo esc_url( $cs_img ); ?>" alt="A Boje Ambrose look" fetchpriority="high"><?php endif; ?>
		<span class="cs-cap">Own your elegance. Enjoy your story.</span>
	</div>
	<div class="cs-panel" id="newsletter">
		<img class="cs-logo" src="<?php echo esc_url( $cs_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<div class="cs-eyebrow">Coming soon</div>
		<h1><?php echo esc_html( $cs_title ); ?></h1>
		<p class="cs-text"><?php echo esc_html( $cs_text ); ?></p>
		<div class="cs-form"><?php if ( function_exists( 'boje_fit_newsletter_form' ) ) { boje_fit_newsletter_form(); } ?></div>
		<div class="cs-foot">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?><?php if ( $cs_ig ) : ?> · <a href="<?php echo esc_url( $cs_ig ); ?>">Instagram</a><?php endif; ?></div>
	</div>
</main>
<?php wp_footer(); ?>
</body>
</html>
