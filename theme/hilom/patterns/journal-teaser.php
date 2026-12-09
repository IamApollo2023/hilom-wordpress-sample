<?php
/**
 * Title: Latest journal posts
 * Slug: hilom/journal-teaser
 * Categories: hilom, query
 * Description: The two newest journal posts as ruled rows.
 *
 * @package Hilom
 */
?>
<!-- wp:group {"align":"full","className":"hilom-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull hilom-section" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">From the journal</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="/journal/">All posts</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":11,"query":{"perPage":2,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hilom-post-list"} -->
<div class="wp-block-query hilom-post-list">
<!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"hilom-post-row","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group hilom-post-row">
<!-- wp:post-date {"className":"is-style-field-label"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"style":{"layout":{"columnSpan":2}}} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
