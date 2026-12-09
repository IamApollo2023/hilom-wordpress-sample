<?php
/**
 * Title: FAQ list
 * Slug: hilom/faq-list
 * Categories: hilom, text
 * Description: Questions as Details blocks. The site plugin turns these into FAQPage structured data automatically.
 *
 * @package Hilom
 */

$hilom_faq = array(
	array( 'What is hilot?', 'Hilot is a traditional Filipino healing massage. A manghihilot uses touch, warm oil and often a banana leaf to find tension and work it out. It is older than the spa industry and is still practised in families and barangays across the Philippines.' ),
	array( 'Is hilot painful?', 'It can be firm where you are tight, but you set the pressure. Say so at any point and we ease off.' ),
	array( 'What should I wear?', 'Anything comfortable. For hilot you undress to your comfort level and stay covered with a sarong except where we are working. For yoga and breathwork, clothes you can move in.' ),
	array( 'Can I book on the same day?', 'Often, yes. Send a request through the booking form and we reply within a few hours during opening times. Weekends fill first.' ),
	array( 'How do I pay?', 'Cash or GCash at the studio after your session. We do not take payment online.' ),
	array( 'What if I need to cancel?', 'Tell us at least 12 hours before and there is no charge. Inside 12 hours we ask for half the session price, because someone else could have had the slot.' ),
	array( 'Is the herbal tea consult medical advice?', 'No. We share how these plants are traditionally used in the Philippines. For health concerns, please see a doctor.' ),
	array( 'Do you have parking?', 'There is space for two cars and plenty for motorbikes. Most guests walk or take a tricycle.' ),
);
?>
<!-- wp:group {"className":"hilom-faq","layout":{"type":"default"}} -->
<div class="wp-block-group hilom-faq">
<?php foreach ( $hilom_faq as $hilom_q ) : ?>
<!-- wp:details {"summary":"<?php echo esc_attr( $hilom_q[0] ); ?>"} -->
<details class="wp-block-details"><summary><?php echo esc_html( $hilom_q[0] ); ?></summary><!-- wp:paragraph {"placeholder":"Type / to add a hidden block"} -->
<p><?php echo esc_html( $hilom_q[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
