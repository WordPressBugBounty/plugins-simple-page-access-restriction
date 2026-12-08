;( function( $, window, undefined ) {

	$( function() {

		$( '#simple-par-settings-tabs-header a' ).on( 'click', function( e ) {
			e.preventDefault();
			if ( $( this ).hasClass( 'simple-par-tab-active' ) ) {
				return;
			}

			$( this )
				.addClass( 'simple-par-tab-active' )
				.siblings( 'a' )
					.removeClass( 'simple-par-tab-active' );

			$( $( this ).attr( 'href' ) )
				.addClass( 'simple-par-tab-active' )
				.siblings( '.simple-par-tab-content' )
					.removeClass( 'simple-par-tab-active' );
		} );

		$( '.simple-par-redirect-type-choices input' ).on( 'change', function() {
			if ( 'page' === $( '.simple-par-redirect-type-choices input:checked' ).attr( 'value' ) ) {
				$( 'tr[data-simple-par-redirect-type="page"]' ).show();
				$( 'tr[data-simple-par-redirect-type="url"]' ).hide();
			} else {
				$( 'tr[data-simple-par-redirect-type="url"]' ).show();
				$( 'tr[data-simple-par-redirect-type="page"]' ).hide();
			}
		} );
	} );

}( jQuery, window ) );
