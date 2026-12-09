<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'MTS_ATT_TESTING', true );

final class MTS_Accessibility_Task_Tracker {
	const TYPE = 'a11y_task';
	public static function activate() {}
}

$options = array( 'mts_att_schema_version' => '1.0.0' );
$meta = array(
	10 => array(
		'_att_severity' => 'HIGH',
		'_att_status'   => 'in-progress',
		'_att_url'      => 'https://example.com/legacy',
	),
	11 => array(
		'_att_severity'     => 'critical',
		'_mts_att_severity' => 'low',
	),
);

function get_option( $key, $default = false ) {
	global $options;
	return array_key_exists( $key, $options ) ? $options[ $key ] : $default;
}
function update_option( $key, $value, $autoload = null ) {
	global $options;
	$options[ $key ] = $value;
	return true;
}
function get_posts( $args ) {
	return array( 10, 11 );
}
function get_post_meta( $post_id, $key, $single = false ) {
	global $meta;
	return $meta[ $post_id ][ $key ] ?? '';
}
function update_post_meta( $post_id, $key, $value ) {
	global $meta;
	$meta[ $post_id ][ $key ] = $value;
	return true;
}
function esc_url_raw( $value ) {
	return filter_var( $value, FILTER_SANITIZE_URL );
}

require dirname( __DIR__ ) . '/includes/class-mts-att-rules.php';
require dirname( __DIR__ ) . '/includes/class-mts-att-migrator.php';

MTS_ATT_Migrator::maybe_migrate();

$assertions = array(
	'legacy severity migrated' => array( 'high', $meta[10]['_mts_att_severity'] ?? null ),
	'legacy status migrated'   => array( 'in-progress', $meta[10]['_mts_att_status'] ?? null ),
	'legacy URL migrated'      => array( 'https://example.com/legacy', $meta[10]['_mts_att_url'] ?? null ),
	'current value preserved'  => array( 'low', $meta[11]['_mts_att_severity'] ?? null ),
	'schema marker updated'    => array( '1.1.0', $options['mts_att_schema_version'] ?? null ),
);

foreach ( $assertions as $label => $values ) {
	if ( $values[0] !== $values[1] ) {
		fwrite( STDERR, $label . ': expected ' . var_export( $values[0], true ) . ', got ' . var_export( $values[1], true ) . PHP_EOL );
		exit( 1 );
	}
}

echo "Accessibility Task Tracker migration tests passed.\n";
