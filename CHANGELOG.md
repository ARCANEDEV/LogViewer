# Changelog

All notable changes to `vincenzorc/log-viewer` are documented in this file.
This project follows [Semantic Versioning](https://semver.org/). Versions before `1.0.0` belong to the
original [`arcanedev/log-viewer`](https://github.com/ARCANEDEV/LogViewer/releases) package.

## [1.0.0] - Unreleased

First release of the maintained fork, based on `arcanedev/log-viewer` `11.0.1`.

### Added

- Support for Laravel `12.x` and `13.x`.
- `replace: arcanedev/log-viewer` in `composer.json`, so the fork is a drop-in replacement.

### Changed

- Package renamed to `vincenzorc/log-viewer`; the `Arcanedev\LogViewer` namespace is unchanged.
- Minimum PHP version raised to `8.3`.
- Service providers, the base command and `LogViewerRoute` now use native Laravel classes instead of `arcanedev/support`.
  Publish tags, publish destinations, config keys, route names and Artisan commands are unchanged.
- `Arcanedev\LogViewer\Http\Routes\LogViewerRoute` receives `Illuminate\Routing\Router` through its constructor.
- Test suite migrated to PHPUnit `11.5`/`12` attributes and Testbench `10`/`11`.
- CI matrix now covers PHP `8.3`/`8.4` with Laravel `12.x`/`13.x`.

### Fixed

- The Artisan commands header printed an invalid UTF-8 byte instead of `©` after "Created by ARCANEDEV".

### Removed

- Dependency on `arcanedev/support`.
- Support for Laravel `11.x` and below and PHP `8.2` (keep using `arcanedev/log-viewer` for those).
