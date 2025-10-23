<?php

namespace Relistix\TranslationManager\Tests\Feature;

use Illuminate\Support\Facades\File;
use Relistix\TranslationManager\Tests\TestCase;

class ImportCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function tearDown(): void
    {
        // Clean up test files
        $this->cleanupTestFiles();

        parent::tearDown();
    }

    /** @test */
    public function it_imports_translations_to_new_language(): void
    {
        $csvPath = $this->createTestCsv();

        $this->artisan('translations:import', [
            'file' => $csvPath,
            'language' => 'de',
        ])
            ->expectsOutput('Created language directory: '.lang_path('de'))
            ->expectsOutput('Parsing CSV file...')
            ->expectsOutput('Import completed successfully!')
            ->assertExitCode(0);

        $this->assertFileExists(lang_path('de/messages.php'));

        $translations = include lang_path('de/messages.php');
        $this->assertEquals('Willkommen', $translations['welcome']);
    }

    /** @test */
    public function it_imports_translations_to_existing_language(): void
    {
        // Create existing language with some translations
        $csPath = lang_path('cs');
        File::makeDirectory($csPath, 0755, true);

        File::put("{$csPath}/messages.php", <<<'PHP'
<?php

return [
    'welcome' => 'Old translation',
    'existing_key' => 'This should remain',
];

PHP
        );

        $csvPath = $this->createTestCsv();

        $this->artisan('translations:import', [
            'file' => $csvPath,
            'language' => 'cs',
        ])
            ->expectsOutput('Import completed successfully!')
            ->assertExitCode(0);

        $translations = include lang_path('cs/messages.php');

        // Updated translation
        $this->assertEquals('Vítejte', $translations['welcome']);

        // Preserved existing translation
        $this->assertEquals('This should remain', $translations['existing_key']);
    }

    /** @test */
    public function it_handles_nested_translations_on_import(): void
    {
        $csvPath = storage_path('test-nested.csv');

        $csvContent = <<<'CSV'
handle,translation
messages.nested.level1,"First level"
messages.nested.level2.deep,"Deep nested value"
CSV;

        File::put($csvPath, $csvContent);

        $this->artisan('translations:import', [
            'file' => $csvPath,
            'language' => 'de',
        ])->assertExitCode(0);

        $translations = include lang_path('de/messages.php');

        $this->assertEquals('First level', $translations['nested']['level1']);
        $this->assertEquals('Deep nested value', $translations['nested']['level2']['deep']);
    }

    /** @test */
    public function it_fails_with_missing_file(): void
    {
        $this->artisan('translations:import', [
            'file' => storage_path('non-existent.csv'),
            'language' => 'de',
        ])
            ->expectsOutput('File not found: '.storage_path('non-existent.csv'))
            ->assertExitCode(1);
    }

    /** @test */
    public function it_fails_with_invalid_language_code(): void
    {
        $csvPath = $this->createTestCsv();

        $this->artisan('translations:import', [
            'file' => $csvPath,
            'language' => 'invalid',
        ])
            ->expectsOutput('Language code must be a 2-letter code (e.g., en, cs, de)')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_skips_invalid_csv_rows(): void
    {
        $csvPath = storage_path('test-invalid.csv');

        $csvContent = <<<'CSV'
handle,translation
messages.valid,"Valid translation"
invalid_handle,"Missing file prefix"
,"Empty handle"
CSV;

        File::put($csvPath, $csvContent);

        $this->artisan('translations:import', [
            'file' => $csvPath,
            'language' => 'de',
        ])
            ->expectsOutputToContain('Skipping row')
            ->assertExitCode(0);

        $translations = include lang_path('de/messages.php');

        // Valid translation imported
        $this->assertEquals('Valid translation', $translations['valid']);

        // Invalid rows skipped
        $this->assertArrayNotHasKey('invalid_handle', $translations);
    }

    protected function createTestCsv(): string
    {
        $csvPath = storage_path('test-import.csv');

        $csvContent = <<<'CSV'
handle,translation
messages.welcome,"Vítejte"
messages.goodbye,"Sbohem"
messages.nested.greeting,"Ahoj"
CSV;

        File::put($csvPath, $csvContent);

        return $csvPath;
    }

    protected function cleanupTestFiles(): void
    {
        $paths = [
            lang_path('cs'),
            lang_path('de'),
            storage_path('test-import.csv'),
            storage_path('test-nested.csv'),
            storage_path('test-invalid.csv'),
        ];

        foreach ($paths as $path) {
            if (File::isDirectory($path)) {
                File::deleteDirectory($path);
            } elseif (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}
