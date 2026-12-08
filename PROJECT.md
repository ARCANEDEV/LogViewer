# PROJECT.md

## Purpose

`vincenzorc/log-viewer` is a maintained fork of [ARCANEDEV/LogViewer](https://github.com/ARCANEDEV/LogViewer)
(MIT, last upstream release `11.0.1`). It is a Laravel package that lists, reads, filters, searches, downloads and
deletes Laravel `daily` log files through a web UI, a PHP API and Artisan commands.

## Compatibility and contracts

- PHP `^8.3`, Laravel `^12.0|^13.0`. Package version `1.0.0` (`Arcanedev\LogViewer\LogViewer::VERSION`).
- `composer.json` declares `replace: arcanedev/log-viewer`; the PHP namespace stays `Arcanedev\LogViewer` on purpose
  so existing applications migrate by changing only the Composer package name.
- Public contracts preserved from upstream: config keys in `config/log-viewer.php`, route names `log-viewer::*`,
  view namespace `log-viewer::`, helpers in `helpers.php`, Artisan commands `log-viewer:publish|check|stats|clear`.
- Publish tags (kept identical to upstream): `arcanedev`, `log-viewer`, `<type>`, `log-viewer-<type>` for
  `config`, `translations` and `views`. Destinations: `config/log-viewer.php`, `lang/vendor/log-viewer`,
  `<view.paths[0]>/vendor/log-viewer`.
- No dependency on `arcanedev/support` (removed in `1.0.0`).

## Architecture

- `src/LogViewerServiceProvider.php`: merges config, registers commands, loads views/translations (JSON translations
  are read from `lang/vendor/log-viewer` when published), registers publishables, and registers
  `Providers/RouteServiceProvider` after boot.
- `src/Providers/DeferredServicesProvider.php`: deferred singletons for `Contracts\LogViewer` and the utilities
  (`LogLevels`, `LogStyler`, `LogMenu`, `Filesystem`, `Factory`, `LogChecker`).
- `src/Providers/RouteServiceProvider.php`: extends Laravel's foundation `RouteServiceProvider`; when
  `log-viewer.route.enabled` is true it calls `Http/Routes/LogViewerRoute::map()`, which uses the injected `Router`.
- `src/Http/Controllers/LogViewerController.php`: dashboard, list, show, filter, search, download, delete.
- `src/Entities`, `src/Helpers/LogParser.php`, `src/Utilities`, `src/Tables`: parsing and presentation logic.
- `views/bootstrap-3|4|5`: themes selected by `log-viewer.theme`. `translations/*.json`: level labels.

## Commands

```bash
composer update                                          # install dev dependencies (Laravel 13 by default)
composer update -W --with "laravel/framework:^12.75"     # switch to Laravel 12 locally
vendor/bin/phpunit                                       # run the test suite (Testbench)
composer validate --strict
```

## Limitations

- Only the `daily` log channel file naming (`laravel-YYYY-MM-DD.log`) is supported, as upstream.
- Not published on Packagist yet; install from the GitHub VCS repository.
- `phpunit.xml.dist` defines no coverage report; pass `--coverage-*` flags explicitly (CI uses pcov).
- Composer blocks Laravel framework releases with open security advisories, so `prefer-lowest` resolution is not used in CI.
