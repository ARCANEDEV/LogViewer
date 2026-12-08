<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Tests;

use Arcanedev\LogViewer\LogViewerServiceProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Class     LogViewerServiceProviderTest
 *
 * @author   ARCANEDEV <arcanedev.maroc@gmail.com>
 */
class LogViewerServiceProviderTest extends TestCase
{
    /* -----------------------------------------------------------------
     |  Properties
     | -----------------------------------------------------------------
     */

    /** @var  LogViewerServiceProvider */
    private $provider;

    /* -----------------------------------------------------------------
     |  Main Methods
     | -----------------------------------------------------------------
     */

    public function setUp(): void
    {
        parent::setUp();

        $this->provider = $this->app->getProvider(LogViewerServiceProvider::class);
    }

    public function tearDown(): void
    {
        unset($this->provider);

        parent::tearDown();
    }

    /* -----------------------------------------------------------------
     |  Tests
     | -----------------------------------------------------------------
     */

    #[Test]
    public function it_can_be_instantiated(): void
    {
        $expectations = [
            \Illuminate\Support\ServiceProvider::class,
            LogViewerServiceProvider::class,
        ];

        foreach ($expectations as $expected) {
            static::assertInstanceOf($expected, $this->provider);
        }
    }

    #[Test]
    public function it_can_provides(): void
    {
        $expected = [];

        static::assertSame($expected, $this->provider->provides());
    }

    #[Test]
    public function it_does_not_depend_on_arcanedev_support(): void
    {
        static::assertFalse(class_exists(\Arcanedev\Support\Providers\ServiceProvider::class));
    }

    #[Test]
    public function it_merges_the_package_config(): void
    {
        static::assertTrue(config('log-viewer.route.enabled'));
        static::assertSame('log-viewer', config('log-viewer.route.attributes.prefix'));
    }

    #[Test]
    #[DataProvider('providePublishTags')]
    public function it_keeps_the_original_publish_tags(string $tag, string $expectedSource): void
    {
        $paths = LogViewerServiceProvider::pathsToPublish(LogViewerServiceProvider::class, $tag);

        static::assertNotEmpty($paths);
        static::assertContains(
            realpath($this->provider->getBasePath().DIRECTORY_SEPARATOR.$expectedSource),
            array_map('realpath', array_keys($paths))
        );
    }

    public static function providePublishTags(): array
    {
        return [
            ['config', 'config/log-viewer.php'],
            ['log-viewer-config', 'config/log-viewer.php'],
            ['translations', 'translations'],
            ['log-viewer-translations', 'translations'],
            ['views', 'views'],
            ['log-viewer-views', 'views'],
            ['log-viewer', 'views'],
            ['arcanedev', 'config/log-viewer.php'],
        ];
    }

    #[Test]
    public function it_publishes_files_to_the_original_destinations(): void
    {
        $paths = LogViewerServiceProvider::pathsToPublish(LogViewerServiceProvider::class, 'log-viewer');

        static::assertContains(config_path('log-viewer.php'), $paths);
        static::assertContains($this->app->langPath('vendor'.DIRECTORY_SEPARATOR.'log-viewer'), $paths);
        static::assertContains(
            config('view.paths')[0].DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'log-viewer',
            $paths
        );
    }
}
