<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * It removes the plugin's own settings but deliberately KEEPS your task
 * records (the "a11y_task" posts), so a reinstall or accidental delete does
 * not erase your remediation history. Delete the tasks yourself first if you
 * want them gone.
 *
 * @package AccessibilityTaskTracker
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'mts_att_settings' );
delete_option( 'mts_att_schema_version' );
