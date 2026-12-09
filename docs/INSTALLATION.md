# Installation

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer
- An administrator account

## Option 1: Upload a zip

1. Zip the plugin folder so that `accessibility-task-tracker.php` sits inside a folder named `accessibility-task-tracker`.
2. In WordPress go to **Plugins > Add New > Upload Plugin**.
3. Choose the zip, click **Install Now**, then **Activate**.

## Option 2: Copy the folder

1. Copy the folder to `wp-content/plugins/accessibility-task-tracker/`.
2. Open **Plugins** and click **Activate**.

## After activating

- A new **Accessibility Tasks** menu appears (with a universal-access icon).
- Default settings are saved: severity Medium, status Open, export limit 1,000.
- Review **Accessibility Tasks > Settings** if you want different defaults.

## Updating

Replace the folder with the new version. If an old 1.0 install is detected, task data is migrated automatically the next time an admin page loads. Nothing is deleted.

## Uninstalling

Use **Plugins > Delete**. Settings are removed. Your tasks are kept in the database; delete them first (Accessibility Tasks > trash) if you want them gone.

## Trying it on a staging site first

Recommended. This plugin was written by AI and reviewed by humans; a quick staging test costs nothing.
