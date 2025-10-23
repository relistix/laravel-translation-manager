<?php

namespace Relistix\TranslationManager\Tests\Feature;

use Illuminate\Support\Facades\File;
use Relistix\TranslationManager\Tests\TestCase;

class ExportCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Create test translation files
        $this->createTestTranslations();
    }

    protected function tearDown(): void
    {
        // Clean up test files
        $this->cleanupTestFiles();

        parent::tearDown();
    }

    /** @test */
    public function it_exports_english_translations_only(): void
    {
        $this->artisan('translations:export')
            ->expectsOutput('Scanning translation files...')
            ->assertExitCode(0);

        $csvPath = storage_path('language/en.csv');
        $this->assertFileExists($csvPath);

        $csv = array_map('str_getcsv', file($csvPath));
        $this->assertEquals(['handle', 'en'], $csv[0]);
        $this->assertGreaterThan(1, count($csv));
    }

    /** @test */
    public function it_exports_with_target_language(): void
    {
        $this->artisan('translations:export', ['--language' => 'cs'])
            ->expectsOutput('Scanning translation files...')
            ->assertExitCode(0);

        $csvPath = storage_path('language/cs.csv');
        $this->assertFileExists($csvPath);

        $csv = array_map('str_getcsv', file($csvPath));
        $this->assertEquals(['handle', 'en', 'cs'], $csv[0]);
    }

    /** @test */
    public function it_exports_to_custom_path(): void
    {
        $customPath = storage_path('custom-export.csv');

        $this->artisan('translations:export', ['--output' => $customPath])
            ->assertExitCode(0);

        $this->assertFileExists($customPath);

        // Cleanup
        File::delete($customPath);
    }

    /** @test */
    public function it_handles_nested_translations(): void
    {
        $this->artisan('translations:export')
            ->assertExitCode(0);

        $csvPath = storage_path('language/en.csv');
        $csv = array_map('str_getcsv', file($csvPath));

        // Find nested key
        $nestedFound = false;
        foreach ($csv as $row) {
            if (isset($row[0]) && str_contains($row[0], 'messages.welcome')) {
                $nestedFound = true;
                break;
            }
        }

        $this->assertTrue($nestedFound, 'Nested translation key not found in export');
    }

    /** @test */
    public function it_creates_export_directory_if_missing(): void
    {
        $exportDir = storage_path('language');

        if (File::exists($exportDir)) {
            File::deleteDirectory($exportDir);
        }

        $this->assertDirectoryDoesNotExist($exportDir);

        $this->artisan('translations:export')
            ->expectsOutput("Created directory: {$exportDir}")
            ->assertExitCode(0);

        $this->assertDirectoryExists($exportDir);
    }

    protected function createTestTranslations(): void
    {
        // Create English translations
        $enPath = lang_path('en');
        File::makeDirectory($enPath, 0755, true, true);

        File::put("{$enPath}/messages.php", <<<'PHP'
<?php

return [
    'welcome' => 'Welcome to our application',
    'goodbye' => 'Goodbye',
    'nested' => [
        'greeting' => 'Hello there',
    ],
];

PHP
        );

        // Create Czech translations
        $csPath = lang_path('cs');
        File::makeDirectory($csPath, 0755, true, true);

        File::put("{$csPath}/messages.php", <<<'PHP'
<?php

return [
    'welcome' => 'Vítejte v naší aplikaci',
    'goodbye' => 'Sbohem',
    'nested' => [
        'greeting' => 'Ahoj',
    ],
];

PHP
        );
    }

    protected function cleanupTestFiles(): void
    {
        // Clean up test translation files
        $paths = [
            lang_path('en'),
            lang_path('cs'),
            storage_path('language'),
        ];

        foreach ($paths as $path) {
            if (File::exists($path)) {
                File::deleteDirectory($path);
            }
        }
    }
}
