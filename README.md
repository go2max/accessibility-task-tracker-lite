# Accessibility Task Tracker

A calm, private to-do list for accessibility fixes, living inside your WordPress admin.

Accessibility work is mostly people work: someone reviews a page, spots a problem, and someone else has to fix it and remember to come back. This plugin gives that work a home. Each problem becomes a **task** with a severity, a status, the page it affects, and your own notes. When you need to share progress, export everything to a CSV.

> **It is a tracker, not a scanner.** It never audits your site, never certifies WCAG conformance, and never gives legal advice. It records what *humans* found and fixed.

## Features

- Private "Accessibility Tasks" area, visible to administrators only
- Four severity levels: Low, Medium, High, Critical
- Four statuses: Open, In Progress, Blocked, Resolved
- Affected URL field (shown as a link in the list)
- Free-form notes using the normal WordPress editor
- Colored badges in the task list so problems stand out
- CSV export of all tasks, protected against spreadsheet formula tricks
- Settings for default severity, default status and export size
- Nothing added to your public site at all

## Quick start

1. Copy this folder to `wp-content/plugins/accessibility-task-tracker/` (or zip it and use Plugins > Add New > Upload).
2. Activate **Accessibility Task Tracker**.
3. Click **Accessibility Tasks > Add New**.
4. Give the task a title (for example "Logo image has no alt text"), pick a severity and status, paste the affected URL, and describe the fix in the editor.
5. Publish. Done.

More detail: [docs/INSTALLATION.md](docs/INSTALLATION.md) and [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

## Usage walkthrough

1. **Add tasks** as you review pages. Short, specific titles work best.
2. **Triage** using the list screen: sort by date, scan the severity badges.
3. **Move work along** by editing a task and changing its status to In Progress, Blocked, or Resolved.
4. **Report** with the *Export accessibility tasks* button above the list. Open the CSV in any spreadsheet.
5. **Tune defaults** under *Accessibility Tasks > Settings* so new tasks start with the severity and status you use most.

## How it works under the hood

Each task is a post of a private custom post type, `a11y_task`. Severity, status and URL are stored as post meta (`_mts_att_severity`, `_mts_att_status`, `_mts_att_url`). Settings are one option, `mts_att_settings`. Every capability is mapped to `manage_options`, so only administrators can see or edit tasks. There is no front-end output and no REST API exposure.

Full tour with a file map and data flow: [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md).

## Privacy and safety notes

**Reads:** its own tasks and settings in your WordPress database.
**Writes:** task posts, three meta fields per task, one settings option, one schema-version option.
**Never does:** scan or crawl your site, call external servers, load remote scripts or fonts, track visitors, send emails, or change your theme or content.

Safety measures: nonce checks on every form, administrator-only capability checks, sanitising and allow-listing of all saved values, output escaping, and CSV formula neutralisation. Uninstalling removes settings but **keeps your task records**.

## Limitations

- It does not find accessibility problems; you (or an auditor) do.
- No assignees, due dates, comments, or notifications.
- CSV export includes at most 1,000 tasks per download (adjustable down in Settings). This is a safety limit.
- Task list is the standard WordPress list; there are no custom filters for severity or status.
- English strings with translation support, but no bundled translations.

## FAQ

**Does it make my site accessible or compliant?** No. See [docs/FAQ.md](docs/FAQ.md).

**Can editors see the tasks?** No, administrators only.

**What happens to my tasks if I delete the plugin?** They stay in the database.

More answers in [docs/FAQ.md](docs/FAQ.md).

## Running the tests

The tests are plain PHP scripts and need no WordPress, database or Composer:

```bash
php tests/test-rules.php
php tests/test-migrator.php
php tests/test-bootstrap.php accessibility-task-tracker.php
```

Each prints a "passed" line on success and exits non-zero on failure.

## Contributing

Friendly fixes, doc improvements and bug reports are welcome. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

Want to try it on a real site first? Follow the hands-on checklist in [docs/TESTING.md](docs/TESTING.md).

## About / Built with AI

This plugin was **designed and written by Maxxed AI**. The code is AI-generated and was human-reviewed and directed. We think you should know that.

An honest note: AI-written code can contain mistakes that look convincing. Please read the code and test it on a staging site before using it in production, and back up your database first. The code is small and commented to make that review easy.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
