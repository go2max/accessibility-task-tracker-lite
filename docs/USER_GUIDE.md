# User Guide

## Creating a task

**Accessibility Tasks > Add New**

| Field | What to put there |
|---|---|
| Title | A short, specific problem, e.g. "Contact form errors not announced" |
| Editor | Notes: what you saw, how to fix it, who is on it |
| Severity | Low, Medium, High or Critical, your own judgement |
| Workflow status | Open, In Progress, Blocked, Resolved |
| Affected URL | The page where the problem lives |

New tasks start with the defaults from Settings.

## Reading the list

The list shows Task, Severity, Status, Affected URL (as the site name, linking to the page) and Date. Severity and status appear as colored badges: red for Critical and Blocked, amber for High and In Progress, green for Resolved.

## Settings

**Accessibility Tasks > Settings**

- **Default severity / status** for new tasks.
- **CSV export limit**: how many tasks one export includes. Allowed range 1 to 1,000. Empty or invalid values become 1,000.

## Exporting

Open the task list and click **Export accessibility tasks**. You get a UTF-8 CSV with columns: ID, Title, Severity, Status, Affected URL, Notes (HTML stripped), Modified GMT. Cells starting with `=`, `+`, `-` or `@` get a leading apostrophe so spreadsheets treat them as text.

Trashed tasks are not exported. Tasks are exported oldest first.

## The About page

A short reminder that this is a workflow tool only.

## Tips

- One problem per task keeps statuses honest.
- Use Blocked with a note saying what you are waiting for.
- Re-test before marking Resolved.
