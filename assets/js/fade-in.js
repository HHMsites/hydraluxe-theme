/**
 * C4 (E2) calm fade-in: blocks fade up as they scroll into view. Never the hero.
 * Content is only hidden after this script runs, so it always shows if the script fails.
 * Skipped entirely with reduced motion. Each block stops being watched once shown.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	var items = document.querySelectorAll( '.hl-fade, .hl-stagger > *' );
	if ( ! items.length ) {
		return;
	}
	var observer = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-in' );
				observer.unobserve( entry.target );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px' } );
	document.documentElement.classList.add( 'hl-js-fade' );
	items.forEach( function ( el ) {
		el.classList.add( 'hl-fade-item' );
		if ( el.parentElement && el.parentElement.classList.contains( 'hl-stagger' ) ) {
			var index = Array.prototype.indexOf.call( el.parentElement.children, el );
			el.style.transitionDelay = ( index * 120 ) + 'ms';
		}
		observer.observe( el );
	} );
} )();
