/* Boje Ambrose theme: menu drawer, search, quick view, outfit gallery and zoom. */
( function () {
	/* Gentle fade-in for story sections as they scroll into view. */
	if ( 'IntersectionObserver' in window ) {
		document.documentElement.classList.add( 'js' );
		var io = new IntersectionObserver( function ( es ) {
			es.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'in' ); io.unobserve( e.target ); } } );
		}, { rootMargin: '0px 0px -8% 0px' } );
		var watch = function () { document.querySelectorAll( '.reveal' ).forEach( function ( el ) { io.observe( el ); } ); };
		if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', watch ); } else { watch(); }
	}
	var $ = function ( s, r ) { return ( r || document ).querySelector( s ); };
	var layer = $( '#layer' );
	var lastFocus = null;

	function openEl( el ) {
		lastFocus = document.activeElement;
		el.hidden = false;
		var f = el.querySelector( 'input, a, button' );
		if ( f ) { f.focus(); }
	}
	function closeAll() {
		[ '#drawer', '#searchLayer' ].forEach( function ( s ) { var e = $( s ); if ( e ) { e.hidden = true; } } );
		if ( layer ) { layer.innerHTML = ''; }
		var mb = $( '#menuBtn' );
		if ( mb ) { mb.setAttribute( 'aria-expanded', 'false' ); }
		if ( lastFocus ) { lastFocus.focus(); lastFocus = null; }
	}
	function modal( html, wide ) {
		lastFocus = document.activeElement;
		layer.innerHTML = '<div class="overlay" data-close><div class="modal" role="dialog"' + ( wide ? ' style="max-width:min(900px,96vw)"' : '' ) + '><button class="x" data-close aria-label="Close">×</button>' + html + '</div></div>';
		$( '.x', layer ).focus();
	}

	var mb = $( '#menuBtn' );
	if ( mb ) { mb.addEventListener( 'click', function () { mb.setAttribute( 'aria-expanded', 'true' ); openEl( $( '#drawer' ) ); } ); }
	var sb = $( '#searchBtn' );
	if ( sb ) { sb.addEventListener( 'click', function () { openEl( $( '#searchLayer' ) ); } ); }

	document.addEventListener( 'click', function ( e ) {
		var q = e.target.closest( '[data-qv]' );
		if ( q ) {
			var tpl = q.closest( '.card' ).querySelector( '.qv-tpl' );
			if ( tpl ) { modal( tpl.innerHTML ); }
			return;
		}
		var c = e.target.closest( '[data-close]' );
		if ( c && ( e.target === c || e.target.closest( '.x' ) ) ) { closeAll(); }
	} );
	document.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' ) { closeAll(); } } );

	/* Outfit gallery */
	var gi = $( '#gi' ), gm = $( '#gm' ), gt = $( '#gt' );
	function show( i ) {
		if ( ! gt ) { return; }
		var b = gt.querySelectorAll( '[data-th]' )[ i ];
		if ( ! b || ! gi ) { return; }
		gi.src = b.dataset.src;
		gi.dataset.full = b.dataset.full;
		Array.prototype.forEach.call( gt.children, function ( x ) { x.classList.toggle( 'on', x === b ); } );
	}
	if ( gt ) {
		gt.addEventListener( 'click', function ( e ) { var b = e.target.closest( '[data-th]' ); if ( b ) { show( +b.dataset.th ); } } );
	}
	if ( gm && gi ) {
		gm.addEventListener( 'click', function () {
			modal( '<img src="' + ( gi.dataset.full || gi.src ) + '" alt="' + gi.alt.replace( /"/g, '&quot;' ) + '" style="width:100%">', true );
		} );
	}
	document.addEventListener( 'boje:version', function ( e ) { show( e.detail.img || 0 ); } );
} )();
