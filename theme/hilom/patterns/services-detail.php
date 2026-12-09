<?php
/**
 * Title: Services in detail
 * Slug: hilom/services-detail
 * Categories: hilom
 * Description: One ruled entry per service: length, who it suits, what to bring and a booking link.
 *
 * @package Hilom
 */

$hilom_services = array(
	array(
		'Hilot massage',
		'90 min · ₱2,400 sample price',
		'Our signature. Hilot is the Filipino healing massage passed down through families of manghihilot. We begin with a warmed banana leaf to find where you hold tension, then work with coconut oil steeped in lagundi leaves: long strokes first, then slow, deep pressure where it is needed.',
		'Anyone. Tell us about injuries, pregnancy or recent surgery when you book.',
	),
	array(
		'Surf recovery hilot',
		'60 min · ₱1,700 sample price',
		'A shorter hilot that stays on the places paddling punishes: shoulders, upper back, lower back and hips. Good the evening after a long session, or the morning before the next one.',
		'Surfers and anyone who spent the day carrying a board.',
	),
	array(
		'Morning yoga',
		'60 min · ₱500 sample price',
		'A slow flow on the garden deck before the heat. Mats, blocks and straps are here; you bring yourself and water.',
		'All levels. Eight people at most.',
	),
	array(
		'Breathwork',
		'45 min · ₱600 sample price',
		'Guided breathing practice, seated or lying down. We keep the group small and the pace gentle, and you can stop at any point.',
		'People who want to sleep better or switch off. Not recommended in pregnancy or with heart conditions.',
	),
	array(
		'Sound bath',
		'60 min · ₱700 sample price',
		'You lie down as the light goes, and gongs and singing bowls do the rest. Many people fall asleep. That is allowed.',
		'Anyone who finds it hard to be still.',
	),
	array(
		'Herbal tea consult',
		'30 min · ₱400 sample price',
		'We brew salabat (ginger), tanglad (lemongrass) and lagundi, talk through what each one is traditionally used for, and send you home with a blend. This is a conversation about tradition, not medical advice.',
		'The curious. Pairs well with any session.',
	),
);
?>
<!-- wp:group {"align":"full","className":"hilom-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull hilom-section" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)">
<?php foreach ( $hilom_services as $hilom_s ) : ?>
<!-- wp:columns {"className":"hilom-service","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns hilom-service">
<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $hilom_s[0] ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hilom-length"} -->
<p class="hilom-length"><?php echo esc_html( $hilom_s[1] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%">
<!-- wp:paragraph -->
<p><?php echo esc_html( $hilom_s[2] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><strong>Good for:</strong> <?php echo esc_html( $hilom_s[3] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="/book/?service=<?php echo rawurlencode( $hilom_s[0] ); ?>">Request <?php echo esc_html( strtolower( $hilom_s[0] ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
