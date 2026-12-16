# butu/orbit-live

> **Read-only split:** this repository is generated automatically from the monorepo
> [butu/orbit-packages](https://github.com/butu/orbit-packages). Please file issues and pull requests there.

Metapackage with the production base for Orbit's TYPO3 14 projects.

## Installation

```bash
composer require butu/orbit-live
```

## Content

| Package | Purpose |
|---|---|
| `typo3/cms-core`, `-backend`, `-frontend`, `-fluid`, `-extbase`, `-install` | Minimal core |
| `typo3/cms-rte-ckeditor`, `-filelist`, `-setup`, `-redirects`, `-recycler` | Basic editorial equipment |
| `friendsoftypo3/content-blocks` | Content elements as code |
| `helhum/typo3-console` | CLI commands for deployment and setup |
| `helhum/dotenv-connector` | Configuration via `.env` |
| `b13/permission-sets` | Backend permissions as code; the Orbit extensions ship their permission sets |
| `butu/clean-backend` | Tidied-up backend and login branding (standalone product, own repo) |

Rule: only packages that practically every project needs. Constraints with `^`, no exact versions.
Optional features come as separate extensions (`butu/orbit-seo`, `butu/orbit-multilingual`, …).
