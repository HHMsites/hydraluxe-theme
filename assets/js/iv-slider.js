/**
 * HydraLuxe IV menu slider (homepage, theme 0.6.0).
 * The cards are normal blocks in a scrolling row, so they work and swipe without this script.
 * This adds: previous / next arrows and a "1 / 13" counter; gentle autoplay one card at a time
 * once the row is on screen. Autoplay pauses off screen, on hover or keyboard focus, stops for good when the
 * visitor swipes or uses the arrows, pauses while the tab is hidden, and never runs with reduced motion.
 */
( function () {
	'use strict';

	var GAP_FALLBACK = 18;
	var DELAY = 3500;
	var START_AFTER = 1500;

	function icon( d ) {
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' + d + '" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';
	}

	function setup( slider ) {
		var track = slider.querySelector( '.hl-iv-track' );
		if ( ! track || ! track.children.length ) {
			return;
		}
		var total = track.children.length;
		var label = slider.querySelector( '.hl-iv-slider-label' );

		track.setAttribute( 'tabindex', '0' );
		track.setAttribute( 'role', 'region' );
		track.setAttribute( 'aria-label', ( label ? label.textContent.trim() : 'IV menu' ) + ', scroll for more' );

		var controls = document.createElement( 'div' );
		controls.className = 'hl-iv-controls';
		controls.innerHTML =
			'<p class="hl-iv-count" aria-live="polite"><span class="hl-iv-count-now">1</span> / ' + total + '</p>' +
			'<button type="button" class="hl-iv-prev" aria-label="Previous">' + icon( 'm15 6-6 6 6 6' ) + '</button>' +
			'<button type="button" class="hl-iv-next" aria-label="Next">' + icon( 'm9 6 6 6-6 6' ) + '</button>';
		if ( label && label.nextSibling ) {
			slider.insertBefore( controls, label.nextSibling );
		} else {
			slider.insertBefore( controls, track );
		}
		slider.classList.add( 'has-controls' );

		var prev = controls.querySelector( '.hl-iv-prev' );
		var next = controls.querySelector( '.hl-iv-next' );
		var now = controls.querySelector( '.hl-iv-count-now' );

		function step() {
			var first = track.children[ 0 ].getBoundingClientRect().width;
			var gap = parseFloat( getComputedStyle( track ).columnGap ) || GAP_FALLBACK;
			return first + gap;
		}
		function perView() {
			return Math.max( 1, Math.floor( ( track.clientWidth + GAP_FALLBACK ) / step() ) );
		}
		function atEnd() {
			return track.scrollLeft > track.scrollWidth - track.clientWidth - 4;
		}
		function update() {
			now.textContent = Math.min( total, Math.round( track.scrollLeft / step() ) + 1 );
			prev.disabled = track.scrollLeft < 4;
			next.disabled = atEnd();
		}

		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var stopped = reduce;
		var paused = false;
		var visible = false;
		var timer = null;

		function stop() {
			stopped = true;
			clearInterval( timer );
		}
		function tick() {
			if ( stopped || paused || ! visible || document.hidden ) {
				return;
			}
			if ( atEnd() ) {
				track.scrollTo( { left: 0 } );
			} else {
				track.scrollBy( { left: step() } );
			}
		}

		prev.addEventListener( 'click', function () {
			stop();
			track.scrollBy( { left: -step() * perView() } );
		} );
		next.addEventListener( 'click', function () {
			stop();
			track.scrollBy( { left: step() * perView() } );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		track.addEventListener( 'pointerdown', stop );
		track.addEventListener( 'touchstart', stop, { passive: true } );
		track.addEventListener( 'wheel', function ( e ) {
			if ( Math.abs( e.deltaX ) > Math.abs( e.deltaY ) ) {
				stop();
			}
		}, { passive: true } );
		slider.addEventListener( 'mouseenter', function () { paused = true; } );
		slider.addEventListener( 'mouseleave', function () { paused = false; } );
		slider.addEventListener( 'focusin', function () { paused = true; } );
		slider.addEventListener( 'focusout', function () { paused = false; } );
		update();

		if ( stopped || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var seen = false;
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				visible = entry.isIntersecting;
				if ( entry.isIntersecting && ! seen ) {
					seen = true;
					setTimeout( function () {
						if ( ! stopped ) {
							timer = setInterval( tick, DELAY );
						}
					}, START_AFTER );
				}
			} );
		}, { threshold: 0.5 } );
		io.observe( track );
	}

	function init() {
		document.querySelectorAll( '.hl-iv-slider' ).forEach( setup );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
