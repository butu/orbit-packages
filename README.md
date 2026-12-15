# Orbit Packages

Monorepo für Orbit, meine persönliche, meinungsstarke Basis für TYPO3-Projekte: zwei Metapakete als Fundament jedes
Orbit-Projekts und optionale TYPO3-Extensions. Zielplattform ist TYPO3 14.3 mit PHP 8.5. Lizenz: GPL-2.0-or-later.

**Öffentlich, aber ohne Support:** Der Code ist offen einsehbar und nutzbar, Issues und Wünsche werden nicht
garantiert bearbeitet.

## Pakete

Noch kein Paket ist veröffentlicht. „fertig (unreleased)“ heißt: im Monorepo umgesetzt und getestet, aber nicht auf Packagist.

| Paket | Typ | Inhalt | Status |
|---|---|---|---|
| `butu/orbit-live` | `metapackage` | TYPO3-Core minimal, Content Blocks, typo3-console, dotenv-connector, permission-sets, Clean Backend | fertig (unreleased) |
| `butu/orbit-dev` | `metapackage` | PHPStan, CS-Fixer, Rector, Fractor, PHPUnit, testing-framework, Deployer, Dev-Helfer | fertig (unreleased) |
| `butu/orbit-seo` | `typo3-cms-extension` | robots.txt, 404, OG/JSON-LD, Seitentitel, Slugs | fertig (unreleased) |
| `butu/orbit-multilingual` | `typo3-cms-extension` | Sprachumschalter, gemerkte Sprachwahl, Erkennung abschaltbar | fertig (unreleased) |

## Externe Produkte

Diese Extensions sind eigenständige Produkte mit eigenem Repository und werden von Orbit nur genutzt:

| Paket | Inhalt | Nutzung in Orbit |
|---|---|---|
| `butu/clean-backend` | Aufgeräumtes Backend, Branding | Abhängigkeit von `butu/orbit-live` |
| `butu/record-widgets` | Dashboard-Widgets für die letzten Datensätze | optional pro Projekt |

Solange `butu/clean-backend` nicht auf Packagist liegt, löst ein Path-Repository auf einen Checkout neben diesem
Repo (`../clean-backend`) die Abhängigkeit auf.

## Entwicklung

Die Werkzeuge laufen in DDEV (PHP 8.5, ohne Datenbank-Container; Functional-Tests nutzen SQLite).

```bash
ddev start
ddev composer install --no-interaction
ddev composer qa        # CS-Fixer, PHPStan (level max), Rector und Fractor im Dry-Run
ddev composer qa:fix    # Rector, Fractor und CS-Fixer anwenden
ddev composer test      # Unit- und Functional-Tests
```

Die QA-Konfiguration liegt unter `Build/`. Die Root-`composer.json` dient nur der Entwicklung und wird nicht
veröffentlicht. CI (`.github/workflows/ci.yml`) prüft bei jedem Push und Pull Request: `composer validate`,
`composer audit`, gitleaks, `composer qa` und `composer test`.

## Release

Folgt mit Inkrement P7: Ein Tag im Monorepo veröffentlicht alle Pakete über schreibgeschützte Split-Repos
`butu/orbit-<name>` auf Packagist (SemVer, `CHANGELOG.md`).
