=== Accessibility Task Tracker ===
Contributors: maxxedai
Tags: accessibility, workflow, tasks, remediation, audit
Requires at least: 6.2
Tested up to: 6.7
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

Built with AI: designed and written by Maxxed AI (AI-generated code, human-reviewed). Please review and test on a staging site before production use.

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

== Changelog ==

= 1.1.0 =
* Migrates version 1.0 task data to the current field names.
* CSV export with formula protection.

= 1.0.0 =
* Initial release.
