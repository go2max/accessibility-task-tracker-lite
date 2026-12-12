# Changelog

## Unreleased
- Fix: Settings page drop-downs had no accessible name (axe `select-name`, critical). They now have ids that their `<label for>` points at.
- Fix: Task Details fields use explicit `for`/`id` labels; severity and status labels are translatable.
- Fix: a task with no severity or status shows a dash instead of an empty badge.
- Fix: CSV export passed no `$escape` to `fputcsv()`, which is deprecated in PHP 8.4 and could corrupt cells ending in a backslash. It now uses RFC 4180 quoting.
- Fix: CSV formula protection also covers a leading tab or carriage return (OWASP guidance).
- Fix: the 1.0 to 1.1 migrator skipped trashed tasks, so restoring one later showed empty fields.
- Tests moved to PHPUnit; GitHub Actions CI on PHP 7.4, 8.1, 8.3 and 8.4.

## 1.1.0
- Migrator copies version 1.0 meta keys to the prefixed keys.
- Task list columns, badges, CSV export with formula protection.
- Standalone, single-folder plugin layout with extensive documentation.

## 1.0.0
- First release: private task post type, severity, status and URL fields.
