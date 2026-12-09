<?php
/**
 * Title: Services index
 * Slug: hilom/services-index
 * Categories: hilom
 * Description: A large statement, then every service as a bar whose length is the length of the session.
 *
 * @package Hilom
 */
?>
<!-- wp:group {"align":"full","className":"hilom-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull hilom-section" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"className":"hilom-statement"} -->
<h2 class="wp-block-heading hilom-statement">Hilot is at the centre. Everything else helps the body <mark style="background-color:rgba(0, 0, 0, 0);color:#74867a" class="has-inline-color">keep what the hands began.</mark> Come once, or <mark style="background-color:rgba(0, 0, 0, 0);color:#74867a" class="has-inline-color">build a week around it.</mark></h2>
<!-- /wp:heading -->
<!-- wp:group {"tagName":"ul","className":"hilom-bars","layout":{"type":"default"}} -->
<ul class="wp-block-group hilom-bars">
<?php
$hilom_rows = array(
	array( 'Hilot massage', 90, 'Full body, warm coconut oil, banana-leaf reading.' ),
	array( 'Surf recovery hilot', 60, 'Shoulders, back and hips after the water.' ),
	array( 'Morning yoga', 60, 'Slow flow on the garden deck. All levels.' ),
	array( 'Breathwork', 45, 'Guided breathing in a group of six or fewer.' ),
	array( 'Sound bath', 60, 'Gongs and bowls as the light goes.' ),
	array( 'Herbal tea consult', 30, 'Salabat, tanglad and lagundi, brewed and talked through.' ),
);
foreach ( $hilom_rows as $hilom_row ) :
	?>
<!-- wp:group {"tagName":"li","className":"hilom-bar","layout":{"type":"default"}} -->
<li class="wp-block-group hilom-bar">
<!-- wp:group {"className":"hilom-bar-pill hilom-min-<?php echo (int) $hilom_row[1]; ?>","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-bar-pill hilom-min-<?php echo (int) $hilom_row[1]; ?>">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $hilom_row[0] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo (int) $hilom_row[1]; ?> min</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $hilom_row[2] ); ?></p>
<!-- /wp:paragraph -->
</li>
<!-- /wp:group -->
<?php endforeach; ?>
</ul>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><a href="/services/">What each session includes</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
