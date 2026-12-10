# Upgrade Notes for CodeIgniter 3.1.9 Application

## Inventory

- **Project:** CodeIgniter 3.1.9 with a small demo app (`application/controllers/Bench.php`, `Welcome.php`).
- **Current PHP requirement (composer.json):** `>=5.3.7`.
- **Current runtime version:** The test suite runs on PHP 7.4 in this sandbox.
- **Target PHP version:** PHP 8.4 (the default `php` command points to PHP 8.4).
- **Entry points:** `index.php` (front controller), `application/controllers/*`.
- **Test suite:** PHPUnit tests under `tests/` (run with `vendor/bin/phpunit`).
- **Database:** No `pooch-db.conf` present; tests that need a DB will fail unless a local empty config is provided.

## Security findings

*To be filled after running static analysis tools.*

## Characterization tests (old PHP)

*To be filled after running the test suite on PHP 7.4.*

## Rector upgrades

*To be filled after applying Rector transformations.*

## Remaining fixes

*To be filled after manual fixes.*

## Security fixes

*To be filled after addressing security findings.*

## Verification

*To be filled after final test run on PHP 8.4.*
