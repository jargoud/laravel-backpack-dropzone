# Changelog

All notable changes to `laravel-backpack-dropzone` will be documented in this file

## 4.2.0 - 2026-12-28

- Allow Testbench 10-11 and PHPUnit 11-12 to test against Laravel 12 and 13
- Replace deprecated `Rule` interface with `ValidationRule` in the `Dropzone` rule (`passes()` is now protected, `message()` is removed)
- Rename service provider `NAMESPACE` constant to `PACKAGE_NAME`
- Add Laravel Pint and apply its code style

## 4.1.1 - 2026-08-06

- Support for Laravel 13

## 4.1.0 - 2025-09-02

- Support for Laravel 12

## 4.0.0 - 2024-11-20

- Support for PHP 8.3
- Support for Laravel 11
- Support for Backpack 6

## 3.0.0 - 2023-05-24

- Support for PHP 8.2
- Support for Laravel 10
- Support for Backpack 5

## 2.0.1 - 2022-07-18

- Add default config for CRUD::addField example in README.md

## 2.0.0 - 2022-05-20

- Allow Laravel 9.x
- Move assets locations to match Laravel 9.x location

## 1.2.0 - 2022-05-20

- Update NPM requirements
- Fix input displayed but not uploaded files
- Add field option to allow upload of multiple files
- Add rule parameter to determine if a file should be allowed

## 1.1.2 - 2021-05-12

- Fix Dropzone validation rule to use the configured disk

## 1.1.1 - 2021-05-12

- Add config key to specify the uploads destination disk

## 1.1.0 - 2021-04-08

- Update Laravel requirements
- Update PHP requirements
- Fix input populate when multiple Dropzone instances
- Fix input value after uploaded file is removed
- Add field option to customize the "Open file" label in dropzone field view
- Add field option to allow deleting current value

## 1.0.0 - 2021-03-11

- Initial release
