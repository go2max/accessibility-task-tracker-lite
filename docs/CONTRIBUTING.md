# Contributing

Thanks for helping! Small, kind, clear contributions are best.

1. Open an issue describing the bug or idea, or go straight to a pull request for small fixes.
2. Keep to WordPress coding standards and the existing style.
3. Do not add scanning, remote calls or tracking; the plugin's promise is that it stays a private tracker.
4. Run the tests before sending a change:
   ```bash
   for f in $(find . -name '*.php'); do php -l "$f"; done
   php tests/test-rules.php
   php tests/test-migrator.php
   php tests/test-bootstrap.php accessibility-task-tracker.php
   ```
5. Add a test for new logic in `includes/class-mts-att-rules.php`.
6. Comment the *why*, in plain language.

Since much of this code was AI-written, careful human review of every change is especially appreciated.
