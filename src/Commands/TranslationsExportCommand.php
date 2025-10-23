<?php

namespace Relistix\TranslationManager\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TranslationsExportCommand extends Command
{
    protected $signature = 'translations:export
                          {--l|language= : Target language code (optional)}
                          {--o|output= : Output file path (optional)}';

    protected $description = 'Export translations to CSV format';

    public function handle(): int
    {
        $targetLanguage = $this->option('language');
        $outputPath = $this->option('output');

        // Determine output path
        if (! $outputPath) {
            $storageDir = config('translation-manager.export_directory');

            if (! File::exists($storageDir)) {
                File::makeDirectory($storageDir, 0755, true);
                $this->info("Created directory: {$storageDir}");
            }

            $fileName = $targetLanguage ?: config('translation-manager.source_language', 'en');
            $outputPath = "{$storageDir}/{$fileName}.csv";
        }

        // Get source language translations directory
        $sourceLang = config('translation-manager.source_language', 'en');
        $langPath = config('translation-manager.lang_path');
        $sourcePath = "{$langPath}/{$sourceLang}";

        if (! File::exists($sourcePath)) {
            $this->error("Source language directory not found at: {$sourcePath}");

            return self::FAILURE;
        }

        // Collect all translation files
        $files = File::files($sourcePath);
        $translations = [];
        $processedFiles = 0;

        $this->info('Scanning translation files...');

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $fileName = $file->getBasename('.php');
            $this->comment("Processing file: {$fileName}.php");

            // Load source language translations
            $sourceTranslations = include $file->getPathname();

            if (! is_array($sourceTranslations)) {
                continue;
            }

            // Flatten source translations
            $flattenedSource = $this->flattenArray($sourceTranslations, $fileName);

            // Load target language translations if specified
            $flattenedTarget = [];
            if ($targetLanguage) {
                $targetPath = "{$langPath}/{$targetLanguage}/{$fileName}.php";

                if (File::exists($targetPath)) {
                    $targetTranslations = include $targetPath;

                    if (is_array($targetTranslations)) {
                        $flattenedTarget = $this->flattenArray($targetTranslations, $fileName);
                    }
                }
            }

            // Merge translations
            foreach ($flattenedSource as $key => $sourceValue) {
                $translations[] = [
                    'handle' => $key,
                    'source' => $sourceValue,
                    'target' => $flattenedTarget[$key] ?? '',
                ];
            }

            $processedFiles++;
        }

        // Generate CSV
        $this->info('Generating CSV file...');

        $csvConfig = config('translation-manager.csv');
        $handle = fopen($outputPath, 'w');

        if (! $handle) {
            $this->error("Failed to create file: {$outputPath}");

            return self::FAILURE;
        }

        // Write header
        if ($targetLanguage) {
            fputcsv($handle, ['handle', $sourceLang, $targetLanguage], $csvConfig['delimiter'], $csvConfig['enclosure']);
        } else {
            fputcsv($handle, ['handle', $sourceLang], $csvConfig['delimiter'], $csvConfig['enclosure']);
        }

        // Write rows
        foreach ($translations as $row) {
            if ($targetLanguage) {
                fputcsv($handle, [$row['handle'], $row['source'], $row['target']], $csvConfig['delimiter'], $csvConfig['enclosure']);
            } else {
                fputcsv($handle, [$row['handle'], $row['source']], $csvConfig['delimiter'], $csvConfig['enclosure']);
            }
        }

        fclose($handle);

        // Display summary
        $this->newLine();
        $this->info('Export completed successfully!');
        $this->line("Files processed: {$processedFiles}");
        $this->line('Translation keys: '.count($translations));
        $this->line("Output file: {$outputPath}");

        return self::SUCCESS;
    }

    protected function flattenArray(array $array, string $prefix = ''): array
    {
        $result = [];

        foreach ($array as $key => $value) {
            $newKey = $prefix ? "{$prefix}.{$key}" : $key;

            if (is_array($value)) {
                $result = array_merge($result, $this->flattenArray($value, $newKey));
            } else {
                $result[$newKey] = $value;
            }
        }

        return $result;
    }
}
