<?php
/**
 * Small, WordPress-independent validation helpers.
 *
 * Everything in here is a pure function: text goes in, a safe value comes out.
 * Keeping these rules separate makes them easy to unit test without WordPress.
 *
 * @package AccessibilityTaskTracker
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'MTS_ATT_TESTING' ) ) {
	exit;
}

final class MTS_ATT_Rules {
	/**
	 * The most tasks a single CSV export will include. A safety limit that keeps
	 * the export from exhausting memory or time on very large sites.
	 */
	const MAX_EXPORT_LIMIT = 1000;

	/**
	 * Return an allowed severity.
	 *
	 * Anything unrecognised falls back to "medium" so bad input can never be saved.
	 *
	 * @param string $value Candidate value.
	 * @return string
	 */
	public static function severity( $value ) {
		$value   = strtolower( trim( (string) $value ) );
		$allowed = array( 'low', 'medium', 'high', 'critical' );

		return in_array( $value, $allowed, true ) ? $value : 'medium';
	}

	/**
	 * Return an allowed workflow status.
	 *
	 * Anything unrecognised falls back to "open".
	 *
	 * @param string $value Candidate value.
	 * @return string
	 */
	public static function status( $value ) {
		$value   = strtolower( trim( (string) $value ) );
		$allowed = array( 'open', 'in-progress', 'blocked', 'resolved' );

		return in_array( $value, $allowed, true ) ? $value : 'open';
	}

	/**
	 * Constrain the CSV export limit to a sensible range (1 to MAX_EXPORT_LIMIT).
	 *
	 * Zero, negative, or non-numeric input means "use the maximum".
	 *
	 * @param mixed $value Candidate limit.
	 * @return int
	 */
	public static function export_limit( $value ) {
		$maximum = self::MAX_EXPORT_LIMIT;
		$value   = (int) $value;

		if ( $value < 1 ) {
			return $maximum;
		}

		return min( $value, $maximum );
	}

	/**
	 * Prevent spreadsheet formula execution in CSV exports.
	 *
	 * Excel and friends treat a cell beginning with = + - or @ as a formula, and
	 * OWASP also lists a leading tab or carriage return. A malicious task title
	 * like "=HYPERLINK(...)" could then run when someone opens the export.
	 * Prefixing an apostrophe turns it back into plain text.
	 *
	 * @param mixed $value Cell value.
	 * @return string
	 */
	public static function csv_cell( $value ) {
		$value = (string) $value;

		if ( preg_match( '/^\s*[=+\-@\t\r]/', $value ) ) {
			return "'" . $value;
		}

		return $value;
	}

	/**
	 * Write one row to a CSV stream.
	 *
	 * The escape character is passed explicitly (as an empty string, which
	 * gives RFC 4180 quoting) because PHP 8.4 deprecates relying on fputcsv()'s
	 * default and the old backslash default can corrupt cells ending in "\".
	 *
	 * @param resource $handle Writable stream.
	 * @param array    $row    Cell values.
	 * @return int|false Bytes written, or false on failure.
	 */
	public static function write_csv_row( $handle, array $row ) {
		return fputcsv( $handle, $row, ',', '"', '' );
	}
}
