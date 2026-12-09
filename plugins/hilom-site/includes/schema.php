<?php
/**
 * JSON-LD structured data: LocalBusiness on every page, a Service catalogue
 * on the Services page and FAQPage on the FAQ page.
 *
 * The FAQ schema is read from the FAQ page's own Details blocks, so when the
 * owner edits a question in the block editor the structured data follows.
 *
 * @package HilomSite
 */

defined( 'ABSPATH' ) || exit;

/** Business facts. Fictional studio; the address is a real town, no real business. */
function hilom_business() {
	return array(
		'name'        => 'Hilom Studio',
		'description' => 'Traditional Filipino hilot massage, yoga, breathwork, sound baths and herbal tea consults in San Juan, La Union. Fictional sample business.',
		'email'       => 'hello@hilom.example',
		'street'      => 'Urbiztondo Beach Road',
		'locality'    => 'San Juan',
		'region'      => 'La Union',
		'postal'      => '2514',
		'country'     => 'PH',
		'lat'         => 16.6735,
		'lng'         => 120.3317,
		'price_range' => '₱₱',
		'hours'       => array(
			array( array( 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ), '07:00', '19:00' ),
		),
	);
}

/** Services, in menu order. Mirrors the Services page copy. */
function hilom_services() {
	return array(
		array( 'Hilot massage', 'Full-body traditional Filipino hilot with warm coconut oil, 90 minutes.', 'PT90M' ),
		array( 'Surf recovery hilot', 'Focused hilot for shoulders, back and hips after a session in the water, 60 minutes.', 'PT60M' ),
		array( 'Morning yoga', 'Slow-flow group class on the garden deck, all levels, 60 minutes.', 'PT60M' ),
		array( 'Breathwork', 'Guided breathing practice in a small group, 45 minutes.', 'PT45M' ),
		array( 'Sound bath', 'Evening rest with gongs and singing bowls, 60 minutes.', 'PT60M' ),
		array( 'Herbal tea consult', 'A conversation and tasting of Philippine herbal teas such as salabat and tanglad, 30 minutes. Not medical advice.', 'PT30M' ),
	);
}

function hilom_local_business_node() {
	$b     = hilom_business();
	$hours = array();
	foreach ( $b['hours'] as $h ) {
		$hours[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $h[0],
			'opens'     => $h[1],
			'closes'    => $h[2],
		);
	}
	return array(
		'@type'                     => array( 'HealthAndBeautyBusiness', 'LocalBusiness' ),
		'@id'                       => home_url( '/#business' ),
		'name'                      => $b['name'],
		'description'               => $b['description'],
		'url'                       => home_url( '/' ),
		'email'                     => $b['email'],
		'priceRange'                => $b['price_range'],
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $b['street'],
			'addressLocality' => $b['locality'],
			'addressRegion'   => $b['region'],
			'postalCode'      => $b['postal'],
			'addressCountry'  => $b['country'],
		),
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => $b['lat'],
			'longitude' => $b['lng'],
		),
		'openingHoursSpecification' => $hours,
	);
}

function hilom_services_node() {
	$items = array();
	foreach ( hilom_services() as $i => $s ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'item'     => array(
				'@type'       => 'Service',
				'name'        => $s[0],
				'description' => $s[1],
				'serviceType' => $s[0],
				'provider'    => array( '@id' => home_url( '/#business' ) ),
				'areaServed'  => 'San Juan, La Union',
				'additionalProperty' => array(
					'@type' => 'PropertyValue',
					'name'  => 'duration',
					'value' => $s[2],
				),
			),
		);
	}
	return array(
		'@type'           => 'ItemList',
		'name'            => 'Hilom Studio services',
		'itemListElement' => $items,
	);
}

/**
 * Build FAQPage from the page's core/details blocks: the summary is the
 * question, the inner blocks are the answer.
 */
function hilom_faq_node( WP_Post $post ) {
	$questions = array();
	$walk      = static function ( $blocks ) use ( &$walk, &$questions ) {
		foreach ( $blocks as $block ) {
			if ( 'core/details' === $block['blockName'] ) {
				$q = isset( $block['attrs']['summary'] ) ? wp_strip_all_tags( $block['attrs']['summary'] ) : '';
				$a = trim( wp_strip_all_tags( implode( ' ', array_map( 'render_block', $block['innerBlocks'] ) ) ) );
				if ( $q && $a ) {
					$questions[] = array(
						'@type'          => 'Question',
						'name'           => $q,
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => preg_replace( '/\s+/', ' ', $a ),
						),
					);
				}
			}
			if ( ! empty( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( $post->post_content ) );
	return $questions ? array(
		'@type'      => 'FAQPage',
		'mainEntity' => $questions,
	) : null;
}

add_action(
	'wp_head',
	static function () {
		$graph = array( hilom_local_business_node() );

		if ( is_page( 'services' ) ) {
			$graph[] = hilom_services_node();
		}
		if ( is_page( 'faq' ) ) {
			$faq = hilom_faq_node( get_queried_object() );
			if ( $faq ) {
				$graph[] = $faq;
			}
		}

		printf(
			"<script type=\"application/ld+json\">%s</script>\n",
			wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => $graph,
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			)
		);
	},
	20
);
