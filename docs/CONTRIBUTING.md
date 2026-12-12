# Contributing

Thanks for helping! Small, kind, clear contributions are best.

1. Open an issue describing the bug or idea, or go straight to a pull request for small fixes.
2. Keep to WordPress coding standards and the existing style.
3. Do not add scanning, remote calls or tracking; the plugin's promise is that it stays a private tracker.
4. Run the checks before sending a change (CI runs the same on PHP 7.4 to 8.4):
   ```bash
   composer install
   composer lint
   composer test
   ```
5. Add a PHPUnit test in `tests/` for any new logic or bug fix.
6. Comment the *why*, in plain language.

Since much of this code was AI-written, careful human review of every change is especially appreciated.
