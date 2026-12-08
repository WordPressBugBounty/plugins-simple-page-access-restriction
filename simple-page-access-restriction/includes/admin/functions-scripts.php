<?php
/**
 * Admin - Functions - Scripts.
 *
 * @package Simple_Page_Access_Restriction
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the scripts.
 *
 * @since 1.0.26
 * @return void
 */
function ps_simple_par_admin_register_scripts() {
	// Set the js url.
	$js_url = SIMPLE_PAGE_ACCESS_RESTRICTION_URL . 'assets/js/';

	// Set the suffix.
	$suffix = '.min';
	if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
		$suffix = '';
	}

	// Register the admin scripts.
	wp_register_script( 'ps-simple-par-admin-list-table', "{$js_url}admin/list-table{$suffix}.js", array( 'jquery-core' ), SIMPLE_PAGE_ACCESS_RESTRICTION_VER, true );
	wp_register_script( 'ps-simple-par-admin-review', "{$js_url}admin/review{$suffix}.js", array( 'jquery-core' ), SIMPLE_PAGE_ACCESS_RESTRICTION_VER, true );
	wp_register_script( 'ps-simple-par-admin-settings', "{$js_url}admin/settings{$suffix}.js", array( 'jquery-core' ), SIMPLE_PAGE_ACCESS_RESTRICTION_VER, true );

	// Allow developers to use this.
	do_action( 'ps_simple_par_admin_register_scripts' );
}
add_action( 'admin_enqueue_scripts', 'ps_simple_par_admin_register_scripts' );

/**
 * Enqueue a script.
 *
 * @since 1.0.26
 * @param string $script_key The script key.
 * @return void
 */
function ps_simple_par_admin_enqueue_script( $script_key ) {
	// Check the script key.
	if ( 'review' === $script_key ) {
		// Set the script handle.
		$script_handle = 'ps-simple-par-admin-review';

		// Check if the script is not enqueued.
		if ( ! wp_script_is( $script_handle, 'enqueued' ) ) {
			// Enqueue the script.
			wp_enqueue_script( $script_handle );
		}
	} elseif ( 'list-table' === $script_key ) {
		// Set the script handle.
		$script_handle = 'ps-simple-par-admin-list-table';

		// Check if the script is not enqueued.
		if ( ! wp_script_is( $script_handle, 'enqueued' ) ) {
			// Enqueue the script.
			wp_enqueue_script( $script_handle );
		}
	} elseif ( 'settings' === $script_key ) {
		// Set the script handle.
		$script_handle = 'ps-simple-par-admin-settings';

		// Check if the script is not enqueued.
		if ( ! wp_script_is( $script_handle, 'enqueued' ) ) {
			// Enqueue the script.
			wp_enqueue_script( $script_handle );
		}
	}

	// Allow developers to use this.
	do_action( 'ps_simple_par_admin_enqueue_script', $script_key );
}

/**
 * Enqueue the scripts.
 *
 * @since 1.0.26
 * @return void
 */
function ps_simple_par_admin_enqueue_scripts() {
	// Check the current page.
	if ( ps_simple_par_admin_is_page( 'restrictable-list-table' ) ) {
		// Enqueue the list table script.
		ps_simple_par_admin_enqueue_script( 'list-table' );
	} elseif ( ps_simple_par_admin_is_page( 'settings' ) ) {
		// Enqueue the settings script.
		ps_simple_par_admin_enqueue_script( 'settings' );
	}

	// Enqueue the review notice script only when the notice will be shown.
	$admin_instance = Simple_Page_Access_Restriction::get_admin_instance();
	if ( $admin_instance && $admin_instance->should_show_review_notice() ) {
		ps_simple_par_admin_enqueue_script( 'review' );
	}

	// Allow developers to use this.
	do_action( 'ps_simple_par_admin_enqueue_scripts' );
}
add_action( 'admin_enqueue_scripts', 'ps_simple_par_admin_enqueue_scripts', 20 );
