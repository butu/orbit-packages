# butu/orbit-dev

> **Read-only split:** this repository is generated automatically from the monorepo
> [butu/orbit-packages](https://github.com/butu/orbit-packages). Please file issues and pull requests there.

Metapackage with the development tools for Orbit's TYPO3 14 projects.

## Installation

```bash
composer require --dev butu/orbit-dev
```

Install it together with `butu/orbit-live` in one step so Composer resolves the shared dependencies
(e.g. `symfony/string` for Rector) consistently:

```bash
composer require butu/orbit-live && composer require --dev butu/orbit-dev -W
```

## Content

| Package | Purpose |
|---|---|
| `phpstan/phpstan`, `saschaegerer/phpstan-typo3` | Static analysis |
| `friendsofphp/php-cs-fixer`, `typo3/coding-standards` | Code style |
| `ssch/typo3-rector`, `a9f/typo3-fractor` | Automatic upgrades for PHP, TypoScript, XML |
| `phpunit/phpunit`, `typo3/testing-framework` | Unit and functional tests |
| `deployer/deployer` | Deployment (`recipe/typo3.php`) |
| `webprofil/wp-quicklogin` | Login without password in the development context |
| `webprofil/todos` | File-based todos under `docs/todos/` |
| `typo3/cms-styleguide` | Reference records and backend styleguide |

## Checked and not included

| Package | Reason | As of |
|---|---|---|
| `ichhabrecht/filefill` | Latest version 5.0.0 requires `typo3/cms-core ^13.4`, no version for 14.3 | 2026-12-15 |

Add `filefill` when needed once a v14-compatible version is released.
