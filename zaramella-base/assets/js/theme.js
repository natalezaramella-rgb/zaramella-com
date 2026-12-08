/* Zaramella Base — animazioni di presentazione (comparsa allo scorrimento). */
(function () {
	'use strict';
	document.documentElement.classList.add( 'zb-js' );
	document.addEventListener( 'DOMContentLoaded', function () {
		/* ---------- Reveal on scroll ---------- */
		var revealEls = document.querySelectorAll( '.reveal' );
		if ( 'IntersectionObserver' in window ) {
			var io = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			}, { threshold: 0.15 } );
			revealEls.forEach( function ( el ) { io.observe( el ); } );
		} else {
			revealEls.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
		}

	} );
})();


/* ============================================================
   WMS-Android — spotlight: illumina il capitolo al centro
   ============================================================ */
document.addEventListener( 'DOMContentLoaded', function () {
	var feats = document.querySelectorAll('.wms-feat');
	if ( ! feats.length ) { return; }

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if ( ! ('IntersectionObserver' in window) || reduce ) { return; }

	document.documentElement.classList.add('wms-lit-ready');

	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			entry.target.classList.toggle( 'is-lit', entry.isIntersecting );
		} );
	}, { rootMargin: '-42% 0px -42% 0px', threshold: 0 } );

	Array.prototype.forEach.call( feats, function ( el ) { io.observe( el ); } );
} );


/* ============================================================
   Pagine prodotto (.zp) — comparsa allo scorrimento
   Aggiunto l'08/12/2026 23:05 (v1.4.0): e' lo stesso script che le
   pagine prodotto pubblicate fino alla 1.3.3 hanno al proprio interno.
   Stili in style.css (.zp-js .zp-rv).
   ============================================================ */
document.addEventListener( 'DOMContentLoaded', function () {
	var roots = document.querySelectorAll('.zp');
	if ( ! roots.length || ! ('IntersectionObserver' in window) ) { return; }

	Array.prototype.forEach.call( roots, function ( el ) { el.classList.add('zp-js'); } );

	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add('is-in');
				io.unobserve( entry.target );
			}
		} );
	}, { threshold: 0.12 } );

	Array.prototype.forEach.call( document.querySelectorAll('.zp-rv'), function ( el ) { io.observe( el ); } );
} );
