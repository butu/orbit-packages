# Changelog

All notable changes to the Orbit packages. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), the packages use [Semantic Versioning](https://semver.org/)
and are tagged together.

## [Unreleased]

## [0.1.0] - 2026-12-16

First public version.

### Added

- `butu/orbit-live`: metapackage with a minimal TYPO3 14.3 core, Content Blocks, typo3-console, dotenv-connector,
  permission-sets and `butu/clean-backend`.
- `butu/orbit-dev`: metapackage with PHPStan, PHP-CS-Fixer, Rector, Fractor, PHPUnit, testing-framework, Deployer and
  dev helpers.
- `butu/orbit-seo`: robots.txt, 404 page with `noindex`, Open Graph, Twitter and JSON-LD defaults, page title hook
  and readable content anchors.
- `butu/orbit-multilingual`: language switcher as a Fluid component, remembered language choice and browser language
  detection that can be switched off per site.
- Read-only split repos per package, contributions go through the monorepo.

[Unreleased]: https://github.com/butu/orbit-packages/compare/0.1.0...HEAD
[0.1.0]: https://github.com/butu/orbit-packages/releases/tag/0.1.0
