<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Export Directory
    |--------------------------------------------------------------------------
    |
    | The default directory where translation CSV files will be exported.
    | This directory will be created automatically if it doesn't exist.
    |
    */

    'export_directory' => storage_path('language'),

    /*
    |--------------------------------------------------------------------------
    | Source Language
    |--------------------------------------------------------------------------
    |
    | The primary language that serves as the source for translations.
    | This is typically 'en' for English in most Laravel applications.
    |
    */

    'source_language' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Language Path
    |--------------------------------------------------------------------------
    |
    | The path to your Laravel translation files. By default, this uses
    | Laravel's lang_path() helper which points to the lang/ directory.
    |
    */

    'lang_path' => lang_path(),

    /*
    |--------------------------------------------------------------------------
    | CSV Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for CSV file generation and parsing.
    |
    */

    'csv' => [
        'delimiter' => ',',
        'enclosure' => '"',
        'escape' => '\\',
    ],

];
