<?php
/**
 * Loads the main plugin file against a tiny fake WordPress and checks that
 * every expected hook is registered. Run: php tests/test-bootstrap.php accessibility-task-tracker.php
 * An optional second argument is a duplicate copy to check the double-load notice.
 */
if ( $argc < 2 ) {
	fwrite( STDERR, "Usage: php tests/test-bootstrap.php <plugin-file> [duplicate-copy-file]\n" );
	exit( 2 );
}

define( 'ABSPATH', __DIR__ . '/' );

$actions = array();
$filters = array();
$activation_hooks = array();

function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) { global $actions; $actions[ $hook ][] = $callback; return true; }
function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) { global $filters; $filters[ $hook ][] = $callback; return true; }
function plugin_basename( $file ) { return basename( dirname( $file ) ) . '/' . basename( $file ); }
function plugin_dir_path( $file ) { return rtrim( dirname( $file ), '/\\' ) . DIRECTORY_SEPARATOR; }
function plugin_dir_url( $file ) { return 'https://example.test/wp-content/plugins/' . basename( dirname( $file ) ) . '/'; }
function register_activation_hook( $file, $callback ) { global $activation_hooks; $activation_hooks[] = $callback; return true; }

$plugin_file = realpath( $argv[1] );
if ( ! $plugin_file ) {
	fwrite( STDERR, "Invalid plugin file.\n" );
	exit( 2 );
}

require $plugin_file;

$failures = array();
if ( ! defined( 'MTS_ATT_VERSION' ) ) {
	$failures[] = 'Version constant missing.';
}
foreach ( array( 'MTS_ATT_Rules', 'MTS_Accessibility_Task_Tracker', 'MTS_ATT_Migrator' ) as $class ) {
	if ( ! class_exists( $class ) ) {
		$failures[] = 'Missing class ' . $class . '.';
	}
}
foreach ( array( 'init', 'add_meta_boxes', 'save_post_a11y_task', 'admin_enqueue_scripts', 'admin_menu', 'admin_post_mts_att_export', 'admin_notices', 'manage_a11y_task_posts_custom_column', 'admin_init' ) as $hook ) {
	if ( empty( $actions[ $hook ] ) ) {
		$failures[] = 'Missing action ' . $hook . '.';
	}
}
if ( empty( $filters['manage_a11y_task_posts_columns'] ) ) {
	$failures[] = 'Missing filter manage_a11y_task_posts_columns.';
}
if ( 1 !== count( $activation_hooks ) || array( 'MTS_ATT_Migrator', 'activate' ) !== $activation_hooks[0] ) {
	$failures[] = 'Activation hook is not wired to the migrator.';
}

if ( isset( $argv[2] ) ) {
	$before = count( $actions['admin_notices'] ?? array() );
	require realpath( $argv[2] );
	if ( count( $actions['admin_notices'] ?? array() ) !== $before + 1 ) {
		$failures[] = 'Loading a duplicate copy did not register a notice.';
	}
}

if ( $failures ) {
	fwrite( STDERR, implode( PHP_EOL, $failures ) . PHP_EOL );
	exit( 1 );
}

echo "Plugin bootstrap test passed.\n";
