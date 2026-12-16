# Changelog

Alle nennenswerten Änderungen an den Orbit-Paketen. Das Format folgt
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), die Pakete nutzen [Semantic Versioning](https://semver.org/)
und werden gemeinsam getaggt.

## [Unreleased]

## [0.1.0] - 2026-12-16

Erste öffentliche Version.

### Added

- `butu/orbit-live`: Metapaket mit minimalem TYPO3-14.3-Core, Content Blocks, typo3-console, dotenv-connector,
  permission-sets und `butu/clean-backend`.
- `butu/orbit-dev`: Metapaket mit PHPStan, PHP-CS-Fixer, Rector, Fractor, PHPUnit, testing-framework, Deployer und
  Dev-Helfern.
- `butu/orbit-seo`: robots.txt, 404-Seite mit `noindex`, Open-Graph-, Twitter- und JSON-LD-Defaults, Seitentitel-Hook
  und lesbare Content-Anker.
- `butu/orbit-multilingual`: Sprachumschalter als Fluid-Komponente, gemerkte Sprachwahl und pro Site abschaltbare
  Browser-Spracherkennung.
- Schreibgeschützte Split-Repos pro Paket, Beitragsweg über das Monorepo.

[Unreleased]: https://github.com/butu/orbit-packages/compare/0.1.0...HEAD
[0.1.0]: https://github.com/butu/orbit-packages/releases/tag/0.1.0
