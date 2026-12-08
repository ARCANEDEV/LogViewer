<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer;

use Illuminate\Support\ServiceProvider;

/**
 * Class     LogViewerServiceProvider
 *
 * @author   ARCANEDEV <arcanedev.maroc@gmail.com>
 */
class LogViewerServiceProvider extends ServiceProvider
{
    /* -----------------------------------------------------------------
     |  Constants
     | -----------------------------------------------------------------
     */

    public const VENDOR = 'arcanedev';

    public const PACKAGE = 'log-viewer';

    /* -----------------------------------------------------------------
     |  Main Methods
     | -----------------------------------------------------------------
     */

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->mergeConfigFrom($this->getConfigFile(), static::PACKAGE);

        $this->booted(function () {
            $this->app->register(Providers\RouteServiceProvider::class);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\PublishCommand::class,
                Commands\StatsCommand::class,
                Commands\CheckCommand::class,
                Commands\ClearCommand::class,
            ]);
        }
    }

    /**
     * Boot the service provider.
     */
    public function boot(): void
    {
        $this->loadTranslations();
        $this->loadViewsFrom($this->getViewsPath(), static::PACKAGE);

        if ($this->app->runningInConsole()) {
            $this->publishResources();
        }
    }

    /* -----------------------------------------------------------------
     |  Getters
     | -----------------------------------------------------------------
     */

    /**
     * Get the package base path.
     */
    public function getBasePath(): string
    {
        return dirname(__DIR__);
    }

    /**
     * Get the package config file path.
     */
    protected function getConfigFile(): string
    {
        return $this->getBasePath().DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.static::PACKAGE.'.php';
    }

    /**
     * Get the package translations path.
     */
    protected function getTranslationsPath(): string
    {
        return $this->getBasePath().DIRECTORY_SEPARATOR.'translations';
    }

    /**
     * Get the published translations path.
     */
    protected function getTranslationsDestinationPath(): string
    {
        return $this->app->langPath('vendor'.DIRECTORY_SEPARATOR.static::PACKAGE);
    }

    /**
     * Get the package views path.
     */
    protected function getViewsPath(): string
    {
        return $this->getBasePath().DIRECTORY_SEPARATOR.'views';
    }

    /**
     * Get the published views path.
     */
    protected function getViewsDestinationPath(): string
    {
        return $this->app['config']['view.paths'][0].DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.static::PACKAGE;
    }

    /**
     * Get the publish tags for a resource type, kept identical to the original package.
     *
     * @return array<int, string>
     */
    protected function getPublishedTags(string $type): array
    {
        return [static::VENDOR, static::PACKAGE, $type, static::PACKAGE.'-'.$type];
    }

    /* -----------------------------------------------------------------
     |  Other Methods
     | -----------------------------------------------------------------
     */

    /**
     * Load the package translations, preferring the published JSON files when available.
     */
    protected function loadTranslations(): void
    {
        $packagePath = $this->getTranslationsPath();
        $vendorPath  = $this->getTranslationsDestinationPath();

        $this->loadTranslationsFrom($packagePath, static::PACKAGE);
        $this->loadJsonTranslationsFrom(file_exists($vendorPath) ? $vendorPath : $packagePath);
    }

    /**
     * Register the publishable resources.
     */
    protected function publishResources(): void
    {
        $this->publishes([
            $this->getConfigFile() => config_path(static::PACKAGE.'.php'),
        ], $this->getPublishedTags('config'));

        $this->publishes([
            $this->getTranslationsPath() => $this->getTranslationsDestinationPath(),
        ], $this->getPublishedTags('translations'));

        $this->publishes([
            $this->getViewsPath() => $this->getViewsDestinationPath(),
        ], $this->getPublishedTags('views'));
    }
}
