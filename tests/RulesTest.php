<?php
use PHPUnit\Framework\TestCase;

final class RulesTest extends TestCase {
	public function test_severity_is_normalized_and_allow_listed() {
		$this->assertSame( 'critical', MTS_ATT_Rules::severity( ' CRITICAL ' ) );
		$this->assertSame( 'medium', MTS_ATT_Rules::severity( 'invalid' ) );
		$this->assertSame( 'medium', MTS_ATT_Rules::severity( null ) );
	}

	public function test_status_is_normalized_and_allow_listed() {
		$this->assertSame( 'in-progress', MTS_ATT_Rules::status( 'in-progress' ) );
		$this->assertSame( 'resolved', MTS_ATT_Rules::status( 'Resolved' ) );
		$this->assertSame( 'open', MTS_ATT_Rules::status( 'done' ) );
	}

	public function test_export_limit_is_clamped() {
		$this->assertSame( 1000, MTS_ATT_Rules::export_limit( 5000 ) );
		$this->assertSame( 1000, MTS_ATT_Rules::export_limit( 0 ) );
		$this->assertSame( 1000, MTS_ATT_Rules::export_limit( -3 ) );
		$this->assertSame( 1000, MTS_ATT_Rules::export_limit( 'abc' ) );
		$this->assertSame( 25, MTS_ATT_Rules::export_limit( '25' ) );
		$this->assertSame( 1, MTS_ATT_Rules::export_limit( 1 ) );
	}

	/**
	 * @dataProvider formula_cells
	 */
	public function test_csv_cell_neutralizes_formulas( $input ) {
		$this->assertSame( "'" . $input, MTS_ATT_Rules::csv_cell( $input ) );
	}

	public function formula_cells() {
		return array(
			'equals'         => array( '=2+2' ),
			'plus'           => array( '+1' ),
			'minus'          => array( '-1+1' ),
			'at'             => array( '@SUM(A1:A2)' ),
			'leading spaces' => array( '  @SUM(A1:A2)' ),
			'leading tab'    => array( "\tcmd" ),
			'leading CR'     => array( "\rcmd" ),
		);
	}

	public function test_csv_cell_leaves_ordinary_text_alone() {
		$this->assertSame( 'Normal text', MTS_ATT_Rules::csv_cell( 'Normal text' ) );
		$this->assertSame( 'a=b', MTS_ATT_Rules::csv_cell( 'a=b' ) );
		$this->assertSame( '42', MTS_ATT_Rules::csv_cell( 42 ) );
	}

	public function test_csv_row_uses_rfc4180_quoting_without_deprecations() {
		$h = fopen( 'php://memory', 'w+' );
		MTS_ATT_Rules::write_csv_row( $h, array( 1, 'Path C:\\temp\\', 'Say "hi"' ) );
		rewind( $h );
		$line = stream_get_contents( $h );
		fclose( $h );
		// With the legacy backslash escape the trailing "\" would swallow the closing quote.
		$this->assertSame( "1,\"Path C:\\temp\\\",\"Say \"\"hi\"\"\"\n", $line );
		$this->assertSame( array( '1', 'Path C:\\temp\\', 'Say "hi"' ), str_getcsv( trim( $line ), ',', '"', '' ) );
	}
}
