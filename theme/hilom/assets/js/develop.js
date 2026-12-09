/**
 * "Develop" each plant print once as it scrolls into view, like a print left in the sun.
 * Without JS (or with reduced motion) prints simply show at full strength.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	var prints = document.querySelectorAll( '.is-style-print, .hilom-specimen' );
	if ( ! prints.length ) {
		return;
	}
	document.documentElement.classList.add( 'js-develop' );
	var io = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-developed' );
					io.unobserve( entry.target );
				}
			} );
		},
		{ threshold: 0.25 }
	);
	prints.forEach( function ( el ) {
		io.observe( el );
	} );
} )();
