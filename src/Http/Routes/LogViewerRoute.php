<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Http\Routes;

use Arcanedev\LogViewer\Http\Controllers\LogViewerController;
use Illuminate\Routing\Router;

/**
 * Class     LogViewerRoute
 *
 * @author   ARCANEDEV <arcanedev.maroc@gmail.com>
 */
class LogViewerRoute
{
    /* -----------------------------------------------------------------
     |  Constructor
     | -----------------------------------------------------------------
     */

    /**
     * LogViewerRoute constructor.
     */
    public function __construct(
        protected Router $router
    ) {}

    /* -----------------------------------------------------------------
     |  Main Methods
     | -----------------------------------------------------------------
     */

    /**
     * Map all routes.
     */
    public function map(): void
    {
        $attributes = (array) config('log-viewer.route.attributes');

        $this->router->group($attributes, function () {
            $this->router->name('log-viewer::')->group(function () {
                $this->router->get('/', [LogViewerController::class, 'index'])
                     ->name('dashboard'); // log-viewer::dashboard

                $this->mapLogsRoutes();
            });
        });
    }

    /**
     * Map the logs routes.
     */
    private function mapLogsRoutes(): void
    {
        $this->router->prefix('logs')->name('logs.')->group(function () {
            $this->router->get('/', [LogViewerController::class, 'listLogs'])
                 ->name('list'); // log-viewer::logs.list

            $this->router->delete('delete', [LogViewerController::class, 'delete'])
                 ->name('delete'); // log-viewer::logs.delete

            $this->router->prefix('{date}')->group(function () {
                $this->router->get('/', [LogViewerController::class, 'show'])
                     ->name('show'); // log-viewer::logs.show

                $this->router->get('download', [LogViewerController::class, 'download'])
                     ->name('download'); // log-viewer::logs.download

                $this->router->get('{level}', [LogViewerController::class, 'showByLevel'])
                     ->name('filter'); // log-viewer::logs.filter

                $this->router->get('{level}/search', [LogViewerController::class, 'search'])
                     ->name('search'); // log-viewer::logs.search
            });
        });
    }
}
