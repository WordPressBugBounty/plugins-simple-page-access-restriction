<?php
/**
 * Admin Class.
 *
 * @package Simple_Page_Access_Restriction
 * @since   1.0.0
 */

use function PS_Simple_Page_Access_Restriction\Restrictions\is_post_restricted;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Simple_Page_Access_Restriction_Admin' ) ) {

	/**
	 * Main Simple_Page_Access_Restriction_Admin class.
	 *
	 * @since 1.0.0
	 */
	class Simple_Page_Access_Restriction_Admin {

		/**
		 * Constructor.
		 *
		 * @since 1.0.0
		 */
		public function __construct() {
			$this->includes();
			$this->hooks();
			$this->review_notice_callout();
		}

		/**
		 * Include the admin files.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function includes() {
			require_once SIMPLE_PAGE_ACCESS_RESTRICTION_DIR . 'includes/admin/functions-pages.php';
			require_once SIMPLE_PAGE_ACCESS_RESTRICTION_DIR . 'includes/admin/functions-posts.php';
			require_once SIMPLE_PAGE_ACCESS_RESTRICTION_DIR . 'includes/admin/functions-scripts.php';
			require_once SIMPLE_PAGE_ACCESS_RESTRICTION_DIR . 'includes/admin/functions-styles.php';
		}

		/**
		 * Run action and filter hooks.
		 *
		 * @access private
		 * @since  1.0.0
		 * @return void
		 */
		private function hooks() {
			add_action( 'add_meta_boxes', array( $this, 'register_metabox' ) );
			add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 3 );

			add_action( 'admin_menu', array( $this, 'create_setting_menu' ) );
			add_action( 'plugin_row_meta', array( $this, 'add_plugin_row_meta' ), 10, 2 );
			add_action( 'plugin_action_links', array( $this, 'add_plugin_action_links' ), 10, 2 );
		}

		/**
		 * Register the access restriction metabox on supported post types.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function register_metabox() {
			$settings = ps_simple_par_get_settings();

			foreach ( $settings['post_types'] as $post_type ) {
				add_meta_box(
					'ps_simple_par_metabox_' . $post_type,
					__( 'Simple Page Access Restriction', 'simple-page-access-restriction' ),
					array( $this, 'metabox' ),
					$post_type,
					'side',
					'high'
				);
			}
		}

		/**
		 * Render the access restriction metabox.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post The current post object.
		 * @return void
		 */
		public function metabox( $post ) {
			$is_same_as_login_redirect = ( $post->ID === ps_simple_par_get_login_page_id() );

			$is_new_and_restricted = false;
			$existing_value        = get_post_meta( $post->ID, 'page_access_restricted', true );

			// If it is a new post and setting is enabled.
			if ( '' === $existing_value && ps_simple_par_is_new_post_restricted() ) {
				$is_new_and_restricted = true;
			}

			$is_checked = ( is_post_restricted( $post->ID ) || $is_new_and_restricted );

			wp_nonce_field( 'ps_simple_par_metabox_nonce', 'ps_simple_par_mb_nonce' );

			echo '<input type="checkbox" checked name="_page_access_restricted" value="0" style="display:none;" />';
			echo '<label' . ( $is_same_as_login_redirect ? ' style="opacity:0.5;"' : '' ) . '>';
			echo '<input type="checkbox" name="_page_access_restricted" value="1" ' . disabled( $is_same_as_login_redirect, true, false ) . ' ' . checked( $is_checked, true, false ) . ' />';
			echo '<span>' . esc_html__( 'For Logged-In Users Only', 'simple-page-access-restriction' ) . '</span>';
			echo '</label>';
		}

		/**
		 * Save the access restriction metabox value.
		 *
		 * @since 1.0.0
		 * @param int     $post_id The post ID.
		 * @param WP_Post $post    The post object.
		 * @param bool    $update  Whether this is an existing post being updated.
		 * @return int|void
		 */
		public function save_meta_box( $post_id, $post, $update ) {
			// Skip autosaves.
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return;
			}

			// Verify user permissions.
			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return $post_id;
			}

			// Verify nonce.
			if ( ! isset( $_POST['ps_simple_par_mb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ps_simple_par_mb_nonce'] ) ), 'ps_simple_par_metabox_nonce' ) ) {
				return $post_id;
			}

			if ( isset( $_POST['_page_access_restricted'] ) ) {
				update_post_meta( $post_id, 'page_access_restricted', intval( $_POST['_page_access_restricted'] ) );
			} elseif ( ! $update && ps_simple_par_is_new_post_restricted() ) {
				// If New Post Restriction is enabled, then enable the checkbox.
				$settings           = ps_simple_par_get_settings();
				$post_types_enabled = $settings['post_types'];

				if ( in_array( $post->post_type, $post_types_enabled, true ) ) {
					update_post_meta( $post_id, 'page_access_restricted', 1 );
				}
			}
		}

		/**
		 * Add plugin row meta links.
		 *
		 * @since 1.0.0
		 * @param array  $plugin_meta Existing plugin meta links.
		 * @param string $plugin_file Plugin basename.
		 * @return array
		 */
		public function add_plugin_row_meta( $plugin_meta, $plugin_file ) {
			if ( plugin_basename( SIMPLE_PAGE_ACCESS_RESTRICTION_FILE ) === $plugin_file ) {
				$plugin_meta[] = '<a href="' . esc_url( SIMPLE_PAGE_ACCESS_RESTRICTION_SUPPORT_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support', 'simple-page-access-restriction' ) . '</a>';
				$plugin_meta[] = '<a href="' . esc_url( SIMPLE_PAGE_ACCESS_RESTRICTION_REVIEW_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Post Review', 'simple-page-access-restriction' ) . '</a>';
			}

			return $plugin_meta;
		}

		/**
		 * Add settings page to admin menu.
		 *
		 * @since  1.0.2
		 * @access public
		 * @return void
		 */
		public function create_setting_menu() {
			$pages = ps_simple_par_get_admin_pages();

			add_menu_page(
				$pages['main']['title'],
				$pages['main']['title'],
				'manage_options',
				$pages['main']['slug'],
				array( $this, 'load_main_page' ),
				$pages['main']['icon']
			);
		}

		/**
		 * Render the main settings page.
		 *
		 * @since 1.0.2
		 * @return void
		 */
		public function load_main_page() {
			require_once SIMPLE_PAGE_ACCESS_RESTRICTION_DIR . 'includes/admin/settings/settings.php';
		}

		/**
		 * Check whether the review notice should be displayed for the current user.
		 *
		 * @since 1.0.36
		 * @return bool
		 */
		public function should_show_review_notice() {
			// Only show in admin to users who can manage options.
			if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
				return false;
			}

			// Do not show if already dismissed.
			if ( get_option( 'ps_simple_par_dismiss_review_notice' ) ) {
				return false;
			}

			// Check scheduled display time.
			$review_time = get_option( 'ps_simple_par_review_time' );
			if ( ! $review_time || intval( $review_time ) >= time() ) {
				return false;
			}

			return true;
		}

		/**
		 * Register the review notice callout and its dismissal AJAX action.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		private function review_notice_callout() {
			// AJAX action hook to disable the review request notice.
			add_action( 'wp_ajax_ps_simple_par_review_notice', array( $this, 'dismiss_review_notice' ) );

			// Schedule the notice 7 days after first admin load if not set.
			if ( ! get_option( 'ps_simple_par_review_time' ) ) {
				$review_time = time() + 7 * DAY_IN_SECONDS;
				add_option( 'ps_simple_par_review_time', $review_time, '', false );
			}

			add_action( 'admin_notices', array( $this, 'notice_review' ) );
		}

		/**
		 * Disables the notice about leaving a review.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function dismiss_review_notice() {
			// Verify nonce.
			check_ajax_referer( 'ps_simple_par_review_notice_nonce', 'nonce' );

			// Verify user capability.
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( null, 403 );
			}

			// Persist dismissal.
			update_option( 'ps_simple_par_dismiss_review_notice', true, false );

			wp_send_json_success();
		}

		/**
		 * Ask the user to leave a review for the plugin.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function notice_review() {
			// Bail if notice should not be displayed.
			if ( ! $this->should_show_review_notice() ) {
				return;
			}

			$current_user = wp_get_current_user();
			$user_name    = '';

			if ( ! empty( $current_user->display_name ) ) {
				$user_name = ' ' . $current_user->display_name;
			}

			$nonce = wp_create_nonce( 'ps_simple_par_review_notice_nonce' );

			echo '<div id="simple-page-access-restriction-review" class="notice notice-info is-dismissible" data-nonce="' . esc_attr( $nonce ) . '"><p>';
			echo wp_kses(
				sprintf(
					/* translators: 1: user display name (with leading space if present), 2: plugin name. */
					__( 'Hi%1$s, Thank you for using <strong>%2$s</strong>. Please don\'t forget to rate our plugin. We sincerely appreciate your feedback.', 'simple-page-access-restriction' ),
					esc_html( $user_name ),
					esc_html( SIMPLE_PAGE_ACCESS_RESTRICTION_NAME )
				),
				array(
					'strong' => array(),
				)
			);
			echo '<br><a target="_blank" rel="noopener noreferrer" href="' . esc_url( SIMPLE_PAGE_ACCESS_RESTRICTION_REVIEW_URL ) . '" class="button-secondary ps-simple-par-review-link">' . esc_html__( 'Post Review', 'simple-page-access-restriction' ) . '</a>';
			echo '</p></div>';
		}

		/**
		 * Add a link to the settings page to the plugins list.
		 *
		 * @since  1.0.0
		 * @param array  $actions     Existing action links.
		 * @param string $plugin_file Plugin basename.
		 * @return array
		 */
		public function add_plugin_action_links( $actions, $plugin_file ) {
			if ( plugin_basename( SIMPLE_PAGE_ACCESS_RESTRICTION_FILE ) === $plugin_file ) {
				$main_page     = ps_simple_par_get_admin_page_by_name();
				$settings_url  = admin_url( 'admin.php?page=' . $main_page['slug'] );
				$settings_link = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'simple-page-access-restriction' ) . '</a>';

				array_unshift( $actions, $settings_link );
			}

			return $actions;
		}
	}
}
