<?php
/**
 * Title: What happens in a hilot session
 * Slug: hilom/hilot-steps
 * Categories: hilom
 * Description: A 90-minute session as a dial, with its four steps, over a banana-leaf print.
 *
 * @package Hilom
 */

$leaf = esc_url( get_stylesheet_directory_uri() . '/assets/img/print-saging.webp' );
?>
<!-- wp:cover {"url":"<?php echo $leaf; ?>","dimRatio":55,"customOverlayColor":"#1f3b2c","isUserOverlayColor":true,"minHeight":0,"align":"full","className":"hilom-panel hilom-leaf-band","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-cover alignfull hilom-panel hilom-leaf-band" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><img class="wp-block-cover__image-background" alt="" src="<?php echo $leaf; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#1f3b2c"></span><div class="wp-block-cover__inner-container">
<!-- wp:columns {"className":"hilom-session"} -->
<div class="wp-block-columns hilom-session">
<!-- wp:column {"width":"46%"} -->
<div class="wp-block-column" style="flex-basis:46%">
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">What happens in a hilot session</h2>
<!-- /wp:heading -->
<!-- wp:html -->
<svg class="hilom-dial" viewBox="0 0 500 270" role="img" aria-label="A 90 minute session: 10 minutes talking, 10 minutes leaf reading, 55 minutes of massage, 15 minutes of tea"><path class="is-1" d="M30 250 A220 220 0 0 1 470 250" pathLength="90" stroke-dasharray="8.4 200" stroke-dashoffset="-0.8"/><path class="is-2" d="M30 250 A220 220 0 0 1 470 250" pathLength="90" stroke-dasharray="8.4 200" stroke-dashoffset="-10.8"/><path class="is-3" d="M30 250 A220 220 0 0 1 470 250" pathLength="90" stroke-dasharray="53.4 200" stroke-dashoffset="-20.8"/><path class="is-4" d="M30 250 A220 220 0 0 1 470 250" pathLength="90" stroke-dasharray="13.4 200" stroke-dashoffset="-75.8"/><text x="250" y="205" class="hilom-dial-number">90</text><text x="250" y="248" class="hilom-dial-unit">minutes, start to finish</text></svg>
<!-- /wp:html -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"54%","className":"hilom-steps"} -->
<div class="wp-block-column hilom-steps" style="flex-basis:54%">
<!-- wp:group {"className":"hilom-step hilom-step-1","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-step hilom-step-1">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">A short talk</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-step-time"} -->
<p class="hilom-step-time">10 min</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Where it aches, how you slept, what you did in the water this week.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-step hilom-step-2","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-step hilom-step-2">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The leaf reading</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-step-time"} -->
<p class="hilom-step-time">10 min</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>A warmed banana leaf is laid on your back. Where it dries first, the hands go first.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-step hilom-step-3","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-step hilom-step-3">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Oil and pressure</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-step-time"} -->
<p class="hilom-step-time">55 min</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Warm coconut oil, long strokes, then slow, deep pressure on what the leaf found.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-step hilom-step-4","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-step hilom-step-4">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Salabat and quiet</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-step-time"} -->
<p class="hilom-step-time">15 min</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Hot ginger tea on the deck. No rush to leave.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:cover -->
