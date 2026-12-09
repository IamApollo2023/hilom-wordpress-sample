<?php
/**
 * Hilom theme setup: styles, block styles and pattern category.
 *
 * Layout and content live in templates/ and patterns/ so the owner can edit
 * everything in the Site Editor; this file only wires the pieces together.
 *
 * @package Hilom
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'hilom', get_stylesheet_directory_uri() . '/assets/css/hilom.css', array(), $ver );
		wp_enqueue_script(
			'hilom-develop',
			get_stylesheet_directory_uri() . '/assets/js/develop.js',
			array(),
			$ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'assets/css/hilom.css' );
	}
);

/* Preload the display face so the headline doesn't shift on first paint. */
add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_stylesheet_directory_uri() . '/assets/fonts/bricolage.woff2' )
		);
		/* Set the "develop" start state before first paint so prints don't flash. */
		echo "<script>if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('js-develop')</script>\n";
	},
	1
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'hilom', array( 'label' => __( 'Hilom Studio', 'hilom' ) ) );

		/* Block styles the owner can pick from the editor's Styles panel. */
		register_block_style(
			'core/group',
			array(
				'name'  => 'specimen-label',
				'label' => __( 'Rounded card', 'hilom' ),
			)
		);
		register_block_style(
			'core/image',
			array(
				'name'  => 'print',
				'label' => __( 'Plant print', 'hilom' ),
			)
		);
		register_block_style(
			'core/list',
			array(
				'name'  => 'ruled',
				'label' => __( 'Ruled', 'hilom' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'field-label',
				'label' => __( 'Field label', 'hilom' ),
			)
		);
	}
);

/* Hide core's generic remote patterns so the inserter leads with Hilom's own. */
add_action(
	'init',
	static function () {
		remove_theme_support( 'core-block-patterns' );
	},
	9
);

/* Ship only what a page needs: no emoji script, and form files only on the booking page. */
add_action(
	'init',
	static function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	}
);
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_page( 'book' ) ) {
			add_filter( 'wpcf7_load_js', '__return_false' );
			add_filter( 'wpcf7_load_css', '__return_false' );
		}
	},
	1
);

/* Browser-tab icon. */
add_action(
	'wp_head',
	static function () {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/assets/img/icon.svg' ) );
	}
);
