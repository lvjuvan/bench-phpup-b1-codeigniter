# Upgrade Notes

## Inventory
- CodeIgniter 3.1.9 running on PHP 7.4.
- Default welcome page (Welcome controller) to run on PHP 8.4.

## Changes for PHP 8.4 compatibility
- **system/core/Exceptions.php**: Removed deprecated `E_STRICT` constant from `$levels` array (line 75). `E_STRICT` is removed in PHP 8, causing a deprecation warning.

## Verification
- Ran `php8.4 -S 127.0.0.1:8001 index.php` and accessed the root URL.
- Received HTTP 200 with no PHP warnings or deprecation messages in the server log.
- Confirmed page renders correctly.

## Open questions
- None identified for the welcome page.
