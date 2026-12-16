---
title: "Orbit packages – monorepo with metapackages and extensions"
status: "open"
type: "feature"
priority: "high"
owner: "@bb"
section: "architecture"
created_at: "2026-12-15"
completed_at: null
ticket_url: null
---

# Orbit packages – monorepo with metapackages and extensions

Part of Orbit, Benjamin's personal, opinionated TYPO3 base (umbrella spec
`~/Projekte/orbit/docs/todos/orbit/orbit.md`). Guiding principles and fundamental decisions (E1–E15) are listed there and
apply here. The product extensions `butu/clean-backend` and `butu/record-widgets` have their own repos and specs.

Binding references: skill `coding-conventions`, skill `php-architecture`, skill `typo3-modern-code`,
architecture canon `~/knowledge/wiki/development/architecture/agent-brief.md`.

## 1. Context

The packages deliver what every Orbit project shares and updates via Composer. Target repo:
`github.com/butu/orbit-packages` (new, public, marked "personal, opinionated, no support" in the README).
Only the current TYPO3 version is supported, breaking changes are allowed.

## 2. Target picture

A monorepo with four packages under `packages/`. A tag in the monorepo publishes all packages via split repos on
Packagist. A project installs `butu/orbit-live` and `butu/orbit-dev` (in one `composer require`) and adds
optional extensions individually. Each extension is activated via its site set, and its permission set becomes
available for selection automatically.

```
orbit-packages/
├── packages/
│   ├── orbit-live/           metapackage (brings butu/clean-backend)
│   ├── orbit-dev/            metapackage
│   ├── orbit-seo/            typo3-cms-extension
│   └── orbit-multilingual/   typo3-cms-extension
├── Build/                    QA configuration (phpstan, cs-fixer, rector, fractor, phpunit)
├── .github/workflows/        ci.yml, install-check.yml, split.yml
├── composer.json             root for development only, not published
└── README.md                 package overview, release process
```

## 3. Scope / out of scope

**Scope:** monorepo skeleton with QA and CI, two metapackages, two extensions, split and Packagist connection,
contribution path for pull requests, migration of astrob2.at.

**Out of scope:** product extensions (own repos), TER, v13 support, framework-free `library` packages (E5),
everything from "Out of scope (v1)" of the umbrella spec.

## 4. Reuse analysis

| Building block | Source | Reuse | Score |
|---|---|---|---|
| robots.txt middleware with test | `astrob2.at/packages/astrob2/Classes/Seo/RobotsTxtMiddleware.php` | Adopted, project specifics removed | high |
| 404 handler | `astrob2.at/packages/astrob2/Classes/Seo/NotFoundErrorHandler.php` | Adopted | high |
| OG/JSON-LD/meta | `astrob2.at/.../Classes/Seo/{OpenGraphDefaults,StructuredData,SiteMetaTags}.php` | Adopted, coupling to `PhotoRepository` replaced by `CollectPageMetaEvent` | medium |
| Page title, anchor beautification | `~/Projekte/boilerplate/packages/wp-seo` | Idea only, rebuilt without `$GLOBALS['TSFE']` and `makeInstance` | low (code outdated, concept proven) |
| Language choice via cookie | `astrob2.at/.../Classes/Localization/*`, `LanguageSwitch.html` | Adopted, cookie name and detection via setting | high |
| Permission set format | `~/Projekte/bg-halde.ch/config/permission-sets/*.yaml` | Format adopted | high |
| QA configuration | `boilerplate/{fractor,rector}.php`, `build/.php-cs-fixer.php` | Template, updated to v14 and PHP 8.5 | medium |
| Metapackage idea | `webprofil/live`, `webprofil/dev` | Concept, own content | medium |

## 5. Architecture decisions

**Version cross-check TYPO3 14.3 (as of 2026-12-15, core 14.3.14):**

| Topic | Result | Consequence |
|---|---|---|
| `ext_emconf.php` | Deprecated since 14.2 (deprecation #108345) | Only `composer.json`, `extra.typo3/cms.extension-key` explicit |
| Site sets | `Configuration/Sets/<Name>/` with `config.yaml`, `settings.definitions.yaml` | Every extension ships a set `butu/orbit-<name>` |
| Middleware | `Configuration/RequestMiddlewares.php` | robots.txt stays a middleware |
| Assets | Concatenation/compression removed in 14.0 (breaking #108055) | `f:asset.*`, for inline code `csp="1"` instead of `useNonce` |
| Event listeners | Attribute `#[AsEventListener]` | No registration in `Services.yaml` |
| Sitemap | Core set `typo3/seo-sitemap` ships `route-enhancers.yaml` | `orbit-seo` depends on this set, no own routing |

**Content of the metapackages:**

| `butu/orbit-live` | `butu/orbit-dev` |
|---|---|
| `typo3/cms-core`, `-backend`, `-frontend`, `-fluid`, `-extbase`, `-install`, `-rte-ckeditor`, `-filelist`, `-setup`, `-redirects`, `-recycler` | `phpstan/phpstan`, `saschaegerer/phpstan-typo3` |
| `friendsoftypo3/content-blocks` | `friendsofphp/php-cs-fixer`, `typo3/coding-standards` |
| `helhum/typo3-console`, `helhum/dotenv-connector` | `ssch/typo3-rector`, `a9f/typo3-fractor` |
| `b13/permission-sets` | `phpunit/phpunit`, `typo3/testing-framework` |
| `butu/clean-backend` (product extension) | `deployer/deployer`, `webprofil/wp-quicklogin`, `webprofil/todos`, `typo3/cms-styleguide` |

`ichhabrecht/filefill` is missing because 5.0.0 only supports `^13.4`. Rule: only tools that practically every project
needs, constraints with `^`. `orbit-live` and `orbit-dev` must be installed in one `composer require`,
otherwise a previously locked `symfony/string` 8 blocks the Rector dependency.

**Names:** Composer `butu/orbit-<name>`, extension key `orbit_<name>`, namespace `Butu\Orbit<Name>`, settings prefix
`orbit<Name>.`, Fluid namespace `orbit<name>`.

**`orbit-seo`:** projects provide title, description, image and OG type via `CollectPageMetaEvent` and the DTO
`PageMeta`. The title provider runs before `seo` and `record`, but after `recordTitle`, so that `f:page.title` (e.g. on
the 404 page) wins. Anchor beautification is off by default (`orbitSeo.anchors.beautify`).

**`orbit-multilingual`:** the remembered language wins over browser detection. Settings `orbitMultilingual.cookieName`
(default `orbit_lang`) and `orbitMultilingual.detection.enabled` (default on). The language switcher is a
Fluid component; a small ES module sets the cookie via `f:asset.script`, without inline JavaScript.

**Monorepo split:** `git subtree split` in the workflow instead of `danharrin/monorepo-split-github-action`: the action copies
only the current state and commits it (no folder history); `git subtree` keeps the history per package and
yields stable SHAs. Version: `0.1.0` for all packages (SemVer, breaking changes allowed below 1.0).

## 6. Data model & DTOs

No own tables. `orbit-seo`: DTO `PageMeta` (title, description, image, type) as the result of
`CollectPageMetaEvent`. `orbit-multilingual`: domain logic `LanguagePreference` without framework dependency.

## 7. Implementation plan in increments

Every increment ends with a mini smoke test. Stop at the first runtime error and isolate the cause.
Runtime smokes run in the throwaway sandbox `~/Projekte/t3-orbit-sandbox` (path repos to this monorepo and the
product repos).

- [x] **P1 Monorepo skeleton**
  - [x] `git init -b main`, LICENSE, README, root `composer.json` with path repository `packages/*`, `platform.php` 8.5
  - [x] QA under `Build/`: PHPStan `level: max` without baseline, CS-Fixer, Rector, Fractor, PHPUnit unit + functional (SQLite)
  - [x] `.github/workflows/ci.yml`: validate, audit, gitleaks, QA, tests
- [x] **P2 Metapackages** `orbit-live`, `orbit-dev` per the table in section 5, `install-check.yml` (push, PR, weekly)
- [x] **P3 `orbit-seo`**
  - [x] robots.txt middleware (sitemap URLs per language), 404 handler with `noindex`, OG/Twitter/JSON-LD, `CollectPageMetaEvent`
  - [x] Page title provider, anchor beautification (off), permission set `seo.yaml`
  - [x] Smoke: `/robots.txt`, `/sitemap.xml`, 404, meta tags in the sandbox
- [x] **P4 `orbit-multilingual`**
  - [x] Language switcher as a Fluid component with `hreflang`, `lang`, `aria-current`
  - [x] Remembered language choice via cookie, detection can be switched off, error pages without detection, permission set `translator.yaml`
  - [x] Smoke: DE/EN sandbox, switching sets the cookie, the home page redirects correctly on the next visit
- [x] **P5 Restructuring into two worlds**
  - [x] `t3-*` renamed to `orbit-*`, `clean-backend` and `record-widgets` moved into their own repos
  - [x] `orbit-live` requires `butu/clean-backend`, resolved locally and in the install check via path repo
- [x] **P6 Incorporate review findings** (review of 2026-12-15: anchors with language overlay and `-<uid>`, wiring tests, cookie only for site languages, cookie name validated, README notes, `suggest`, CI concurrency)
- [ ] **P7 Release** (only once Benjamin is satisfied)
  - [ ] Create GitHub repo `butu/orbit-packages`, first commit, CI and install check green on GitHub
  - [x] `.github/workflows/split.yml` (push to `main` and tags, history via `git subtree split`, secret `SPLIT_TOKEN`)
  - [ ] Create read-only repos `butu/orbit-<name>`, set secret `SPLIT_TOKEN`, first split green (Benjamin does this)
  - [x] Contribution path: `CONTRIBUTING.md`, PR and issue templates in the monorepo. In the split repos a README note and workflow `close-pull-request.yml`, which closes incoming PRs with a pointer to the monorepo. `support.issues`, `support.source` and `homepage` of every package point to the monorepo
  - [ ] Disable issues in the split repos (GitHub setting, Benjamin does this)
  - [x] `CHANGELOG.md` with 0.1.0, `orbit-live` requires `butu/clean-backend ^0.1`
  - [ ] Packagist registration of the four packages (Benjamin does this), tag `0.1.0`, `renovate.json`
  - [x] Path repo and second checkout removed from the install check; push only once `butu/clean-backend` 0.1.0 is on Packagist
  - [ ] Smoke: `composer require butu/orbit-live butu/orbit-dev` in an empty folder without a `repositories` entry
- [ ] **P8 Migrate astrob2.at** (after release)
  - [ ] Replace `webprofil/*` and local packages with `butu/orbit-*`, `butu/clean-backend`, `butu/record-widgets`, remove local `packages/record_widgets` and SEO/language code from `packages/astrob2`
  - [ ] Smoke: astrob2.at locally without errors, dashboard widget, backend branding, SEO and language choice as before

**DI/controller gate:** after every change to middleware, event listeners or DI: `ddev typo3 cache:flush`,
request the affected route, check `var/log/` only for new entries since the test started.

## 8. Risks + mitigations

| Risk | Trigger | Validation | Mitigation |
|---|---|---|---|
| Metapackage blocks installation | A sub-package does not support a new TYPO3 version | Install check job | Leave the package out, note it in the README (already done for `filefill`) |
| Split action writes wrongly or not at all | Token permissions, repo names | Test tag `0.0.1` | Test with one package first |
| `language-detection` changes its API | Major update via Renovate | Functional test `LanguageDetectionWiringTest` | Constraint `^6.1` |
| `orbit-live` not installable while `clean-backend` is missing | Packagist releases in the wrong order | Install check | Release `clean-backend` first, then Orbit |
| Renaming breaks astrob2.at | Namespace or extension key change | Smoke P8 | DB snapshot beforehand |

## 9. QA/validation

`composer validate --strict`, `composer qa` and `composer test` green, install check green, sandbox smokes per
extension, no new `CRITICAL`, `TypeError`, `RouteNotFound` or `ServiceNotFound` in the log.

## 10. Acceptance criteria

- [ ] All four packages on Packagist under `butu/`, installable without a `repositories` entry
- [ ] `butu/orbit-live` + `butu/orbit-dev` yield a working installation on TYPO3 14.3 and PHP 8.5
- [ ] Every extension has a site set, README and, where useful, a permission set, no `ext_emconf.php`
- [ ] CI checks QA, tests, secrets, audit and installability, all green
- [ ] astrob2.at runs with the new packages

## 11. Handoff to builder

Builder: `coder`. P6 → P7 → P8. Abort if a metapackage component cannot be installed (leave it out, README),
if the split action fails (report to Benjamin), at the first runtime error (isolate the cause). Benjamin creates
Packagist, token and GitHub repos.

## 12. Cleanup plan

- [ ] Delete the sandbox `~/Projekte/t3-orbit-sandbox` after P8 (after asking)
- [ ] `grep -rni "t3-orbit\|butu/t3-\|astrob2" packages/ Build/ .github/ README.md` without hits
- [ ] No unused classes or configuration leftovers from astrob2.at in the packages
