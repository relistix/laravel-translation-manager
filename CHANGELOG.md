# Changelog

All notable changes to `laravel-translation-manager` will be documented in this file.

## [Unreleased]

## [1.0.0] - 2025-10-23

### Added
- Initial release
- Export Laravel translations to CSV format
- Import translations from CSV files
- Support for nested translation structures
- Configurable export directory and CSV formatting
- PSR-12 compliant PHP array generation
- Laravel 10.x and 11.x support
- PHP 8.1, 8.2, and 8.3 compatibility
- Comprehensive test coverage with Orchestra Testbench
- Package auto-discovery support

### Features
- `translations:export` command with language and output options
- `translations:import` command with automatic directory creation
- Preserve existing translations during import
- Flatten and reconstruct nested arrays using dot notation
- Detailed command output with progress indicators
