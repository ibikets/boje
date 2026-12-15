/* Boje Fit: live price, weight and checks on the outfit page. The server repeats every check when the outfit is added to the bag. */
( function () {
	var form = document.querySelector( 'form.boje-fit' );
	if ( ! form ) {
		return;
	}
	var D = JSON.parse( form.getAttribute( 'data-boje' ) );
	var cfg = D.cfg;
	var $ = function ( s, r ) { return ( r || form ).querySelector( s ); };
	var $$ = function ( s, r ) { return Array.prototype.slice.call( ( r || form ).querySelectorAll( s ) ); };
	var money = function ( n ) { return ( n < 0 ? '−' : '' ) + D.cur + Math.round( Math.abs( n ) ).toLocaleString( 'en-US' ); };
	var kg = function ( n ) { return ( Math.round( n * 100 ) / 100 ).toFixed( 2 ) + ' kg'; };
	var S = { v: 0, u: 'cm', q: 1, it: cfg.items.map( function () { return { mode: 'std', size: '', m: {} }; } ), ex: [] };
	var def = cfg.sizes.indexOf( 'M' ) >= 0 ? 'M' : cfg.sizes[ Math.min( 2, cfg.sizes.length - 1 ) ];
	S.it.forEach( function ( s ) { s.size = def; } );

	function range( k ) {
		var r = D.ranges[ k ];
		return S.u === 'cm' ? [ r[ 1 ], r[ 2 ] ] : [ Math.round( r[ 1 ] / 2.54 * 10 ) / 10, Math.round( r[ 2 ] / 2.54 * 10 ) / 10 ];
	}

	function calc() {
		var v = cfg.versions[ S.v ], rows = [], tot = 0, w = 0, ok = true, fees = 0;
		cfg.items.forEach( function ( it, i ) {
			var s = S.it[ i ], ms = D.kinds[ it.k ] || [];
			var cus = s.mode === 'cus' && ms.length;
			rows.push( [ it.n + ( ms.length ? ( cus ? ' (custom size)' : ' (size ' + s.size + ')' ) : '' ), money( it.p ) ] );
			tot += it.p; w += it.w;
			if ( cus ) {
				fees += D.fee;
				ms.forEach( function ( k ) {
					var val = parseFloat( String( s.m[ k ] || '' ).replace( ',', '.' ) ), r = range( k );
					if ( ! ( val >= r[ 0 ] && val <= r[ 1 ] ) ) { ok = false; }
				} );
			}
		} );
		if ( v.a ) { rows.push( [ 'Version: ' + v.n, ( v.a > 0 ? '+' : '' ) + money( v.a ) ] ); tot += v.a; }
		w += v.w;
		if ( fees ) { rows.push( [ 'Custom-size fee', '+' + money( fees ) ] ); tot += fees; }
		cfg.extras.forEach( function ( e, i ) {
			if ( S.ex.indexOf( i ) >= 0 ) { rows.push( [ 'Extra: ' + e.n, '+' + money( e.p ) ] ); tot += e.p; w += e.w; }
		} );
		return { rows: rows, unit: tot, w: Math.max( 0, w ), ok: ok };
	}

	function esc( t ) { var d = document.createElement( 'div' ); d.textContent = t; return d.innerHTML; }

	function refresh() {
		var c = calc();
		$( 'input[name="boje[v]"]' ).value = S.v;
		$( 'input[name="boje[u]"]' ).value = S.u;
		$( 'input[name="quantity"]' ).value = S.q;
		$( '.bk tbody' ).innerHTML = c.rows.map( function ( r ) { return '<tr><td>' + esc( r[ 0 ] ) + '</td><td>' + esc( r[ 1 ] ) + '</td></tr>'; } ).join( '' ) +
			'<tr><td>Quantity</td><td>× ' + S.q + '</td></tr><tr class="tot"><td>Total</td><td>' + money( c.unit * S.q ) + '</td></tr>';
		$( '.wt' ).textContent = 'Shipping weight: ' + kg( c.w * S.q ) + ( S.q > 1 ? ' (' + kg( c.w ) + ' each)' : '' );
		var pt = document.querySelector( '.boje-live-price' );
		if ( pt ) { pt.textContent = money( c.unit * S.q ); }
		$$( '[data-v]' ).forEach( function ( b ) { b.classList.toggle( 'on', +b.dataset.v === S.v ); b.setAttribute( 'aria-checked', +b.dataset.v === S.v ); } );
		$$( '.item' ).forEach( function ( el ) {
			var i = +el.dataset.i, s = S.it[ i ];
			$( 'input[name$="[mode]"]', el ).value = s.mode;
			$( 'input[name$="[size]"]', el ).value = s.size;
			$$( '[data-mode]', el ).forEach( function ( b ) { b.classList.toggle( 'on', b.dataset.mode === s.mode ); } );
			var std = $( '.std', el ), cus = $( '.cus', el );
			if ( std ) { std.hidden = s.mode !== 'std'; }
			if ( cus ) { cus.hidden = s.mode !== 'cus'; }
			$$( '[data-sz]', el ).forEach( function ( b ) { b.classList.toggle( 'on', b.dataset.sz === s.size ); } );
			$$( '[data-u]', el ).forEach( function ( b ) { b.classList.toggle( 'on', b.dataset.u === S.u ); } );
			$$( '[data-m]', el ).forEach( function ( inp ) {
				var k = inp.dataset.m, r = range( k ), raw = s.m[ k ], val = parseFloat( String( raw || '' ).replace( ',', '.' ) );
				inp.placeholder = r[ 0 ] + ' to ' + r[ 1 ];
				inp.disabled = s.mode !== 'cus';
				inp.classList.toggle( 'bad', raw !== undefined && raw !== '' && ! ( val >= r[ 0 ] && val <= r[ 1 ] ) );
			} );
		} );
		var btn = $( '.single_add_to_cart_button' );
		btn.disabled = ! c.ok;
		$( '.err' ).textContent = c.ok ? '' : 'Enter every custom measurement within the range shown, or switch that item to a standard size.';
		var v = cfg.versions[ S.v ];
		if ( S.lastV !== S.v ) {
			S.lastV = S.v;
			document.dispatchEvent( new CustomEvent( 'boje:version', { detail: { img: v.img } } ) );
		}
	}

	form.addEventListener( 'click', function ( e ) {
		var t = e.target.closest( 'button' );
		if ( ! t || t.type === 'submit' ) { return; }
		e.preventDefault();
		var d = t.dataset, item = t.closest( '.item' );
		if ( d.v !== undefined ) { S.v = +d.v; }
		else if ( d.mode ) { S.it[ +item.dataset.i ].mode = d.mode; }
		else if ( d.sz ) { S.it[ +item.dataset.i ].size = d.sz; }
		else if ( d.u && d.u !== S.u ) {
			var f = d.u === 'in' ? 1 / 2.54 : 2.54;
			S.it.forEach( function ( s ) { Object.keys( s.m ).forEach( function ( k ) { var n = parseFloat( s.m[ k ] ); if ( ! isNaN( n ) ) { s.m[ k ] = String( Math.round( n * f * 10 ) / 10 ); } } ); } );
			$$( '[data-m]' ).forEach( function ( inp ) { inp.value = S.it[ +inp.closest( '.item' ).dataset.i ].m[ inp.dataset.m ] || ''; } );
			S.u = d.u;
		}
		else if ( d.q ) { S.q = Math.max( 1, Math.min( 10, S.q + ( +d.q ) ) ); }
		refresh();
	} );
	form.addEventListener( 'input', function ( e ) {
		var t = e.target;
		if ( t.dataset.m ) { S.it[ +t.closest( '.item' ).dataset.i ].m[ t.dataset.m ] = t.value; refresh(); }
	} );
	form.addEventListener( 'change', function ( e ) {
		var t = e.target;
		if ( t.dataset.ex !== undefined ) {
			var i = +t.dataset.ex;
			S.ex = S.ex.filter( function ( x ) { return x !== i; } );
			if ( t.checked ) { S.ex.push( i ); }
			refresh();
		}
	} );
	form.addEventListener( 'submit', function ( e ) {
		if ( ! calc().ok ) { e.preventDefault(); refresh(); }
	} );
	refresh();
} )();
