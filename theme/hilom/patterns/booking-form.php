<?php
/**
 * Title: Booking request form
 * Slug: hilom/booking-form
 * Categories: hilom
 * Description: Contact Form 7 booking form beside a label explaining what happens after you send it.
 *
 * @package Hilom
 */
?>
<!-- wp:group {"align":"full","className":"hilom-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull hilom-section" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"60%","className":"hilom-form-col"} -->
<div class="wp-block-column hilom-form-col" style="flex-basis:60%">
<!-- wp:shortcode -->
[contact-form-7 title="Booking request" html_class="hilom-form"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:group {"className":"is-style-specimen-label","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-specimen-label">
<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">What happens next</h2>
<!-- /wp:heading -->
<!-- wp:list {"ordered":true,"className":"is-style-ruled"} -->
<ol class="wp-block-list is-style-ruled">
<!-- wp:list-item --><li>We read your request and check the schedule.</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Within one working day we email you a confirmed time.</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>You pay at the studio, after your session.</li><!-- /wp:list-item -->
</ol>
<!-- /wp:list -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Prefer to talk? Email <a href="mailto:hello@hilom.example">hello@hilom.example</a>.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
