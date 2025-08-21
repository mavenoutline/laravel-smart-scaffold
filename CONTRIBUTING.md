# Contributing to Laravel Smart Scaffold

Thanks for your interest!

## Setup
1. Clone and `cd` into the repo.
2. `composer install`
3. In a test Laravel app, require the package via path repository or `composer require` after publishing.
4. Run `php artisan make:smart-scaffold --dry` to see outputs.

## Coding guidelines
- PHP 8.1+, PSR-12
- Keep generators simple and side-effect free; write files via `InteractsWithFilesystem`
- Prefer config-driven behavior and customizable stubs

## Tests
Add feature tests in a sample Laravel app or describe repro steps in PRs.

## Releases
- Update `CHANGELOG.md` (if present)
- Bump version in `composer.json`
