# butu/orbit-dev

> **Schreibgeschützter Split:** Dieses Repository wird automatisch aus dem Monorepo
> [butu/orbit-packages](https://github.com/butu/orbit-packages) erzeugt. Issues und Pull Requests bitte dort einreichen.

Metapaket mit den Entwicklungswerkzeugen für TYPO3-14-Projekte von Orbit.

## Installation

```bash
composer require --dev butu/orbit-dev
```

Zusammen mit `butu/orbit-live` in einem Schritt installieren, damit Composer die gemeinsamen Abhängigkeiten
(z. B. `symfony/string` für Rector) passend auflöst:

```bash
composer require butu/orbit-live && composer require --dev butu/orbit-dev -W
```

## Inhalt

| Paket | Zweck |
|---|---|
| `phpstan/phpstan`, `saschaegerer/phpstan-typo3` | Statische Analyse |
| `friendsofphp/php-cs-fixer`, `typo3/coding-standards` | Code-Stil |
| `ssch/typo3-rector`, `a9f/typo3-fractor` | Automatische Upgrades für PHP, TypoScript, XML |
| `phpunit/phpunit`, `typo3/testing-framework` | Unit- und Functional-Tests |
| `deployer/deployer` | Deployment (`recipe/typo3.php`) |
| `webprofil/wp-quicklogin` | Login ohne Passwort im Development-Kontext |
| `webprofil/todos` | Dateibasierte Todos unter `docs/todos/` |
| `typo3/cms-styleguide` | Referenz-Datensätze und Backend-Styleguide |

## Geprüft und nicht aufgenommen

| Paket | Grund | Stand |
|---|---|---|
| `ichhabrecht/filefill` | Neueste Version 5.0.0 verlangt `typo3/cms-core ^13.4`, keine Version für 14.3 | 15.12.2026 |

`filefill` bei Bedarf nachrüsten, sobald eine v14-fähige Version erscheint.
