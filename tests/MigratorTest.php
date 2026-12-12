<?php
use PHPUnit\Framework\TestCase;

final class MigratorTest extends TestCase {
	protected function setUp(): void {
		mts_att_reset_wp();
	}

	public function test_legacy_fields_are_copied_and_sanitized() {
		$GLOBALS['mts_att_wp']['post_ids'] = array( 10, 11 );
		$GLOBALS['mts_att_wp']['meta']     = array(
			10 => array( '_att_severity' => 'HIGH', '_att_status' => 'in-progress', '_att_url' => 'https://example.com/legacy' ),
			11 => array( '_att_severity' => 'critical', '_mts_att_severity' => 'low', '_att_status' => 'bogus' ),
		);

		MTS_ATT_Migrator::maybe_migrate();

		$meta = $GLOBALS['mts_att_wp']['meta'];
		$this->assertSame( 'high', $meta[10]['_mts_att_severity'] );
		$this->assertSame( 'in-progress', $meta[10]['_mts_att_status'] );
		$this->assertSame( 'https://example.com/legacy', $meta[10]['_mts_att_url'] );
		$this->assertSame( 'low', $meta[11]['_mts_att_severity'], 'Existing current value must win.' );
		$this->assertSame( 'open', $meta[11]['_mts_att_status'], 'Invalid legacy value falls back safely.' );
		$this->assertSame( 'critical', $meta[11]['_att_severity'], 'Legacy keys are never deleted.' );
		$this->assertSame( '1.1.0', get_option( MTS_ATT_Migrator::SCHEMA_OPTION ) );
	}

	public function test_trashed_tasks_are_included() {
		MTS_ATT_Migrator::maybe_migrate();
		$status = (array) $GLOBALS['mts_att_wp']['posts_args']['post_status'];
		$this->assertContains( 'any', $status );
		$this->assertContains( 'trash', $status, '"any" alone skips trashed tasks, which would then never migrate.' );
	}

	public function test_does_nothing_when_schema_is_current() {
		update_option( MTS_ATT_Migrator::SCHEMA_OPTION, '1.1.0' );
		MTS_ATT_Migrator::maybe_migrate();
		$this->assertNull( $GLOBALS['mts_att_wp']['posts_args'] );
	}

	public function test_activation_creates_default_settings_without_overwriting() {
		MTS_ATT_Migrator::activate();
		$this->assertSame(
			array( 'default_severity' => 'medium', 'default_status' => 'open', 'export_limit' => 1000 ),
			get_option( MTS_Accessibility_Task_Tracker::SETTINGS )
		);

		update_option( MTS_Accessibility_Task_Tracker::SETTINGS, array( 'default_severity' => 'high' ) );
		MTS_Accessibility_Task_Tracker::activate();
		$this->assertSame( array( 'default_severity' => 'high' ), get_option( MTS_Accessibility_Task_Tracker::SETTINGS ) );
	}
}
