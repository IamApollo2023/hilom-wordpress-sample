<?php
/**
 * Title: Hero panel
 * Slug: hilom/hero-print
 * Categories: hilom, banner
 * Description: Opening panel: the wordmark, a lagundi branch growing over it, the headline, and a card with this week's open sessions.
 *
 * @package Hilom
 */

$img = esc_url( get_stylesheet_directory_uri() . '/assets/img/plant-lagundi-bright.webp' );
?>
<!-- wp:group {"align":"full","className":"hilom-panel hilom-hero","backgroundColor":"accent-3","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hilom-panel hilom-hero has-base-color has-accent-3-background-color has-text-color has-background">
<!-- wp:paragraph {"className":"hilom-wordmark"} -->
<p class="hilom-wordmark">hilom</p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hilom-plant hilom-hero-plant"} -->
<figure class="wp-block-image size-full hilom-plant hilom-hero-plant"><img src="<?php echo $img; ?>" alt="A lagundi branch with narrow leaves and sprays of small flowers" width="1100" height="1385" fetchpriority="high"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"hilom-hero-copy","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-hero-copy">
<!-- wp:heading {"level":1,"className":"hilom-hero-title"} -->
<h1 class="wp-block-heading hilom-hero-title">Traditional hilot, a short walk from the surf.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-hero-lede"} -->
<p class="hilom-hero-lede">Filipino healing massage, slow yoga, breathwork and herbal tea in San Juan, La Union. Tuesday to Sunday.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-8","textColor":"accent-3"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-3-color has-accent-8-background-color has-text-color has-background wp-element-button" href="/book/">Request a session</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/services/">All services</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hilom-week","backgroundColor":"accent-7","textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-week has-contrast-color has-accent-7-background-color has-text-color has-background">
<!-- wp:heading {"level":2,"className":"hilom-week-title"} -->
<h2 class="wp-block-heading hilom-week-title">Open this week</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"hilom-days"} -->
<ul class="wp-block-list hilom-days">
<!-- wp:list-item --><li>Tue</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Wed</li><!-- /wp:list-item -->
<!-- wp:list-item {"className":"is-open"} --><li class="is-open">Thu</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Fri</li><!-- /wp:list-item -->
<!-- wp:list-item {"className":"is-open"} --><li class="is-open">Sat</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Sun</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:list {"className":"hilom-slots"} -->
<ul class="wp-block-list hilom-slots">
<!-- wp:list-item --><li><a href="/book/?service=Hilot%20massage">Thu 9 am, hilot massage</a> <mark class="hilom-chip">Open</mark></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><span>Sat 7 am, morning yoga</span> <mark class="hilom-chip is-full">Full</mark></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/book/?service=Surf%20recovery%20hilot">Sat 4 pm, surf recovery hilot</a> <mark class="hilom-chip">Open</mark></li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
