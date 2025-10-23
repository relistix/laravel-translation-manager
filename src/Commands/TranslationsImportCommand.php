<?php

namespace Relistix\TranslationManager\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class TranslationsImportCommand extends Command
{
    protected $signature = 'translations:import
                          {file : Path to CSV file}
                          {language : Target language code}';

    protected $description = 'Import translations from CSV file';

    protected array $fileContents = [];

    protected int $keysImported = 0;

    protected array $filesModified = [];

    public function handle(): int
    {
        $filePath = $this->argument('file');
        $language = $this->argument('language');

        // Validate CSV file
        if (! File::exists($filePath)) {
            $this->error("File not found: {$filePath}");

            return self::FAILURE;
        }

        if (! is_readable($filePath)) {
            $this->error("File is not readable: {$filePath}");

            return self::FAILURE;
        }

        // Validate language code
        if (! preg_match('/^[a-z]{2}$/', $language)) {
            $this->error('Language code must be a 2-letter code (e.g., en, cs, de)');

            return self::FAILURE;
        }

        // Create language directory if needed
        $langPath = config('translation-manager.lang_path');
        $languageDir = "{$langPath}/{$language}";

        if (! File::exists($languageDir)) {
            File::makeDirectory($languageDir, 0755, true);
            $this->info("Created language directory: {$languageDir}");
        }

        // Parse CSV file
        $this->info('Parsing CSV file...');

        $csvConfig = config('translation-manager.csv');
        $handle = fopen($filePath, 'r');

        if (! $handle) {
            $this->error("Failed to open file: {$filePath}");

            return self::FAILURE;
        }

        // Skip header row
        $header = fgetcsv($handle, 0, $csvConfig['delimiter'], $csvConfig['enclosure']);

        if (! $header || count($header) < 2) {
            $this->error('Invalid CSV format. Expected at least 2 columns (handle, translation)');
            fclose($handle);

            return self::FAILURE;
        }

        // Process each row
        $rowNumber = 1;

        while (($row = fgetcsv($handle, 0, $csvConfig['delimiter'], $csvConfig['enclosure'])) !== false) {
            $rowNumber++;

            if (count($row) < 2) {
                $this->warn("Skipping row {$rowNumber}: insufficient columns");

                continue;
            }

            $handleKey = $row[0];
            $translation = $row[1];

            // Skip empty handles
            if (empty($handleKey)) {
                continue;
            }

            // Extract file name and key path
            $parts = explode('.', $handleKey, 2);

            if (count($parts) < 2) {
                $this->warn("Skipping row {$rowNumber}: invalid handle format '{$handleKey}'");

                continue;
            }

            $fileName = $parts[0];
            $keyPath = $parts[1];

            // Load or initialize file content
            if (! isset($this->fileContents[$fileName])) {
                $this->fileContents[$fileName] = $this->loadTranslationFile($language, $fileName);
            }

            // Set the translation value
            Arr::set($this->fileContents[$fileName], $keyPath, $translation);
            $this->keysImported++;
        }

        fclose($handle);

        // Write all modified files
        $this->info('Writing translation files...');

        foreach ($this->fileContents as $fileName => $content) {
            $filePath = "{$langPath}/{$language}/{$fileName}.php";
            $this->writeTranslationFile($filePath, $content);
            $this->filesModified[] = $fileName;
            $this->comment("Updated: {$fileName}.php");
        }

        // Display summary
        $this->newLine();
        $this->info('Import completed successfully!');
        $this->line('Language: '.$language);
        $this->line('Files modified: '.count($this->filesModified));
        $this->line('Keys imported: '.$this->keysImported);

        return self::SUCCESS;
    }

    protected function loadTranslationFile(string $language, string $fileName): array
    {
        $langPath = config('translation-manager.lang_path');
        $filePath = "{$langPath}/{$language}/{$fileName}.php";

        if (File::exists($filePath)) {
            $content = include $filePath;

            return is_array($content) ? $content : [];
        }

        return [];
    }

    protected function writeTranslationFile(string $filePath, array $content): void
    {
        $export = $this->varExport($content, 0);

        $phpContent = <<<PHP
<?php

return {$export};

PHP;

        File::put($filePath, $phpContent);
    }

    protected function varExport(mixed $var, int $indent = 0): string
    {
        if (is_array($var)) {
            $indexed = array_keys($var) === range(0, count($var) - 1);
            $lines = [];

            foreach ($var as $key => $value) {
                $exportedValue = $this->varExport($value, $indent + 1);

                if ($indexed) {
                    $lines[] = str_repeat('    ', $indent + 1).$exportedValue;
                } else {
                    $exportedKey = is_string($key) ? "'".addslashes($key)."'" : $key;
                    $lines[] = str_repeat('    ', $indent + 1).$exportedKey.' => '.$exportedValue;
                }
            }

            if (empty($lines)) {
                return '[]';
            }

            $openBracket = '[';
            $closeBracket = str_repeat('    ', $indent).']';

            return $openBracket."\n".implode(",\n", $lines).",\n".$closeBracket;
        }

        if (is_string($var)) {
            // Handle multiline strings and special characters
            $escaped = str_replace(['\\', "'"], ['\\\\', "\\'"], $var);

            return "'{$escaped}'";
        }

        if (is_bool($var)) {
            return $var ? 'true' : 'false';
        }

        if (is_null($var)) {
            return 'null';
        }

        return var_export($var, true);
    }
}
