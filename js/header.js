/**
 * header.js — dodaje sjenu headeru kad korisnik skrola stranicu.
 *
 * Kad se stranica pomakne više od 10px, headeru se doda klasa
 * .is-scrolled (stil je u style.css).
 */
( function () {
	const header = document.getElementById( 'site-header' );

	if ( ! header ) {
		return;
	}

	const onScroll = function () {
		header.classList.toggle( 'is-scrolled', window.scrollY > 10 );
	};

	onScroll();
	window.addEventListener( 'scroll', onScroll, { passive: true } );
}() );
