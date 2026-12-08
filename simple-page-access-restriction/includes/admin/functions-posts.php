<?php
/**
 * Admin - Functions - Posts.
 *
 * @package Simple_Page_Access_Restriction
 */

use function PS_Simple_Page_Access_Restriction\Restrictions\is_post_restricted;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the inline edit form.
 *
 * @since 1.0.26
 * @param array $args The arguments.
 * @return void
 */
function ps_simple_par_admin_render_inline_edit( $args ) {
	?>
	<fieldset class="inline-edit-col ps-simple-par-inline-edit" id="ps-simple-par-<?php echo esc_attr( str_replace( '_', '-', $args['edit_action'] ) ); ?>" style="display: none;">
		<legend class="inline-edit-legend"><?php esc_html_e( 'Simple Page Access Restriction', 'simple-page-access-restriction' ); ?></legend>
		<div class="inline-edit-col ps-simple-par-fields">
			<input name="ps_simple_par_nonce_<?php echo esc_attr( $args['edit_action'] ); ?>" type="hidden" value="<?php echo esc_attr( wp_create_nonce( 'ps-simple-par-nonce' ) ); ?>">
			<input name="ps_simple_par_action" type="hidden" value="<?php echo esc_attr( str_replace( '_', '-', $args['edit_action'] ) ); ?>">
			<div class="ps-simple-par-field">
				<label class="alignleft ps-simple-par-label">
					<span><?php esc_html_e( 'Access Restriction', 'simple-page-access-restriction' ); ?></span>
					<br />
					<select name="ps_simple_par_fields[restricted]">
						<option value=""><?php printf( '&mdash; %s &mdash;', esc_html__( 'No Change', 'simple-page-access-restriction' ) ); ?></option>
						<option value="users"><?php esc_html_e( 'Logged-In Users Only', 'simple-page-access-restriction' ); ?></option>
						<option value="all"><?php esc_html_e( 'No Restrictions', 'simple-page-access-restriction' ); ?></option>
					</select>
				</label>
			</div>
		</div>
	</fieldset>
	<?php
}

/**
 * Render the bulk edit form.
 *
 * @since 1.0.26
 * @return void
 */
function ps_simple_par_admin_render_bulk_edit() {
	// Check the current page.
	if ( ! ps_simple_par_admin_is_page( 'restrictable-list-table' ) ) {
		return;
	}

	// Set the args.
	$args = array(
		'edit_action' => 'bulk_edit',
	);

	// Render the HTML.
	ps_simple_par_admin_render_inline_edit( $args );
}
add_action( 'admin_footer', 'ps_simple_par_admin_render_bulk_edit', 100 );

/**
 * Save the inline edit data.
 *
 * @since 1.0.26
 * @param array $args The arguments.
 * @return void
 */
function ps_simple_par_admin_save_inline_edit( $args ) {
	// Check the post id.
	if ( empty( $args['post_id'] ) ) {
		return;
	}

	// Get the post type.
	$post_type = get_post_type( $args['post_id'] );

	// Check the post type.
	if ( empty( $post_type ) ) {
		return;
	}

	// Get the settings.
	$settings = ps_simple_par_get_settings();

	// Get the post types.
	$post_types = $settings['post_types'];

	// Check the post type.
	if ( ! in_array( $post_type, $post_types, true ) ) {
		return;
	}

	// Check if the current user can't edit the post.
	if ( ! current_user_can( 'edit_post', $args['post_id'] ) ) {
		return;
	}

	// Check if WordPress is doing autosave.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// Set the meta key.
	$meta_key = 'page_access_restricted';

	// Check the restricted value.
	if ( 'users' === $args['restricted'] ) {
		// Update the meta key.
		update_post_meta( $args['post_id'], $meta_key, 1 );
	} else {
		// Delete the meta key.
		delete_post_meta( $args['post_id'], $meta_key );
	}
}

/**
 * Save the bulk edit data.
 *
 * @since 1.0.26
 * @param int $post_id The post id.
 * @return void
 */
function ps_simple_par_admin_save_bulk_edit( $post_id ) {
	// Check the action.
	if ( ! isset( $_GET['action'] ) || 'edit' !== $_GET['action'] ) {
		return;
	}

	// Set the nonce key.
	$nonce_key = 'ps_simple_par_nonce_bulk_edit';

	// Check if the nonce is not set.
	if ( ! isset( $_GET[ $nonce_key ] ) ) {
		return;
	}

	// Get the nonce.
	$nonce = sanitize_text_field( wp_unslash( $_GET[ $nonce_key ] ) );

	// Check if the nonce is invalid.
	if ( false === wp_verify_nonce( $nonce, 'ps-simple-par-nonce' ) ) {
		return;
	}

	// Check if the specific action is not defined.
	if ( ! isset( $_GET['ps_simple_par_action'] ) ) {
		return;
	}

	// Check if the specific action is not valid.
	if ( 'bulk-edit' !== $_GET['ps_simple_par_action'] ) {
		return;
	}

	// Check if the fields are not set.
	if ( ! isset( $_GET['ps_simple_par_fields'] ) ) {
		return;
	}

	// Get the fields.
	$fields = array();
	if ( is_array( $_GET['ps_simple_par_fields'] ) ) {
		$fields = map_deep( wp_unslash( $_GET['ps_simple_par_fields'] ), 'sanitize_text_field' );
	}

	// Get the restricted value.
	$restricted = '';
	if ( isset( $fields['restricted'] ) && in_array( $fields['restricted'], array( 'all', 'users' ), true ) ) {
		$restricted = $fields['restricted'];
	}

	// Check the restricted value.
	if ( empty( $restricted ) ) {
		return;
	}

	// Set the args.
	$args = array(
		'post_id'    => $post_id,
		'restricted' => $restricted,
	);

	// Save inline edit.
	ps_simple_par_admin_save_inline_edit( $args );
}
add_action( 'save_post', 'ps_simple_par_admin_save_bulk_edit' );

/**
 * Register the Access Restriction column hooks for all supported post types.
 *
 * @since 1.0.36
 * @return void
 */
function ps_simple_par_admin_register_post_columns() {
	// Get the settings.
	$settings   = ps_simple_par_get_settings();
	$post_types = $settings['post_types'];

	if ( empty( $post_types ) || ! is_array( $post_types ) ) {
		return;
	}

	foreach ( $post_types as $post_type ) {
		add_filter( "manage_{$post_type}_posts_columns", 'ps_simple_par_admin_add_restriction_column' );
		add_action( "manage_{$post_type}_posts_custom_column", 'ps_simple_par_admin_render_restriction_column', 10, 2 );
	}
}
add_action( 'admin_init', 'ps_simple_par_admin_register_post_columns' );

/**
 * Add the Access Restriction column to supported post type list tables.
 *
 * @since 1.0.36
 * @param array $columns Existing list table columns.
 * @return array
 */
function ps_simple_par_admin_add_restriction_column( $columns ) {
	$columns['ps_simple_par_restriction'] = __( 'Access Restriction', 'simple-page-access-restriction' );

	return $columns;
}

/**
 * Render the Access Restriction column value for a post row.
 *
 * @since 1.0.36
 * @param string $column  Column identifier.
 * @param int    $post_id The post ID.
 * @return void
 */
function ps_simple_par_admin_render_restriction_column( $column, $post_id ) {
	if ( 'ps_simple_par_restriction' !== $column ) {
		return;
	}

	if ( is_post_restricted( $post_id ) ) {
		echo '<span class="dashicons dashicons-lock" aria-hidden="true" style="vertical-align:text-bottom;font-size:16px;width:16px;height:16px;margin-right:3px;"></span>';
		echo '<strong>' . esc_html__( 'Logged-In Users Only', 'simple-page-access-restriction' ) . '</strong>';
	} else {
		echo esc_html__( 'Public', 'simple-page-access-restriction' );
	}
}

/**
 * Render the Access Restriction filter dropdown on supported post type list tables.
 *
 * @since 1.0.36
 * @param string $post_type The current post type slug.
 * @return void
 */
function ps_simple_par_admin_render_restriction_filter( $post_type ) {
	// Get the settings.
	$settings   = ps_simple_par_get_settings();
	$post_types = $settings['post_types'];

	if ( ! in_array( $post_type, $post_types, true ) ) {
		return;
	}

	// Read current filter selection.
	$selected = '';
	if ( isset( $_GET['ps_simple_par_filter'] ) ) {
		$selected = sanitize_text_field( wp_unslash( $_GET['ps_simple_par_filter'] ) );
	}
	?>
	<select name="ps_simple_par_filter">
		<option value=""><?php esc_html_e( 'All Access Levels', 'simple-page-access-restriction' ); ?></option>
		<option value="restricted" <?php selected( $selected, 'restricted' ); ?>><?php esc_html_e( 'Logged-In Users Only', 'simple-page-access-restriction' ); ?></option>
		<option value="public" <?php selected( $selected, 'public' ); ?>><?php esc_html_e( 'Public', 'simple-page-access-restriction' ); ?></option>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'ps_simple_par_admin_render_restriction_filter' );

/**
 * Filter supported post type list tables by Access Restriction status.
 *
 * @since 1.0.36
 * @param WP_Query $query The current WP_Query instance.
 * @return void
 */
function ps_simple_par_admin_filter_posts_by_restriction( $query ) {
	global $pagenow;

	// Run only on the main admin post list table query.
	if ( ! is_admin() || ! $query->is_main_query() || 'edit.php' !== $pagenow ) {
		return;
	}

	// Check whether the filter parameter is present.
	if ( ! isset( $_GET['ps_simple_par_filter'] ) ) {
		return;
	}

	$filter = sanitize_text_field( wp_unslash( $_GET['ps_simple_par_filter'] ) );
	if ( ! in_array( $filter, array( 'restricted', 'public' ), true ) ) {
		return;
	}

	// Verify this is a supported post type.
	$settings   = ps_simple_par_get_settings();
	$post_types = $settings['post_types'];
	$post_type  = $query->get( 'post_type' );

	if ( empty( $post_type ) ) {
		$post_type = 'post';
	}

	if ( ! is_string( $post_type ) || ! in_array( $post_type, $post_types, true ) ) {
		return;
	}

	// Build the restriction meta query clause.
	if ( 'restricted' === $filter ) {
		$filter_meta_query = array(
			'key'     => 'page_access_restricted',
			'value'   => '1',
			'compare' => '=',
		);
	} else {
		$filter_meta_query = array(
			'relation' => 'OR',
			array(
				'key'     => 'page_access_restricted',
				'value'   => '0',
				'compare' => '=',
			),
			array(
				'key'     => 'page_access_restricted',
				'compare' => 'NOT EXISTS',
			),
		);
	}

	// Preserve any existing meta query clauses.
	$existing_meta_query = $query->get( 'meta_query' );
	if ( is_array( $existing_meta_query ) && ! empty( $existing_meta_query ) ) {
		$meta_query = array(
			'relation' => 'AND',
			$existing_meta_query,
			$filter_meta_query,
		);
	} else {
		$meta_query = array( $filter_meta_query );
	}

	$query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'ps_simple_par_admin_filter_posts_by_restriction' );
