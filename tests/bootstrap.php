<?php
/**
 * PHPUnit bootstrap: a tiny in-memory stand-in for the WordPress functions the
 * plugin calls, so the tests need no WordPress install or database.
 *
 * State lives in $GLOBALS['mts_att_wp'] and is reset by mts_att_reset_wp().
 *
 * @package AccessibilityTaskTracker
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'MTS_ATT_TESTING', true );

/**
 * Reset the fake WordPress state between tests.
 *
 * @return void
 */
function mts_att_reset_wp() {
	$GLOBALS['mts_att_wp'] = array(
		'options'    => array(),
		'meta'       => array(),
		'post_ids'   => array(),
		'posts_args' => null,
		'can'        => true,
	);
}
mts_att_reset_wp();
$GLOBALS['mts_att_hooks'] = array( 'actions' => array(), 'filters' => array(), 'activation' => array() );

// Hook registration.
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) { $GLOBALS['mts_att_hooks']['actions'][ $hook ][] = $callback; return true; }
function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) { $GLOBALS['mts_att_hooks']['filters'][ $hook ][] = $callback; return true; }
function register_activation_hook( $file, $callback ) { $GLOBALS['mts_att_hooks']['activation'][] = $callback; return true; }
function plugin_basename( $file ) { return basename( dirname( $file ) ) . '/' . basename( $file ); }
function plugin_dir_path( $file ) { return rtrim( dirname( $file ), '/\\' ) . '/'; }
function plugin_dir_url( $file ) { return 'https://example.test/wp-content/plugins/' . basename( dirname( $file ) ) . '/'; }

// Options and post meta.
function get_option( $key, $default = false ) { return array_key_exists( $key, $GLOBALS['mts_att_wp']['options'] ) ? $GLOBALS['mts_att_wp']['options'][ $key ] : $default; }
function update_option( $key, $value, $autoload = null ) { $GLOBALS['mts_att_wp']['options'][ $key ] = $value; return true; }
function add_option( $key, $value = '', $deprecated = '', $autoload = null ) { $GLOBALS['mts_att_wp']['options'][ $key ] = $value; return true; }
function get_post_meta( $post_id, $key, $single = false ) { return $GLOBALS['mts_att_wp']['meta'][ $post_id ][ $key ] ?? ''; }
function update_post_meta( $post_id, $key, $value ) { $GLOBALS['mts_att_wp']['meta'][ $post_id ][ $key ] = $value; return true; }
function get_posts( $args ) { $GLOBALS['mts_att_wp']['posts_args'] = $args; return $GLOBALS['mts_att_wp']['post_ids']; }

// Capabilities, i18n, escaping and form helpers.
function current_user_can( $cap, ...$args ) { return $GLOBALS['mts_att_wp']['can']; }
function __( $text, $domain = 'default' ) { return $text; }
function esc_html__( $text, $domain = 'default' ) { return esc_html( $text ); }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $url ) { return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' ); }
function esc_url_raw( $url ) { return filter_var( $url, FILTER_SANITIZE_URL ); }
function sanitize_html_class( $class ) { return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $class ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function selected( $selected, $current, $echo = true ) { return (string) $selected === (string) $current ? " selected='selected'" : ''; }
function wp_nonce_field( $action, $name ) { echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="nonce">'; }
function submit_button() { echo '<p class="submit"><input type="submit" class="button button-primary" value="Save Changes"></p>'; }
function wp_die( $message = '', $title = '', $args = array() ) { throw new RuntimeException( (string) $message ); }

// Load the real plugin exactly as WordPress would.
require dirname( __DIR__ ) . '/accessibility-task-tracker.php';
