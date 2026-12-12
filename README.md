# Accessibility Task Tracker

[![CI](https://github.com/go2max/accessibility-task-tracker-lite/actions/workflows/ci.yml/badge.svg)](https://github.com/go2max/accessibility-task-tracker-lite/actions/workflows/ci.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)
![WordPress 6.2+](https://img.shields.io/badge/WordPress-6.2%2B-21759b.svg)

**A private, admin-only to-do list for accessibility fixes, inside WordPress.** Someone reviews a page and spots a problem; this plugin turns it into a task with a severity, a status and the affected URL, so it gets fixed and checked off. Export to CSV when you need to report progress.

![Task list with colour-and-text severity and status badges](assets/screenshots/task-list.png)

It is a **tracker, not a scanner**: it records what people found, and never claims to audit your site or certify WCAG conformance.

## Features

- **Tasks** with four severities (Low, Medium, High, Critical) and four statuses (Open, In Progress, Blocked, Resolved)
- **Affected URL** per task, shown as a link in the list
- **Notes** in the normal WordPress editor
- **Badges** in the list that carry meaning in text, not colour alone
- **CSV export** with spreadsheet-formula protection (up to 1,000 tasks per file)
- **Settings** for default severity, default status and export size
- **Administrators only**: every capability maps to `manage_options`
- **Nothing public**: no front-end output, no REST endpoints, no external requests, no tracking
- **Its own admin screens pass axe-core** (WCAG 2.2 AA rules) with no violations in plugin markup

| Edit a task | Settings |
|---|---|
| ![Task edit screen with the Task Details box: severity, workflow status and affected URL](assets/screenshots/edit-task.png) | ![Settings page: default severity, default status, CSV export limit](assets/screenshots/settings.png) |

## Install

**As a zip:** on GitHub choose *Code > Download ZIP* (or a release zip, when one is published), then in WordPress go to *Plugins > Add New > Upload Plugin*, upload it, and activate **Accessibility Task Tracker**.

**From source:**

```bash
cd wp-content/plugins
git clone https://github.com/go2max/accessibility-task-tracker-lite.git accessibility-task-tracker
```

Then activate it under *Plugins*. No build step; `composer` is only needed to run the tests.

## Usage

1. Go to **Accessibility Tasks > Add Accessibility Task**.
2. Write a short, specific title (for example "Logo image has no alt text"), choose a severity and status, paste the affected URL, and describe the fix in the editor.
3. Publish. Move the task through **In Progress**, **Blocked** and **Resolved** as work happens.
4. Click **Export accessibility tasks** above the list to download a CSV.
5. Under **Accessibility Tasks > Settings**, set the severity and status new tasks start with.

More: [User guide](docs/USER_GUIDE.md) · [How it works](docs/HOW_IT_WORKS.md) · [Manual test checklist](docs/TESTING.md)

## FAQ

**Does it make my site accessible or compliant?**
No. It helps you organise fixes that people identify. It makes no compliance or legal claims.

**Who can see the tasks?**
Administrators only (`manage_options`). Tasks are never shown on the public site.

**Where is the data stored?**
Each task is a private `a11y_task` post. Severity, status and URL are post meta (`_mts_att_severity`, `_mts_att_status`, `_mts_att_url`); settings are one option, `mts_att_settings`.

**What happens to my tasks if I delete the plugin?**
Settings are removed; task records are kept so you don't lose your history by accident.

**I used version 1.0. Will my tasks survive the upgrade?**
Yes. Old field values are copied to the new keys once, without overwriting or deleting anything (trashed tasks included).

More in [docs/FAQ.md](docs/FAQ.md).

## Requirements

- WordPress 6.2 or later (tested on 7.2)
- PHP 7.4 or later (CI runs 7.4, 8.1, 8.3 and 8.4)

## Contributing

Issues and pull requests are welcome; see [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md). To run the checks locally:

```bash
composer install
composer lint   # php -l on every file
composer test   # PHPUnit, no WordPress or database needed
```

The code was written with AI assistance and is human-reviewed; as with any plugin, try it on a staging site first.

## License

[GPL-2.0-or-later](LICENSE)
