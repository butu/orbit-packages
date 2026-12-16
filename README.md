# Orbit Packages

Monorepo for Orbit, my personal, opinionated base for TYPO3 projects: two metapackages as the foundation of every
Orbit project and optional TYPO3 extensions. Target platform is TYPO3 14.3 with PHP 8.5. License: GPL-2.0-or-later.

**Public, but without support:** the code is open to read and use; issues and requests are not
guaranteed to be handled.

## Packages

All packages are on Packagist and are tagged together with one version (SemVer; below 1.0 breaking
changes are possible in minor versions).

| Package | Type | Content | Split repo |
|---|---|---|---|
| `butu/orbit-live` | `metapackage` | Minimal TYPO3 core, Content Blocks, typo3-console, dotenv-connector, permission-sets, Clean Backend | [butu/orbit-live](https://github.com/butu/orbit-live) |
| `butu/orbit-dev` | `metapackage` | PHPStan, CS-Fixer, Rector, Fractor, PHPUnit, testing-framework, Deployer, dev helpers | [butu/orbit-dev](https://github.com/butu/orbit-dev) |
| `butu/orbit-seo` | `typo3-cms-extension` | robots.txt, 404, OG/JSON-LD, page title, slugs | [butu/orbit-seo](https://github.com/butu/orbit-seo) |
| `butu/orbit-multilingual` | `typo3-cms-extension` | Language switcher, remembered language choice, detection can be switched off | [butu/orbit-multilingual](https://github.com/butu/orbit-multilingual) |

## External products

These extensions are standalone products with their own repository; Orbit only uses them:

| Package | Content | Use in Orbit |
|---|---|---|
| `butu/clean-backend` | Tidied-up backend, branding | Dependency of `butu/orbit-live` |
| `butu/record-widgets` | Dashboard widgets for the latest records | optional per project |

## Development

The tools run in DDEV (PHP 8.5, without a database container; functional tests use SQLite).

```bash
ddev start
ddev composer install --no-interaction
ddev composer qa        # CS-Fixer, PHPStan (level max), Rector and Fractor in dry-run
ddev composer qa:fix    # apply Rector, Fractor and CS-Fixer
ddev composer test      # unit and functional tests
```

The QA configuration lives under `Build/`. The root `composer.json` is for development only and is not
published. CI (`.github/workflows/ci.yml`) checks on every push and pull request: `composer validate`,
`composer audit`, gitleaks, `composer qa` and `composer test`. The install check
(`.github/workflows/install-check.yml`) installs `butu/orbit-live` and `butu/orbit-dev` into an empty project
and sets up TYPO3 on SQLite.

## Contributing

Issues and pull requests only in this monorepo; the split repos are read-only. Details in
[CONTRIBUTING.md](CONTRIBUTING.md), changes in [CHANGELOG.md](CHANGELOG.md).

## Release

On every push to `main` and on every tag, `.github/workflows/split.yml` mirrors each package directory including its
history (`git subtree split`) into its read-only split repo `butu/<package>`; Packagist reads the split repos.
The workflow needs the secret `SPLIT_TOKEN` (fine-grained PAT with Contents: write on the four split repos).

Process: entry in `CHANGELOG.md`, commit on `main`, then push a tag without `v` prefix (e.g. `0.1.0`). The split
sets the same tag in all four split repos.
