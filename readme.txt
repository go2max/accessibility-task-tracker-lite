=== Accessibility Task Tracker ===
Tags: accessibility, workflow, tasks, remediation, audit
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Track human-reviewed accessibility remediation work without claiming automated compliance.

== Description ==

Accessibility Task Tracker adds a private WordPress task workspace for recording remediation items, severity, workflow status, affected URLs, and notes.

Features:

* Private administrator-only accessibility tasks.
* Low, medium, high, and critical severity levels.
* Open, in progress, blocked, and resolved statuses.
* Affected URL tracking.
* CSV export with spreadsheet formula protection (up to 1,000 tasks per export).
* Configurable defaults and export limit.
* Settings and About pages in one plugin menu.

This plugin does not scan a website, certify WCAG conformance, guarantee legal compliance, or replace a qualified accessibility review. It makes no external requests and adds nothing to your public site.

Written with AI assistance and human-reviewed; as with any plugin, try it on a staging site first.

== Installation ==

1. Upload the ZIP through Plugins > Add New > Upload Plugin.
2. Activate Accessibility Task Tracker.
3. Open Accessibility Tasks in the WordPress admin menu.
4. Review Settings before creating tasks.

== Frequently Asked Questions ==

= Does this plugin automatically scan my website? =

No. It records work identified through human review.

= Does using this plugin make a website compliant? =

No. It is a workflow tool and makes no compliance or legal guarantee.

= Who can see the tasks? =

Users with the manage_options capability (administrators).

= What happens to tasks on uninstall? =

Settings are removed; task records are kept.

== Screenshots ==

1. Task list with severity and status badges and the CSV export button.
2. Editing a task: severity, workflow status and affected URL.
3. Settings: default severity, default status and CSV export limit.

== Changelog ==

= Unreleased =
* Fix: Settings page drop-downs now have accessible names (axe "select-name").
* Fix: Task Details fields are explicitly labelled; badge and option labels are translatable.
* Fix: Tasks with no severity or status show a dash instead of an empty badge.
* Fix: CSV export no longer triggers a PHP 8.4 deprecation and uses RFC 4180 quoting.
* Fix: Leading tab and carriage return are neutralised in CSV cells.
* Fix: Version 1.0 data in trashed tasks is migrated too.


= 1.1.0 =
* Migrates version 1.0 task data to the current field names.
* CSV export with formula protection.

= 1.0.0 =
* Initial release.
