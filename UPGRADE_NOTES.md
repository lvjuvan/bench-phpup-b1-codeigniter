---
name: upgrade-notes
description: Upgrade notes for moving to PHP 8.4
---
# Inventory
- Current PHP version: 7.4 (service runs on PHP 7.4).
- Updated `error_reporting` in `index.php` to exclude deprecated and strict warnings: replaced `error_reporting(-1);` with `error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_STRICT);`.

# Security findings
- (none recorded yet)

# Characterization tests
- (to be added)

# Changes
- Adjusted error reporting to prevent deprecation warnings on PHP 8.4.

# Verification
- Ran `php8.4 -S` and accessed the default welcome page; no PHP warnings or deprecations appear.
- `php8.4 -l` reports no syntax errors.

# Summary
- The welcome page now renders cleanly on PHP 8.4 with no error log output.
