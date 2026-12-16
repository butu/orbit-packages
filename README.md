# Orbit Packages

Monorepo für Orbit, meine persönliche, meinungsstarke Basis für TYPO3-Projekte: zwei Metapakete als Fundament jedes
Orbit-Projekts und optionale TYPO3-Extensions. Zielplattform ist TYPO3 14.3 mit PHP 8.5. Lizenz: GPL-2.0-or-later.

**Öffentlich, aber ohne Support:** Der Code ist offen einsehbar und nutzbar, Issues und Wünsche werden nicht
garantiert bearbeitet.

## Pakete

Alle Pakete liegen auf Packagist und werden zusammen mit einer Version getaggt (SemVer, unter 1.0 sind Breaking
Changes in Minor-Versionen möglich).

| Paket | Typ | Inhalt | Split-Repo |
|---|---|---|---|
| `butu/orbit-live` | `metapackage` | TYPO3-Core minimal, Content Blocks, typo3-console, dotenv-connector, permission-sets, Clean Backend | [butu/orbit-live](https://github.com/butu/orbit-live) |
| `butu/orbit-dev` | `metapackage` | PHPStan, CS-Fixer, Rector, Fractor, PHPUnit, testing-framework, Deployer, Dev-Helfer | [butu/orbit-dev](https://github.com/butu/orbit-dev) |
| `butu/orbit-seo` | `typo3-cms-extension` | robots.txt, 404, OG/JSON-LD, Seitentitel, Slugs | [butu/orbit-seo](https://github.com/butu/orbit-seo) |
| `butu/orbit-multilingual` | `typo3-cms-extension` | Sprachumschalter, gemerkte Sprachwahl, Erkennung abschaltbar | [butu/orbit-multilingual](https://github.com/butu/orbit-multilingual) |

## Externe Produkte

Diese Extensions sind eigenständige Produkte mit eigenem Repository und werden von Orbit nur genutzt:

| Paket | Inhalt | Nutzung in Orbit |
|---|---|---|
| `butu/clean-backend` | Aufgeräumtes Backend, Branding | Abhängigkeit von `butu/orbit-live` |
| `butu/record-widgets` | Dashboard-Widgets für die letzten Datensätze | optional pro Projekt |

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
`composer audit`, gitleaks, `composer qa` und `composer test`. Der Install-Check
(`.github/workflows/install-check.yml`) installiert `butu/orbit-live` und `butu/orbit-dev` in ein leeres Projekt
und richtet TYPO3 auf SQLite ein.

## Mitmachen

Issues und Pull Requests nur in diesem Monorepo, die Split-Repos sind schreibgeschützt. Details in
[CONTRIBUTING.md](CONTRIBUTING.md), Änderungen in [CHANGELOG.md](CHANGELOG.md).

## Release

`.github/workflows/split.yml` spiegelt bei jedem Push auf `main` und bei jedem Tag jedes Paketverzeichnis samt
Historie (`git subtree split`) in sein schreibgeschütztes Split-Repo `butu/<paket>`; Packagist liest die Split-Repos.
Der Workflow braucht das Secret `SPLIT_TOKEN` (fine-grained PAT mit Contents: write auf die vier Split-Repos).

Ablauf: Eintrag in `CHANGELOG.md`, Commit auf `main`, dann Tag ohne `v`-Präfix (z. B. `0.1.0`) pushen. Der Split
setzt denselben Tag in allen vier Split-Repos.
