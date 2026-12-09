<?php
/**
 * Plugin Name:       Accessibility Task Tracker
 * Description:       Track human-reviewed accessibility remediation tasks inside WordPress without claiming automated compliance.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Maxxed AI (designed and written by AI, human-reviewed)
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       accessibility-task-tracker
 * Domain Path:       /languages
 *
 * This is the plugin's entry point. WordPress reads the header above to learn
 * about the plugin, then runs this file on every request. All it does is
 * define a few constants, load the three class files, and hand control to the
 * main controller class. Nothing happens on the public (front-end) site.
 *
 * @package AccessibilityTaskTracker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Block direct access to this file.
}

// Guard against the plugin being loaded twice (for example, a copy left in two folders).
if ( defined( 'MTS_ATT_VERSION' ) ) {
	add_action(
		'admin_notices',
		static function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Accessibility Task Tracker is already loaded from another folder. Deactivate the duplicate copy.', 'accessibility-task-tracker' ) . '</p></div>';
		}
	);
	return;
}

define( 'MTS_ATT_VERSION', '1.1.0' );
define( 'MTS_ATT_DIR', plugin_dir_path( __FILE__ ) ); // Filesystem path, with trailing slash.
define( 'MTS_ATT_URL', plugin_dir_url( __FILE__ ) );  // Web URL, with trailing slash (used for CSS).

require_once MTS_ATT_DIR . 'includes/class-mts-att-rules.php';
require_once MTS_ATT_DIR . 'includes/class-mts-accessibility-task-tracker.php';
require_once MTS_ATT_DIR . 'includes/class-mts-att-migrator.php';

// Wire up all the WordPress hooks.
MTS_Accessibility_Task_Tracker::boot( __FILE__ );

// Upgrade old task data (if any) the next time an admin screen loads.
add_action( 'admin_init', array( 'MTS_ATT_Migrator', 'maybe_migrate' ) );

// On activation: create default settings and run the migrator once.
register_activation_hook( __FILE__, array( 'MTS_ATT_Migrator', 'activate' ) );
