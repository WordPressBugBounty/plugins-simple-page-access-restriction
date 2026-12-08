;( function( $ ) {
	/**
	 * Send AJAX request to persist review notice dismissal.
	 *
	 * @param {jQuery} $notice The notice element.
	 */
	function dismissReviewNotice( $notice ) {
		var nonce = $notice.data( 'nonce' ) || '';

		$.post( ajaxurl, {
			action: 'ps_simple_par_review_notice',
			nonce: nonce
		} );
	}

	// Dismiss when clicking the standard WordPress dismiss button.
	$( document ).on( 'click', '#simple-page-access-restriction-review .notice-dismiss', function() {
		dismissReviewNotice( $( '#simple-page-access-restriction-review' ) );
	} );

	// Dismiss and hide when clicking the Post Review button.
	$( document ).on( 'click', '#simple-page-access-restriction-review .ps-simple-par-review-link', function() {
		var $notice = $( '#simple-page-access-restriction-review' );
		dismissReviewNotice( $notice );
		$notice.fadeOut();
	} );
}( jQuery ) );
