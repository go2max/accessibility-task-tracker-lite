# How It Works

## File map

```
accessibility-task-tracker.php            Plugin header, constants, loads classes, hooks activation/migration
uninstall.php                             Deletes settings options (keeps tasks)
includes/class-mts-accessibility-task-tracker.php   Controller: post type, meta box, pages, list columns, export
includes/class-mts-att-rules.php          Pure validation helpers (severity, status, export limit, CSV safety)
includes/class-mts-att-migrator.php       One-time 1.0 -> 1.1 meta key migration
assets/admin.css                          Styling, loaded only on this plugin's screens
languages/                                Place for translation files
tests/                                    PHPUnit tests (no WordPress needed)
```

## Architecture

Three classes, no autoloader, no dependencies:

- `MTS_Accessibility_Task_Tracker` talks to WordPress.
- `MTS_ATT_Rules` knows what values are allowed. It never touches WordPress, so it is trivially testable.
- `MTS_ATT_Migrator` upgrades old data.

## Data flow

**Saving a task:** edit screen -> nonce + capability check -> each field goes through `MTS_ATT_Rules` (or `esc_url_raw`) -> `update_post_meta`.

**Displaying the list:** `columns()` defines headers, `column()` prints each cell with escaping.

**Exporting:** button (nonce link) -> `admin-post.php?action=mts_att_export` -> admin check -> `get_posts` limited by the export limit -> `fputcsv` to `php://output`, with each text cell through `csv_cell()`.

## Stored data

| Where | Key | Meaning |
|---|---|---|
| Post type | `a11y_task` | One post per task |
| Post meta | `_mts_att_severity` | low / medium / high / critical |
| Post meta | `_mts_att_status` | open / in-progress / blocked / resolved |
| Post meta | `_mts_att_url` | Affected URL |
| Option | `mts_att_settings` | `default_severity`, `default_status`, `export_limit` (not autoloaded) |
| Option | `mts_att_schema_version` | Last migrated data version |
| Legacy meta | `_att_severity`, `_att_status`, `_att_url` | 1.0 keys, read once by the migrator, never deleted |

## Hooks the plugin uses

`init`, `add_meta_boxes`, `save_post_a11y_task`, `admin_enqueue_scripts`, `admin_menu`, `admin_post_mts_att_export`, `admin_notices`, `admin_init`, `manage_a11y_task_posts_columns`, `manage_a11y_task_posts_custom_column`, `plugin_action_links_{plugin}`, plus the activation hook.

The plugin does not define its own custom actions or filters.

## Security

- Capability: everything maps to `manage_options`.
- Nonces on the task form, settings form and export link.
- Allow-listed values; URLs through `esc_url_raw`; output escaped.
- Post type is non-public with REST disabled.

## Safety limit

Exports are capped at 1,000 tasks (`MTS_ATT_Rules::MAX_EXPORT_LIMIT`) so a huge site cannot run out of memory during a download.
