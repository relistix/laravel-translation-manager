# Laravel Translation Manager

[![Latest Version on Packagist](https://img.shields.io/packagist/v/relistix/laravel-translation-manager.svg?style=flat-square)](https://packagist.org/packages/relistix/laravel-translation-manager)
[![Total Downloads](https://img.shields.io/packagist/dt/relistix/laravel-translation-manager.svg?style=flat-square)](https://packagist.org/packages/relistix/laravel-translation-manager)
[![License](https://img.shields.io/packagist/l/relistix/laravel-translation-manager.svg?style=flat-square)](https://packagist.org/packages/relistix/laravel-translation-manager)

A Laravel package for managing PHP translation files with CSV export/import capabilities. Simplify your localization workflow by exporting translations to CSV for easy editing and importing them back into your Laravel application.

## Features

- ✅ Export Laravel translations to CSV format
- ✅ Import translations from CSV files
- ✅ Support for nested translation structures
- ✅ Create new language files or update existing ones
- ✅ Preserve existing translations when importing
- ✅ Configurable export directory and CSV formatting
- ✅ PSR-12 compliant PHP array formatting
- ✅ Laravel 10.x and 11.x support
- ✅ PHP 8.1, 8.2, and 8.3 compatible

## Installation

You can install the package via composer:

```bash
composer require relistix/laravel-translation-manager
```

The package will automatically register itself using Laravel's package auto-discovery.

## Configuration

Optionally, you can publish the configuration file:

```bash
php artisan vendor:publish --tag=translation-manager-config
```

This will create a `config/translation-manager.php` file with the following options:

```php
return [
    // Default export directory for CSV files
    'export_directory' => storage_path('language'),

    // Primary language that serves as the source for translations
    'source_language' => 'en',

    // Path to your Laravel translation files
    'lang_path' => lang_path(),

    // CSV formatting options
    'csv' => [
        'delimiter' => ',',
        'enclosure' => '"',
        'escape' => '\\',
    ],
];
```

## Usage

### Exporting Translations

#### Export source language only (English by default)

```bash
php artisan translations:export
```

This will create a CSV file at `storage/language/en.csv` with two columns: `handle` and `en`.

#### Export with a specific target language

```bash
php artisan translations:export --language=cs
```

This will create a CSV file at `storage/language/cs.csv` with three columns: `handle`, `en`, and `cs`.

#### Export to a custom path

```bash
php artisan translations:export --output=/path/to/translations.csv
```

#### Short option syntax

```bash
php artisan translations:export -l cs -o /path/to/translations.csv
```

### Importing Translations

#### Import translations to a new language

```bash
php artisan translations:import storage/language/de.csv de
```

This will:
- Create the `lang/de/` directory if it doesn't exist
- Create or update translation files based on the CSV content
- Preserve existing translations not included in the CSV

#### Import translations to update an existing language

```bash
php artisan translations:import storage/language/cs.csv cs
```

This will update existing Czech translations while preserving any keys not in the CSV file.

### CSV Format

The CSV file should have the following format:

**For Export (with target language):**
```csv
handle,en,cs
brands.featured_brands,"Featured Brands","Doporučené značky"
brands.no_brands_available,"No brands available","Žádné značky nejsou k dispozici"
notifications.points_sent.subject,"Points Sent Successfully","Úspěšně odeslané body"
```

**For Import:**
```csv
handle,translation
brands.featured_brands,"Vorgestellte Marken"
brands.no_brands_available,"Keine Marken verfügbar"
notifications.points_sent.subject,"Punkte erfolgreich gesendet"
```

### Working with Nested Translations

The package automatically handles nested translation structures using dot notation:

**Original PHP file** (`lang/en/notifications.php`):
```php
return [
    'thank_you' => 'Thank you!',
    'points_sent' => [
        'subject' => 'Points Sent Successfully',
        'greeting' => 'Hello :name',
    ],
];
```

**Exported CSV:**
```csv
handle,en
notifications.thank_you,"Thank you!"
notifications.points_sent.subject,"Points Sent Successfully"
notifications.points_sent.greeting,"Hello :name"
```

When importing, the package will automatically reconstruct the nested array structure.

## Workflow Example

### Step 1: Export current translations with target language

```bash
php artisan translations:export --language=cs
```

### Step 2: Edit the CSV file

Open `storage/language/cs.csv` in your preferred spreadsheet application and edit the Czech translations.

### Step 3: Import the updated translations

```bash
php artisan translations:import storage/language/cs.csv cs
```

### Step 4: Create a new language

Edit the CSV file to create German translations, then import:

```bash
php artisan translations:import storage/language/de.csv de
```

## Testing

Run the test suite:

```bash
composer test
```

Run code style checks:

```bash
composer pint
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

### Development Setup

```bash
# Clone the repository
git clone https://github.com/relistix/laravel-translation-manager.git

# Install dependencies
cd laravel-translation-manager
composer install

# Run tests
composer test
```

## Security

If you discover any security related issues, please email info@relistix.com instead of using the issue tracker.

## Credits

- [Relistix](https://github.com/relistix)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

## Support

- **Documentation**: This README
- **Issues**: [GitHub Issues](https://github.com/relistix/laravel-translation-manager/issues)
- **Email**: info@relistix.com
