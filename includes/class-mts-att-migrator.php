<?php
/**
 * Data migration for Accessibility Task Tracker upgrades.
 *
 * Version 1.0 stored task details under short meta keys such as "_att_severity".
 * Version 1.1 uses prefixed keys such as "_mts_att_severity". This class copies
 * old values forward once, never overwriting anything already saved under the
 * new key, and never deleting the old keys.
 *
 * @package AccessibilityTaskTracker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MTS_ATT_Migrator {
	const SCHEMA_OPTION  = 'mts_att_schema_version';
	const SCHEMA_VERSION = '1.1.0';

	/**
	 * Initialize settings and migrate records during activation.
	 *
	 * @return void
	 */
	public static function activate() {
		MTS_Accessibility_Task_Tracker::activate();
		self::maybe_migrate();
	}

	/**
	 * Migrate legacy version 1.0 metadata once.
	 *
	 * Cheap to call on every admin page load: if the stored schema version is
	 * already current it returns immediately.
	 *
	 * @return void
	 */
	public static function maybe_migrate() {
		$current = (string) get_option( self::SCHEMA_OPTION, '1.0.0' );
		if ( version_compare( $current, self::SCHEMA_VERSION, '>=' ) ) {
			return;
		}

		$task_ids = get_posts(
			array(
				'post_type'      => MTS_Accessibility_Task_Tracker::TYPE,
				// "any" skips trashed posts. Include them, or a legacy task restored
				// from the trash after the schema marker moves on would lose its fields.
				'post_status'    => array( 'any', 'trash' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		foreach ( $task_ids as $task_id ) {
			self::migrate_field( $task_id, '_att_severity', '_mts_att_severity', array( 'MTS_ATT_Rules', 'severity' ) );
			self::migrate_field( $task_id, '_att_status', '_mts_att_status', array( 'MTS_ATT_Rules', 'status' ) );
			self::migrate_field( $task_id, '_att_url', '_mts_att_url', 'esc_url_raw' );
		}

		update_option( self::SCHEMA_OPTION, self::SCHEMA_VERSION, false );
	}

	/**
	 * Copy one legacy field when the canonical field is empty.
	 *
	 * @param int             $task_id Task ID.
	 * @param string          $legacy  Legacy key.
	 * @param string          $current Canonical key.
	 * @param callable|string $filter  Sanitizer.
	 * @return void
	 */
	private static function migrate_field( $task_id, $legacy, $current, $filter ) {
		if ( '' !== (string) get_post_meta( $task_id, $current, true ) ) {
			return; // Already has a current value; keep it.
		}

		$value = get_post_meta( $task_id, $legacy, true );
		if ( '' === (string) $value ) {
			return; // Nothing to copy.
		}

		$value = call_user_func( $filter, $value );
		update_post_meta( $task_id, $current, $value );
	}
}
