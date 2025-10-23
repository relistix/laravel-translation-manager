<?php

namespace Relistix\TranslationManager\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Relistix\TranslationManager\TranslationManagerServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            TranslationManagerServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Set up test environment
        $app['config']->set('translation-manager.export_directory', storage_path('language'));
        $app['config']->set('translation-manager.source_language', 'en');
        $app['config']->set('translation-manager.lang_path', lang_path());
        $app['config']->set('translation-manager.csv', [
            'delimiter' => ',',
            'enclosure' => '"',
            'escape' => '\\',
        ]);
    }
}
