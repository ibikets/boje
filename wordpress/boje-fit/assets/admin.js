( function () {
	document.addEventListener( 'click', function ( e ) {
		var add = e.target.closest( '.boje-add' );
		if ( add ) {
			e.preventDefault();
			var tpl = add.previousElementSibling;
			var table = tpl.previousElementSibling;
			table.querySelector( 'tbody' ).appendChild( tpl.content.cloneNode( true ) );
			return;
		}
		var del = e.target.closest( '.boje-del' );
		if ( del ) {
			e.preventDefault();
			del.closest( 'tr' ).remove();
		}
	} );
} )();
