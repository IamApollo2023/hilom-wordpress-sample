<?php
/**
 * Title: Visit details label
 * Slug: hilom/visit-label
 * Categories: hilom
 * Description: Address, hours and how to get there, with icons, beside a ginger print.
 *
 * @package Hilom
 */

$img = esc_url( get_stylesheet_directory_uri() . '/assets/img/print-luya.webp' );
?>
<!-- wp:group {"align":"full","className":"hilom-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull hilom-section" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-print"} -->
<figure class="wp-block-image size-full is-style-print"><img src="<?php echo $img; ?>" alt="Pressed ginger stem with long pointed leaves" width="1200" height="1419" loading="lazy"/><figcaption class="wp-element-caption">Luya, <em>Zingiber officinale</em>. The ginger in every cup of salabat.</figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">Find us two streets back from the beach</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"hilom-facts","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-facts">
<!-- wp:group {"className":"hilom-fact hilom-fact-pin","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-fact hilom-fact-pin">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Address</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Urbiztondo Beach Road<br>San Juan, La Union 2514</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-fact hilom-fact-clock","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-fact hilom-fact-clock">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hours</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tue to Sun, 7 am to 7 pm<br>Closed Mondays</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-fact hilom-fact-walk","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-fact hilom-fact-walk">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Getting here</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Ten minutes on foot from the surf breaks. Tricycles know the road.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-fact hilom-fact-map","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-fact hilom-fact-map">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Map</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="https://www.openstreetmap.org/?mlat=16.6735&amp;mlon=120.3317#map=16/16.6735/120.3317">Open in OpenStreetMap</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
