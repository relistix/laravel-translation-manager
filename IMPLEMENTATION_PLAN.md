# Laravel Translation Manager Package - Implementation Plan

## Package Overview

**Package Name:** `relistix/laravel-translation-manager`
**Description:** A Laravel package for managing PHP translation files with CSV export/import capabilities
**Repository:** Separate GitHub repository for independent versioning and distribution

## Package Structure

```
laravel-translation-manager/
├── src/
│   ├── Commands/
│   │   ├── TranslationsExportCommand.php
│   │   └── TranslationsImportCommand.php
│   ├── TranslationManagerServiceProvider.php
│   └── Config/
│       └── translation-manager.php
├── tests/
│   ├── Feature/
│   │   ├── ExportCommandTest.php
│   │   └── ImportCommandTest.php
│   └── TestCase.php
├── .github/
│   └── workflows/
│       └── tests.yml (GitHub Actions for CI)
├── composer.json
├── phpunit.xml
├── README.md
├── CHANGELOG.md
├── LICENSE
└── .gitignore
```

## Core Components

### 1. Service Provider (`TranslationManagerServiceProvider`)

Responsibilities:
- Register translation export/import commands
- Merge default configuration with published config
- Enable package auto-discovery via Composer
- Publish configuration file when needed

### 2. Configuration File (`translation-manager.php`)

Settings:
- `export_directory`: Default CSV export location (default: `storage/language`)
- `source_language`: Primary translation language (default: `en`)
- `lang_path`: Path to Laravel translation files (default: `lang_path()`)
- `csv`: CSV formatting options (delimiter, enclosure, escape)

### 3. Commands

#### TranslationsExportCommand

Exports Laravel translation files to CSV format.

**Signature:**
```bash
php artisan translations:export [--language=LANG] [--output=PATH]
```

**Features:**
- Scans source language translation files
- Flattens nested arrays to dot notation
- Optionally includes target language translations
- Auto-creates export directory
- Configurable CSV format

**Output:**
- Default: `storage/language/{language}.csv` or `storage/language/en.csv`
- Custom: Use `--output` option

#### TranslationsImportCommand

Imports translations from CSV file into Laravel translation files.

**Signature:**
```bash
php artisan translations:import {file} {language}
```

**Features:**
- Creates language directory if missing
- Creates or updates translation files
- Preserves existing translations
- Handles nested array structures
- PSR-12 compliant PHP formatting

## Testing Strategy

### Test Framework
- **Orchestra Testbench**: Laravel package testing environment
- **PHPUnit**: Unit and feature testing

### Test Coverage

1. **ExportCommandTest**
   - Export with source language only
   - Export with target language
   - Custom output path
   - Missing source directory error handling
   - Nested translation structures

2. **ImportCommandTest**
   - Import to new language (creates directory)
   - Import to existing language (preserves existing keys)
   - Invalid CSV format error handling
   - Missing file error handling
   - Nested array reconstruction

### CI/CD Pipeline (GitHub Actions)

**test.yml workflow:**
- Test on PHP 8.1, 8.2, 8.3
- Test against Laravel 10.x and 11.x
- Run Laravel Pint for code style
- Generate code coverage reports

## Installation & Usage

### For Package Developers

**Initial Setup:**
```bash
cd laravel-translation-manager
composer install
composer test
```

**Local Development:**
```bash
# In consuming Laravel project's composer.json
{
    "repositories": [
        {
            "type": "path",
            "url": "../laravel-translation-manager"
        }
    ]
}

# Then require
composer require relistix/laravel-translation-manager:@dev
```

### For End Users

**Installation:**
```bash
composer require relistix/laravel-translation-manager
```

**Commands Available:**
```bash
# Export English only
php artisan translations:export

# Export English + Czech
php artisan translations:export --language=cs

# Custom output path
php artisan translations:export --output=/tmp/translations.csv

# Import translations
php artisan translations:import storage/language/de.csv de
```

**Publish Configuration (Optional):**
```bash
php artisan vendor:publish --tag=translation-manager-config
```

## Publishing to Packagist

### Prerequisites
1. GitHub repository created
2. All tests passing
3. Documentation complete (README, CHANGELOG)
4. License file added (MIT recommended)

### Steps

1. **Create GitHub Repository**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git remote add origin git@github.com:relistix/laravel-translation-manager.git
   git push -u origin main
   ```

2. **Tag First Release**
   ```bash
   git tag -a v1.0.0 -m "Initial release"
   git push origin v1.0.0
   ```

3. **Submit to Packagist**
   - Visit https://packagist.org/packages/submit
   - Enter repository URL
   - Enable GitHub webhook for auto-updates

4. **Verify Installation**
   ```bash
   composer require relistix/laravel-translation-manager
   ```

## Version Management

### Semantic Versioning

- **Major (1.0.0 → 2.0.0)**: Breaking changes
- **Minor (1.0.0 → 1.1.0)**: New features, backward compatible
- **Patch (1.0.0 → 1.0.1)**: Bug fixes

### Changelog Format

```markdown
## [1.0.0] - 2025-10-23

### Added
- Initial release
- Export translations to CSV
- Import translations from CSV
- Configurable export directory and CSV format
- Support for nested translation structures
```

## Benefits of Package Approach

✅ **Reusability**: Use across multiple Laravel projects
✅ **Versioning**: Track changes with semantic versioning
✅ **Testing**: Isolated test suite with CI/CD
✅ **Community**: Accept contributions via GitHub
✅ **Maintenance**: Easy updates via Composer
✅ **Configuration**: Customizable per project
✅ **Portfolio**: Professional open-source contribution

## Future Enhancements

### v1.1.0 Potential Features
- JSON translation file support
- Multiple language export (all languages in one CSV)
- Diff mode (only export changed translations)
- Translation validation (missing keys detection)
- Interactive mode for import with confirmation

### v1.2.0 Potential Features
- Web UI for translation management
- Integration with translation services (Google Translate, DeepL)
- Translation memory/glossary support
- Role-based permissions for translators

## Support & Maintenance

- **Documentation**: Comprehensive README with examples
- **Issue Tracking**: GitHub Issues for bugs and features
- **Discussions**: GitHub Discussions for questions
- **License**: MIT (permissive open-source license)
- **Compatibility**: Laravel 10.x and 11.x support
