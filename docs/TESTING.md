# Manual test checklist

A hands-on checklist for trying **Accessibility Task Tracker** on a real WordPress site before you rely on it. The automated tests cover the plugin's logic; this list covers what they can't: activation, the admin screens, saving, exporting and uninstalling.

> Use a throwaway site (LocalWP, Docker, or a staging copy), never a live one. Tick each box as you go and note anything odd.

**Environment:** WordPress ______  PHP ______  Theme ______  Date ______

## 1. Install and activate
- [ ] Copy the plugin folder into `wp-content/plugins/` (or upload the ZIP) and activate it.
- [ ] Activation shows no PHP warnings or notices (turn on `WP_DEBUG` and check `wp-content/debug.log`).
- [ ] The plugin appears in the Plugins list with the right name, version and author.
- [ ] Activating a second time, or alongside other plugins, causes no errors.

## 2. Menu and permissions
- [ ] A tasks menu appears with **Settings** and **About** sub-pages for administrators.
- [ ] Log in as a user *without* the required capability: the screen is hidden and a direct link is refused.

## 3. Main workflow
- [ ] Add a task: title, affected URL, severity and status all save and show after a reload.
- [ ] Edit the task, change its status, and confirm the list screen updates.
- [ ] Trash and restore a task.
- [ ] Settings: change the default severity and status, then add a new task and check the defaults apply.
- [ ] If you have older task data from a previous version, confirm it migrates without data loss.

## 4. Export
- [ ] Export tasks as CSV. Set the export limit to 1, then to a huge number: it stays within 1 to 1000.
- [ ] Titles starting with `=` or `@` are exported safely as text.

## 5. Edge cases
- [ ] A very long title and a URL with odd characters save and display correctly.
- [ ] Activating the plugin when another copy is already active shows a clear notice rather than a fatal error.
- [ ] The plugin makes no automated claim of WCAG compliance anywhere in its screens.

## 6. Uninstall
- [ ] Deactivate, then delete the plugin from the Plugins screen.
- [ ] No errors appear. Plugin options, if any, are removed:
  - [ ] `mts_att_settings` and `mts_att_schema_version` are gone from `wp_options`.
  - [ ] Decide whether task posts should remain; check the docs say what happens to them.
- [ ] Your own content (posts, pages, media, users) is untouched.

## 7. Accessibility and security quick pass
- [ ] You can reach every control with the keyboard alone, and the focus outline is visible.
- [ ] Every form field has a label, and messages are readable without relying on colour.
- [ ] Forms use nonces: submitting a saved form after logging out is rejected.
- [ ] Odd input (`<script>alert(1)</script>`, very long text, emoji) is shown as plain text, never run.

## Results
| Section | Pass / Fail | Notes |
|---|---|---|
| Install | | |
| Permissions | | |
| Workflow | | |
| Export | | |
| Edge cases | | |
| Uninstall | | |
| Accessibility / security | | |

Found a bug? Open an issue and include your WordPress and PHP versions, the steps, and what you expected.

---
*Written by Maxxed AI. The plugin and these docs are AI-generated, so please check results yourself.*
