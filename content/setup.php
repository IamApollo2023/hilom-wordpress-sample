<?php
/**
 * Builds the Hilom Studio site content from the files in this folder.
 * Run by blueprint.json after WordPress, plugins and the theme are installed.
 *
 * Page bodies live in pages/*.html as block markup. A line like
 *   <!-- hilom:pattern hero-print -->
 * is replaced with that theme pattern's blocks, so the page is stored as
 * ordinary, fully editable blocks (not a locked pattern reference).
 *
 * @package HilomSite
 */

defined( 'ABSPATH' ) || exit;

kses_remove_filters(); // Trusted content: keeps the inline SVG dial intact.

$dir   = __DIR__;
$theme = get_stylesheet_directory_uri();

/** Expand pattern placeholders and the {{theme}} URL token. */
function hilom_build_content( $file, $theme ) {
	$html     = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$registry = WP_Block_Patterns_Registry::get_instance();
	$html     = preg_replace_callback(
		'/<!-- hilom:pattern ([a-z0-9-]+) -->/',
		static function ( $m ) use ( $registry ) {
			$pattern = $registry->get_registered( 'hilom/' . $m[1] );
			if ( ! $pattern ) {
				echo "Missing pattern: {$m[1]}\n";
				return '';
			}
			return trim( $pattern['content'] );
		},
		$html
	);
	return str_replace( '{{theme}}', $theme, $html );
}

function hilom_set_seo( $post_id, $title, $desc ) {
	update_post_meta( $post_id, '_yoast_wpseo_title', $title );
	update_post_meta( $post_id, '_yoast_wpseo_metadesc', $desc );
}

/* 1. Remove WordPress's sample content. */
foreach ( array( 'hello-world', 'sample-page' ) as $slug ) {
	$p = get_page_by_path( $slug, OBJECT, array( 'post', 'page' ) );
	if ( $p ) {
		wp_delete_post( $p->ID, true );
	}
}

/* 2. Booking form (Contact Form 7 + honeypot field). */
$form_body = <<<'FORM'
<div class="hilom-row">
<p class="hilom-field"><label for="hilom-name">Your name</label>[text* your-name id:hilom-name autocomplete:name]</p>
<p class="hilom-field"><label for="hilom-email">Email</label>[email* your-email id:hilom-email autocomplete:email]</p>
</div>
<div class="hilom-row">
<p class="hilom-field"><label for="hilom-service">Session</label>[select* service id:hilom-service default:get include_blank "Hilot massage" "Surf recovery hilot" "Morning yoga" "Breathwork" "Sound bath" "Herbal tea consult"]</p>
<p class="hilom-field"><label for="hilom-date">Preferred day</label>[date* preferred-date id:hilom-date min:today]</p>
</div>
<p class="hilom-field"><label for="hilom-phone">Phone or WhatsApp <span class="hilom-hint">Optional. Only if you'd rather we message you.</span></label>[tel phone id:hilom-phone autocomplete:tel]</p>
<p class="hilom-field"><label for="hilom-notes">Anything we should know? <span class="hilom-hint">Injuries, pregnancy, a time of day that suits you.</span></label>[textarea notes id:hilom-notes x4]</p>
[honeypot hilom-website]
<p class="hilom-field hilom-privacy has-small-font-size">We only use these details to answer this request.</p>
[submit "Send request"]
FORM;

$existing = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Booking request', 'numberposts' => 1 ) );
if ( ! $existing && class_exists( 'WPCF7_ContactForm' ) ) {
	$form = WPCF7_ContactForm::get_template( array( 'title' => 'Booking request' ) );
	$props                  = $form->get_properties();
	$props['form']          = $form_body;
	$props['mail']['subject'] = 'Booking request: [service] on [preferred-date]';
	$props['mail']['body']    = "From: [your-name] <[your-email]>\nPhone: [phone]\nSession: [service]\nPreferred day: [preferred-date]\n\n[notes]";
	$props['mail']['additional_headers'] = 'Reply-To: [your-email]';
	$props['messages']['mail_sent_ok']   = 'Thank you. Your request is in, and we will email you within one working day to confirm a time.';
	$props['messages']['validation_error'] = 'Some details are missing. Check the highlighted fields and send again.';
	$props['messages']['spam']           = 'This request looked automated, so it was not sent. Please email hello@hilom.example instead.';
	$form->set_properties( $props );
	$form->save();
	echo "Form created\n";
}

/* 3. Pages. */
$pages = array(
	'home'     => array( 'Home', 'Traditional hilot massage, yoga, breathwork and herbal tea in San Juan, La Union.', 'Hilom Studio: hilot massage in San Juan, La Union', 'Traditional Filipino hilot massage, yoga, breathwork and herbal tea, a short walk from the surf in San Juan, La Union. Open Tuesday to Sunday.' ),
	'services' => array( 'Services', 'Every session, how long it takes and who it suits.', 'Services: hilot, yoga, breathwork, sound bath | Hilom Studio', 'Hilot massage, surf recovery hilot, morning yoga, breathwork, sound baths and herbal tea consults in San Juan, La Union. Lengths and what to expect.' ),
	'about'    => array( 'About', 'A small healing house two streets back from the beach.', 'About Hilom Studio, San Juan, La Union', 'Hilom is a small healing house in San Juan, La Union, built around traditional Filipino hilot and the plants it uses.' ),
	'book'     => array( 'Book a session', 'Tell us what you would like and when. We confirm by email within one working day.', 'Book a hilot massage or class | Hilom Studio', 'Request a hilot massage, yoga, breathwork or sound bath session at Hilom Studio in San Juan, La Union. We confirm within one working day.' ),
	'faq'      => array( 'Questions', 'What to wear, how to pay, what hilot feels like, and more.', 'FAQ: hilot massage, booking and payment | Hilom Studio', 'Answers about hilot massage, what to wear, booking, payment, cancellations and parking at Hilom Studio, San Juan, La Union.' ),
	'journal'  => array( 'Journal', '', 'Journal | Hilom Studio', 'Notes from Hilom Studio on hilot, Philippine healing plants and looking after a body that surfs.' ),
);
$ids   = array();
$order = 0;
foreach ( $pages as $slug => $p ) {
	$file    = "$dir/pages/$slug.html";
	$content = file_exists( $file ) ? hilom_build_content( $file, $theme ) : '';
	$found   = get_page_by_path( $slug );
	$data    = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $p[0],
		'post_name'    => $slug,
		'post_excerpt' => $p[1],
		'post_content' => $content,
		'menu_order'   => $order++,
	);
	if ( $found ) {
		$data['ID'] = $found->ID;
	}
	$ids[ $slug ] = wp_insert_post( wp_slash( $data ) );
	hilom_set_seo( $ids[ $slug ], $p[2], $p[3] );
}

/* 4. Journal posts. */
$cat_trad = wp_create_category( 'Hilot traditions' );
$cat_tea  = wp_create_category( 'Plants and tea' );
$posts    = array(
	array( 'banana-leaf-reading', 'What a banana leaf tells a manghihilot', 'Why every hilot at Hilom begins with a warmed banana leaf, and what we do (and do not) claim it shows.', '2026-11-12 08:30:00', $cat_trad ),
	array( 'salabat', 'Salabat: the ginger tea we pour after every hilot', 'Our house recipe for salabat, the hot Filipino ginger tea, with tanglad and calamansi if you like.', '2026-11-26 09:00:00', $cat_tea ),
);
foreach ( $posts as $p ) {
	$found = get_page_by_path( $p[0], OBJECT, 'post' );
	$data  = array(
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_name'     => $p[0],
		'post_title'    => $p[1],
		'post_excerpt'  => $p[2],
		'post_date'     => $p[3],
		'post_content'  => hilom_build_content( "$dir/posts/{$p[0]}.html", $theme ),
		'post_category' => array( $p[4] ),
	);
	if ( $found ) {
		$data['ID'] = $found->ID;
	}
	$id = wp_insert_post( wp_slash( $data ) );
	hilom_set_seo( $id, $p[1] . ' | Hilom Studio', $p[2] );
}
wp_delete_category( 1 ); // "Uncategorized".

/* 5. Reading, discussion and SEO settings. */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );
update_option( 'page_for_posts', $ids['journal'] );
update_option( 'blog_public', 1 );

$titles = get_option( 'wpseo_titles', array() );
$titles['separator']                 = 'sc-pipe';
$titles['disable-author']            = true;  // No author archives: thin content and leaks usernames.
$titles['disable-date']              = true;
$titles['disable-attachment']        = true;
$titles['company_or_person']         = 'company';
$titles['company_name']              = 'Hilom Studio';
$titles['website_name']              = 'Hilom Studio';
update_option( 'wpseo_titles', $titles );
$wpseo = get_option( 'wpseo', array() );
$wpseo['should_redirect_after_install_free'] = false;
$wpseo['show_onboarding_notice']             = false;
update_option( 'wpseo', $wpseo );

/* 6. Simply Static: export to the mounted folder as a relative-URL static site. */
$ss = get_option( 'simply-static', array() );
$ss['delivery_method']       = 'local';
$ss['local_dir']             = '/static-export/';
$ss['clear_directory_before_export'] = true;
$ss['destination_url_type']  = 'absolute'; // Placeholder host; scripts/build-static.mjs swaps in the real one.
$ss['destination_scheme']    = 'https://';
$ss['destination_host']      = 'hilom-static.invalid';
$ss['urls_to_exclude']       = home_url( '/author/' );
$ss['additional_urls']       = implode( "\n", array( home_url( '/sitemap_index.xml' ), home_url( '/page-sitemap.xml' ), home_url( '/post-sitemap.xml' ), home_url( '/category-sitemap.xml' ), home_url( '/robots.txt' ) ) );
$ss['additional_files']      = get_stylesheet_directory() . '/assets/';
update_option( 'simply-static', $ss );

// Open on the site, not on the honeypot plugin's welcome screen.
delete_transient( 'fs_plugin_contact-form-7-honeypot_activated' );

flush_rewrite_rules();
echo "Hilom setup done\n";
