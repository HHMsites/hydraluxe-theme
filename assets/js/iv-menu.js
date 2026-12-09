/**
 * M1 responsive IV menu: one set of Details blocks (class hl-ivc).
 * Desktop (1025px and wider): every card open and not a control (no click, not in the tab order).
 * Tablet and phone: all rows start closed; opening one closes the others (shared name="iv-menu").
 * Crossing the breakpoint resets the state for that screen size. Without this script every row still opens and closes normally.
 */
( function () {
	var cards = document.querySelectorAll( 'details.hl-ivc' );
	if ( ! cards.length || ! window.matchMedia ) {
		return;
	}
	var desktop = window.matchMedia( '(min-width: 1025px)' );

	function adapt() {
		Array.prototype.forEach.call( cards, function ( card ) {
			var summary = card.querySelector( 'summary' );
			card.removeAttribute( 'name' );
			card.open = desktop.matches;
			if ( desktop.matches ) {
				summary.setAttribute( 'tabindex', '-1' );
				summary.setAttribute( 'aria-disabled', 'true' );
			} else {
				summary.removeAttribute( 'tabindex' );
				summary.removeAttribute( 'aria-disabled' );
				card.setAttribute( 'name', 'iv-menu' );
			}
		} );
	}

	adapt();
	if ( desktop.addEventListener ) {
		desktop.addEventListener( 'change', adapt );
	} else if ( desktop.addListener ) {
		desktop.addListener( adapt );
	}
	Array.prototype.forEach.call( cards, function ( card ) {
		card.querySelector( 'summary' ).addEventListener( 'click', function ( event ) {
			if ( desktop.matches ) {
				event.preventDefault();
			}
		} );
	} );
} )();
