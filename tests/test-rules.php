<?php
/** Plain-PHP tests for the validation helpers. Run: php tests/test-rules.php */

define( 'MTS_ATT_TESTING', true );
require dirname( __DIR__ ) . '/includes/class-mts-att-rules.php';

function mts_att_assert_same( $expected, $actual, $label ) {
	if ( $expected !== $actual ) {
		fwrite( STDERR, $label . ': expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . PHP_EOL );
		exit( 1 );
	}
}

mts_att_assert_same( 'critical', MTS_ATT_Rules::severity( 'CRITICAL' ), 'Severity normalization' );
mts_att_assert_same( 'medium', MTS_ATT_Rules::severity( 'invalid' ), 'Severity fallback' );
mts_att_assert_same( 'in-progress', MTS_ATT_Rules::status( 'in-progress' ), 'Status acceptance' );
mts_att_assert_same( 'open', MTS_ATT_Rules::status( 'invalid' ), 'Status fallback' );
mts_att_assert_same( 1000, MTS_ATT_Rules::export_limit( 5000 ), 'Export cap' );
mts_att_assert_same( 1000, MTS_ATT_Rules::export_limit( 0 ), 'Export default' );
mts_att_assert_same( 25, MTS_ATT_Rules::export_limit( 25 ), 'Export in range' );
mts_att_assert_same( "'=2+2", MTS_ATT_Rules::csv_cell( '=2+2' ), 'CSV formula protection' );
mts_att_assert_same( "'  @SUM(A1:A2)", MTS_ATT_Rules::csv_cell( '  @SUM(A1:A2)' ), 'Whitespace-prefixed CSV formula protection' );
mts_att_assert_same( 'Normal text', MTS_ATT_Rules::csv_cell( 'Normal text' ), 'CSV ordinary value' );

echo "Accessibility Task Tracker rule tests passed.\n";
