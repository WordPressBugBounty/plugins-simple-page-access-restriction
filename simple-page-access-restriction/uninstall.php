<?php
/**
 * Uninstall Simple Page Access Restriction.
 *
 * Deletes all the plugin data when the user opted in to remove data on uninstall.
 *
 * @package    Simple_Page_Access_Restriction
 * @subpackage Uninstall
 * @copyright  All rights reserved Copyright (c) 2022, Plugins & Snippets
 * @author     Plugins & Snippets
 * @since      1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove all plugin options and post metadata on uninstall.
 *
 * @since 1.0.0
 * @return void
 */
function ps_simple_par_uninstall() {
	$ps_simple_par_settings = get_option( 'ps_simple_par_settings', array() );

	if ( is_array( $ps_simple_par_settings ) && isset( $ps_simple_par_settings['remove_data'] ) && 1 === intval( $ps_simple_par_settings['remove_data'] ) ) {
		// Delete the option records from this plugin.
		delete_option( 'ps_simple_par_settings' );
		delete_option( 'ps_simple_par_review_time' );
		delete_option( 'ps_simple_par_dismiss_review_notice' );
		delete_option( 'ps_simple_par_subscription_shown' );

		// Delete the post meta records from this plugin.
		delete_metadata( 'post', 0, 'page_access_restricted', '', true );
	}
}

ps_simple_par_uninstall();
