<?php
use PHPUnit\Framework\TestCase;

final class PluginTest extends TestCase {
	protected function setUp(): void {
		mts_att_reset_wp();
		$_SERVER['REQUEST_METHOD'] = 'GET';
	}

	public function test_bootstrap_registers_every_hook() {
		$hooks = $GLOBALS['mts_att_hooks'];
		foreach ( array( 'init', 'add_meta_boxes', 'save_post_a11y_task', 'admin_enqueue_scripts', 'admin_menu', 'admin_post_mts_att_export', 'admin_notices', 'manage_a11y_task_posts_custom_column', 'admin_init' ) as $hook ) {
			$this->assertNotEmpty( $hooks['actions'][ $hook ] ?? null, "Missing action $hook" );
		}
		$this->assertNotEmpty( $hooks['filters']['manage_a11y_task_posts_columns'] ?? null );
		$this->assertSame( array( array( 'MTS_ATT_Migrator', 'activate' ) ), $hooks['activation'] );
		$this->assertSame( '1.1.0', MTS_ATT_VERSION );
	}

	public function test_version_constant_matches_plugin_header_and_readme() {
		$root = dirname( __DIR__ );
		$this->assertMatchesRegularExpression( '/^\s*\*\s*Version:\s*' . preg_quote( MTS_ATT_VERSION, '/' ) . '\s*$/m', file_get_contents( $root . '/accessibility-task-tracker.php' ) );
		$this->assertMatchesRegularExpression( '/^Stable tag:\s*' . preg_quote( MTS_ATT_VERSION, '/' ) . '\s*$/m', file_get_contents( $root . '/readme.txt' ) );
	}

	public function test_loading_a_duplicate_copy_shows_a_notice_instead_of_a_fatal_error() {
		$before = count( $GLOBALS['mts_att_hooks']['actions']['admin_notices'] );
		require dirname( __DIR__ ) . '/accessibility-task-tracker.php';
		$this->assertCount( $before + 1, $GLOBALS['mts_att_hooks']['actions']['admin_notices'] );
	}

	public function test_badge_column_uses_translatable_labels() {
		update_post_meta( 5, '_mts_att_status', 'in-progress' );
		$this->expectOutputString( '<span class="mts-att-badge mts-att-in-progress">In Progress</span>' );
		MTS_Accessibility_Task_Tracker::column( 'mts_att_status', 5 );
	}

	public function test_badge_column_shows_dash_instead_of_empty_badge() {
		$this->expectOutputString( '&mdash;' );
		MTS_Accessibility_Task_Tracker::column( 'mts_att_severity', 6 );
	}

	public function test_url_column_links_host_safely() {
		update_post_meta( 7, '_mts_att_url', 'https://example.com/contact?x="y"' );
		ob_start();
		MTS_Accessibility_Task_Tracker::column( 'mts_att_url', 7 );
		$html = ob_get_clean();
		$this->assertStringContainsString( '>example.com</a>', $html );
		$this->assertStringContainsString( 'rel="noopener noreferrer"', $html );
		$this->assertStringNotContainsString( '"y"', $html );
	}

	public function test_settings_page_selects_are_programmatically_labelled() {
		ob_start();
		MTS_Accessibility_Task_Tracker::settings_page();
		$html = ob_get_clean();
		foreach ( array( 'default_severity', 'default_status', 'export_limit' ) as $id ) {
			$this->assertStringContainsString( '<label for="' . $id . '">', $html );
			$this->assertMatchesRegularExpression( '/<(select|input)[^>]* id="' . $id . '"/', $html, "Control $id needs the id its <label for> points at." );
		}
		$this->assertStringNotContainsString( '<label><span></span>', $html, 'No empty wrapping labels.' );
	}

	public function test_task_details_box_labels_every_field() {
		$post     = new stdClass();
		$post->ID = 9;
		ob_start();
		MTS_Accessibility_Task_Tracker::box( $post );
		$html = ob_get_clean();
		foreach ( array( 'mts_att_severity', 'mts_att_status', 'mts_att_url' ) as $id ) {
			$this->assertStringContainsString( 'for="' . $id . '"', $html );
			$this->assertStringContainsString( 'id="' . $id . '"', $html );
		}
		$this->assertStringContainsString( "value=\"medium\"  selected='selected'", $html, 'New tasks start with the default severity.' );
	}

	public function test_settings_page_refuses_non_admins() {
		$GLOBALS['mts_att_wp']['can'] = false;
		$this->expectException( RuntimeException::class );
		MTS_Accessibility_Task_Tracker::settings_page();
	}
}
