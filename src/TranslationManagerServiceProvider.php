<?php

namespace Relistix\TranslationManager;

use Illuminate\Support\ServiceProvider;
use Relistix\TranslationManager\Commands\TranslationsExportCommand;
use Relistix\TranslationManager\Commands\TranslationsImportCommand;

class TranslationManagerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/Config/translation-manager.php',
            'translation-manager'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Register commands
            $this->commands([
                TranslationsExportCommand::class,
                TranslationsImportCommand::class,
            ]);

            // Publish configuration
            $this->publishes([
                __DIR__.'/Config/translation-manager.php' => config_path('translation-manager.php'),
            ], 'translation-manager-config');
        }
    }
}
