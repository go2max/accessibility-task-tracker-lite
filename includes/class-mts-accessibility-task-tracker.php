<?php
/**
 * Main controller: registers the task post type, the admin screens, and the CSV export.
 *
 * @package AccessibilityTaskTracker
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Everything the plugin does in the WordPress admin lives in this one class.
 * All methods are static because the plugin has no per-request state to keep.
 */
final class MTS_Accessibility_Task_Tracker {
	/** The custom post type slug. Each accessibility task is one post of this type. */
	const TYPE = 'a11y_task';
	/** Option name that stores the plugin's settings (one array). */
	const SETTINGS = 'mts_att_settings';
	/** Full path of the main plugin file; needed to build the "Settings" link on the Plugins screen. */
	private static $plugin_file = '';

	/**
	 * Attach every WordPress hook the plugin uses.
	 *
	 * @param string $plugin_file Path to the main plugin file.
	 * @return void
	 */
	public static function boot( $plugin_file ) {
		self::$plugin_file = (string) $plugin_file;
		add_action( 'init', array( __CLASS__, 'register_type' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_box' ) );
		add_action( 'save_post_' . self::TYPE, array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_menu', array( __CLASS__, 'pages' ) );
		add_action( 'admin_post_mts_att_export', array( __CLASS__, 'export' ) );
		add_action( 'admin_notices', array( __CLASS__, 'export_notice' ) );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( self::$plugin_file ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Save default settings the first time the plugin is activated.
	 * Existing settings are never overwritten.
	 *
	 * @return void
	 */
	public static function activate() {
		if ( false === get_option( self::SETTINGS, false ) ) {
			add_option( self::SETTINGS, array( 'default_severity' => 'medium', 'default_status' => 'open', 'export_limit' => MTS_ATT_Rules::MAX_EXPORT_LIMIT ), '', false );
		}
	}

	/**
	 * Register the private "Accessibility Tasks" post type.
	 *
	 * It is not public (no front-end page, no REST API) and every capability is
	 * mapped to "manage_options", so only administrators can see or touch tasks.
	 *
	 * @return void
	 */
	public static function register_type() {
		register_post_type( self::TYPE, array(
			'labels' => array(
				'name' => __( 'Accessibility Tasks', 'accessibility-task-tracker' ),
				'singular_name' => __( 'Accessibility Task', 'accessibility-task-tracker' ),
				'add_new_item' => __( 'Add Accessibility Task', 'accessibility-task-tracker' ),
				'edit_item' => __( 'Edit Accessibility Task', 'accessibility-task-tracker' ),
				'not_found' => __( 'No accessibility tasks found.', 'accessibility-task-tracker' ),
			),
			'public' => false,
			'show_ui' => true,
			'show_in_menu' => true,
			'show_in_rest' => false,
			'menu_icon' => 'dashicons-universal-access-alt',
			'supports' => array( 'title', 'editor' ),
			'capabilities' => array(
				'edit_post' => 'manage_options', 'read_post' => 'manage_options', 'delete_post' => 'manage_options',
				'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options', 'publish_posts' => 'manage_options',
				'read_private_posts' => 'manage_options', 'create_posts' => 'manage_options',
			),
			'map_meta_cap' => false,
			'publicly_queryable' => false,
			'query_var' => false,
			'rewrite' => false,
		) );
	}

	/**
	 * Add the "Task Details" box to the task edit screen.
	 *
	 * @return void
	 */
	public static function add_box() {
		add_meta_box( 'mts-att-details', __( 'Task Details', 'accessibility-task-tracker' ), array( __CLASS__, 'box' ), self::TYPE, 'normal', 'high' );
	}

	/**
	 * Draw the Task Details box: severity, status, and affected URL.
	 * New tasks start with the defaults chosen on the Settings page.
	 *
	 * @param WP_Post $post The task being edited.
	 * @return void
	 */
	public static function box( $post ) {
		$s = self::settings();
		$severity = get_post_meta( $post->ID, '_mts_att_severity', true ) ?: $s['default_severity'];
		$status = get_post_meta( $post->ID, '_mts_att_status', true ) ?: $s['default_status'];
		wp_nonce_field( 'mts_att_save_' . $post->ID, 'mts_att_nonce' ); // Proves the form came from this screen.
		echo '<div class="mts-att-fields">';
		self::select_field( 'mts_att_severity', __( 'Severity', 'accessibility-task-tracker' ), self::severity_labels(), MTS_ATT_Rules::severity( $severity ) );
		self::select_field( 'mts_att_status', __( 'Workflow status', 'accessibility-task-tracker' ), self::status_labels(), MTS_ATT_Rules::status( $status ) );
		echo '<label class="mts-att-wide" for="mts_att_url"><span>' . esc_html__( 'Affected URL', 'accessibility-task-tracker' ) . '</span><input type="url" id="mts_att_url" name="mts_att_url" value="' . esc_attr( get_post_meta( $post->ID, '_mts_att_url', true ) ) . '" placeholder="https://example.com/page"></label>';
		echo '</div><p class="description">' . esc_html__( 'This tracker records human-reviewed work. It does not scan, certify, or guarantee accessibility compliance.', 'accessibility-task-tracker' ) . '</p>';
	}

	/**
	 * Translatable display names for each severity, keyed by stored value.
	 *
	 * @return array<string,string>
	 */
	public static function severity_labels() {
		return array(
			'low'      => __( 'Low', 'accessibility-task-tracker' ),
			'medium'   => __( 'Medium', 'accessibility-task-tracker' ),
			'high'     => __( 'High', 'accessibility-task-tracker' ),
			'critical' => __( 'Critical', 'accessibility-task-tracker' ),
		);
	}

	/**
	 * Translatable display names for each workflow status, keyed by stored value.
	 *
	 * @return array<string,string>
	 */
	public static function status_labels() {
		return array(
			'open'        => __( 'Open', 'accessibility-task-tracker' ),
			'in-progress' => __( 'In Progress', 'accessibility-task-tracker' ),
			'blocked'     => __( 'Blocked', 'accessibility-task-tracker' ),
			'resolved'    => __( 'Resolved', 'accessibility-task-tracker' ),
		);
	}

	/**
	 * Print one drop-down. Used by both the task box and the Settings page.
	 *
	 * The select always gets an id equal to its name. With a label it is wrapped
	 * in that <label>; without one the caller must print a <label for="..."> that
	 * points at the id (the Settings table does this), so the control always has
	 * an accessible name.
	 *
	 * @param string $name           Form field name (also used as the id).
	 * @param string $label          Visible label text, or '' when the caller labels it.
	 * @param array  $options        Allowed values mapped to display names.
	 * @param string $selected_value The currently selected value.
	 * @return void
	 */
	private static function select_field( $name, $label, $options, $selected_value ) {
		$select = '<select id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( $options as $value => $text ) {
			$select .= '<option value="' . esc_attr( $value ) . '" ' . selected( $selected_value, $value, false ) . '>' . esc_html( $text ) . '</option>';
		}
		$select .= '</select>';
		echo '' === $label ? $select : '<label for="' . esc_attr( $name ) . '"><span>' . esc_html( $label ) . '</span>' . $select . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part escaped above.
	}

	/**
	 * Save the Task Details box when a task is saved.
	 *
	 * Bails out for revisions, autosaves, missing/invalid nonces, and users who
	 * cannot edit the post. Values are always passed through the rules/sanitizers.
	 *
	 * @param int $post_id Task ID.
	 * @return void
	 */
	public static function save( $post_id ) {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! isset( $_POST['mts_att_nonce'] ) ) { return; }
		$nonce = sanitize_text_field( wp_unslash( $_POST['mts_att_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'mts_att_save_' . $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		update_post_meta( $post_id, '_mts_att_severity', MTS_ATT_Rules::severity( sanitize_key( wp_unslash( $_POST['mts_att_severity'] ?? '' ) ) ) );
		update_post_meta( $post_id, '_mts_att_status', MTS_ATT_Rules::status( sanitize_key( wp_unslash( $_POST['mts_att_status'] ?? '' ) ) ) );
		update_post_meta( $post_id, '_mts_att_url', esc_url_raw( wp_unslash( $_POST['mts_att_url'] ?? '' ) ) );
	}

	/**
	 * Load the admin stylesheet, but only on this plugin's own screens.
	 *
	 * @return void
	 */
	public static function assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && ( self::TYPE === $screen->post_type || 0 === strpos( (string) $screen->id, 'a11y_task_page_mts-att-' ) ) ) {
			wp_enqueue_style( 'mts-att-admin', MTS_ATT_URL . 'assets/admin.css', array(), MTS_ATT_VERSION );
		}
	}

	/**
	 * Add the Settings and About sub-pages under the Accessibility Tasks menu.
	 *
	 * @return void
	 */
	public static function pages() {
		$parent = 'edit.php?post_type=' . self::TYPE;
		add_submenu_page( $parent, __( 'Settings', 'accessibility-task-tracker' ), __( 'Settings', 'accessibility-task-tracker' ), 'manage_options', 'mts-att-settings', array( __CLASS__, 'settings_page' ) );
		add_submenu_page( $parent, __( 'About', 'accessibility-task-tracker' ), __( 'About', 'accessibility-task-tracker' ), 'manage_options', 'mts-att-about', array( __CLASS__, 'about_page' ) );
	}

	/**
	 * The Settings page: default severity, default status, and CSV export limit.
	 *
	 * @return void
	 */
	public static function settings_page() {
		self::require_admin(); $message = '';
		if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['mts_att_settings_nonce'] ) ) {
			check_admin_referer( 'mts_att_save_settings', 'mts_att_settings_nonce' );
			update_option( self::SETTINGS, array(
				'default_severity' => MTS_ATT_Rules::severity( sanitize_key( wp_unslash( $_POST['default_severity'] ?? '' ) ) ),
				'default_status' => MTS_ATT_Rules::status( sanitize_key( wp_unslash( $_POST['default_status'] ?? '' ) ) ),
				'export_limit' => MTS_ATT_Rules::export_limit( $_POST['export_limit'] ?? 0 ),
			), false );
			$message = __( 'Settings saved.', 'accessibility-task-tracker' );
		}
		$s = self::settings();
		echo '<div class="wrap mts-att-page"><h1>' . esc_html__( 'Accessibility Task Tracker Settings', 'accessibility-task-tracker' ) . '</h1>';
		if ( $message ) { echo '<div class="notice notice-success"><p>' . esc_html( $message ) . '</p></div>'; }
		echo '<form method="post">'; wp_nonce_field( 'mts_att_save_settings', 'mts_att_settings_nonce' );
		echo '<table class="form-table"><tr><th><label for="default_severity">' . esc_html__( 'Default severity', 'accessibility-task-tracker' ) . '</label></th><td>'; self::select_field( 'default_severity', '', self::severity_labels(), $s['default_severity'] ); echo '</td></tr>';
		echo '<tr><th><label for="default_status">' . esc_html__( 'Default status', 'accessibility-task-tracker' ) . '</label></th><td>'; self::select_field( 'default_status', '', self::status_labels(), $s['default_status'] ); echo '</td></tr>';
		echo '<tr><th><label for="export_limit">' . esc_html__( 'CSV export limit', 'accessibility-task-tracker' ) . '</label></th><td><input id="export_limit" name="export_limit" type="number" min="1" max="' . esc_attr( MTS_ATT_Rules::MAX_EXPORT_LIMIT ) . '" value="' . esc_attr( $s['export_limit'] ) . '"></td></tr></table>';
		submit_button(); echo '</form></div>';
	}

	/**
	 * The About page: a short responsible-use reminder.
	 *
	 * @return void
	 */
	public static function about_page() {
		self::require_admin();
		echo '<div class="wrap mts-att-page"><h1>' . esc_html__( 'Accessibility Task Tracker', 'accessibility-task-tracker' ) . '</h1><div class="mts-att-cards">';
		echo '<section><h2>' . esc_html__( 'Responsible use', 'accessibility-task-tracker' ) . '</h2><p>' . esc_html__( 'This plugin is a workflow tracker. It does not automatically audit a site, certify conformance, or provide legal advice.', 'accessibility-task-tracker' ) . '</p></section>';
		echo '</div></div>';
	}

	/**
	 * Define the columns on the task list table.
	 *
	 * @param array $columns Default columns supplied by WordPress.
	 * @return array
	 */
	public static function columns( $columns ) {
		$out = array( 'cb' => $columns['cb'] ?? '', 'title' => __( 'Task', 'accessibility-task-tracker' ), 'mts_att_severity' => __( 'Severity', 'accessibility-task-tracker' ), 'mts_att_status' => __( 'Status', 'accessibility-task-tracker' ), 'mts_att_url' => __( 'Affected URL', 'accessibility-task-tracker' ) );
		$out['date'] = $columns['date'] ?? __( 'Date', 'accessibility-task-tracker' ); return $out;
	}

	/**
	 * Print one cell of the task list table.
	 * Severity/status become colored badges (text, not color alone, carries the
	 * meaning); a task with no value yet shows a dash instead of an empty badge.
	 * The URL becomes a safe link showing its host.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Task ID.
	 * @return void
	 */
	public static function column( $column, $post_id ) {
		if ( in_array( $column, array( 'mts_att_severity', 'mts_att_status' ), true ) ) {
			$v      = (string) get_post_meta( $post_id, '_' . $column, true );
			$labels = 'mts_att_severity' === $column ? self::severity_labels() : self::status_labels();
			if ( ! isset( $labels[ $v ] ) ) { echo '&mdash;'; return; }
			echo '<span class="mts-att-badge mts-att-' . esc_attr( sanitize_html_class( $v ) ) . '">' . esc_html( $labels[ $v ] ) . '</span>';
			return;
		}
		if ( 'mts_att_url' === $column ) { $v = get_post_meta( $post_id, '_mts_att_url', true ); echo $v ? '<a target="_blank" rel="noopener noreferrer" href="' . esc_url( $v ) . '">' . esc_html( wp_parse_url( $v, PHP_URL_HOST ) ?: $v ) . '</a>' : '&mdash;'; }
	}

	/**
	 * Show an "Export accessibility tasks" button above the task list.
	 *
	 * @return void
	 */
	public static function export_notice() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'edit-' . self::TYPE === $screen->id && current_user_can( 'manage_options' ) ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=mts_att_export' ), 'mts_att_export' );
			echo '<div class="notice notice-info"><p><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export accessibility tasks', 'accessibility-task-tracker' ) . '</a></p></div>';
		}
	}

	/**
	 * Stream all tasks (up to the export limit) to the browser as a CSV download.
	 *
	 * Admin-only and nonce-protected. Text cells are passed through csv_cell()
	 * so spreadsheet programs cannot run them as formulas. A UTF-8 byte-order
	 * mark is written first so Excel shows accented characters correctly.
	 *
	 * @return void
	 */
	public static function export() {
		self::require_admin(); check_admin_referer( 'mts_att_export' ); $s = self::settings();
		$posts = get_posts( array( 'post_type' => self::TYPE, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => $s['export_limit'], 'orderby' => 'ID', 'order' => 'ASC' ) );
		nocache_headers(); header( 'Content-Type: text/csv; charset=utf-8' ); header( 'Content-Disposition: attachment; filename=accessibility-tasks-' . gmdate( 'Y-m-d-His' ) . '.csv' );
		$o = fopen( 'php://output', 'w' ); if ( false === $o ) { wp_die( esc_html__( 'Unable to open export stream.', 'accessibility-task-tracker' ) ); }
		fputs( $o, "\xEF\xBB\xBF" ); $headers = array( 'ID', 'Title', 'Severity', 'Status', 'Affected URL', 'Notes', 'Modified GMT' ); MTS_ATT_Rules::write_csv_row( $o, $headers );
		foreach ( $posts as $p ) {
			$row = array( $p->ID, MTS_ATT_Rules::csv_cell( $p->post_title ), get_post_meta( $p->ID, '_mts_att_severity', true ), get_post_meta( $p->ID, '_mts_att_status', true ), MTS_ATT_Rules::csv_cell( get_post_meta( $p->ID, '_mts_att_url', true ) ), MTS_ATT_Rules::csv_cell( wp_strip_all_tags( $p->post_content ) ), $p->post_modified_gmt );
			MTS_ATT_Rules::write_csv_row( $o, $row );
		}
		fclose( $o ); exit;
	}

	/**
	 * Add a "Settings" shortcut next to the plugin name on the Plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$base = admin_url( 'edit.php?post_type=' . self::TYPE . '&page=' ); array_unshift( $links, '<a href="' . esc_url( $base . 'mts-att-settings' ) . '">' . esc_html__( 'Settings', 'accessibility-task-tracker' ) . '</a>' );
		return $links;
	}

	/**
	 * Read settings and force every value into its valid range, so a damaged
	 * option can never cause a bad default.
	 *
	 * @return array{default_severity:string,default_status:string,export_limit:int}
	 */
	private static function settings() {
		$s = get_option( self::SETTINGS, array() ); $s = is_array( $s ) ? $s : array();
		return array( 'default_severity' => MTS_ATT_Rules::severity( $s['default_severity'] ?? 'medium' ), 'default_status' => MTS_ATT_Rules::status( $s['default_status'] ?? 'open' ), 'export_limit' => MTS_ATT_Rules::export_limit( $s['export_limit'] ?? 0 ) );
	}

	/**
	 * Stop with a 403 if the current user is not an administrator.
	 *
	 * @return void
	 */
	private static function require_admin() { if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You do not have permission to access this page.', 'accessibility-task-tracker' ), '', array( 'response' => 403 ) ); } }
}
