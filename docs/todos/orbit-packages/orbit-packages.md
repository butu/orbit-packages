---
title: "Orbit-Pakete – Monorepo mit Metapaketen und Extensions"
status: "open"
type: "feature"
priority: "high"
owner: "@bb"
section: "architecture"
created_at: "2026-12-15"
completed_at: null
ticket_url: null
---

# Orbit-Pakete – Monorepo mit Metapaketen und Extensions

Teil von Orbit, Benjamins persönlicher, opinionated TYPO3-Basis (Umbrella-Spec
`~/Projekte/orbit/docs/todos/orbit/orbit.md`). Leitprinzipien und Grundsatzentscheidungen (E1–E15) stehen dort und
gelten hier. Die Produkt-Extensions `butu/clean-backend` und `butu/record-widgets` haben eigene Repos und Specs.

Verbindliche Referenzen: Skill `coding-conventions`, Skill `php-architecture`, Skill `typo3-modern-code`,
Architektur-Kanon `~/knowledge/wiki/development/architecture/agent-brief.md`.

## 1. Kontext

Die Pakete liefern das, was jedes Orbit-Projekt gemeinsam nutzt und über Composer aktualisiert. Ziel-Repo:
`github.com/butu/orbit-packages` (neu, öffentlich, im README als „personal, opinionated, no support“ gekennzeichnet).
Nur die aktuelle TYPO3-Version wird unterstützt, Breaking Changes sind erlaubt.

## 2. Zielbild

Ein Monorepo mit vier Paketen unter `packages/`. Ein Tag im Monorepo veröffentlicht alle Pakete über Split-Repos auf
Packagist. Ein Projekt installiert `butu/orbit-live` und `butu/orbit-dev` (in einem `composer require`) und nimmt
optionale Extensions einzeln dazu. Jede Extension aktiviert man über ihr Site Set und bekommt ihr Permission Set
automatisch zur Auswahl.

```
orbit-packages/
├── packages/
│   ├── orbit-live/           metapackage (bringt butu/clean-backend mit)
│   ├── orbit-dev/            metapackage
│   ├── orbit-seo/            typo3-cms-extension
│   └── orbit-multilingual/   typo3-cms-extension
├── Build/                    QA-Konfiguration (phpstan, cs-fixer, rector, fractor, phpunit)
├── .github/workflows/        ci.yml, install-check.yml, split.yml
├── composer.json             Root nur für Entwicklung, nicht veröffentlicht
└── README.md                 Paketübersicht, Release-Prozess
```

## 3. Scope / Out of Scope

**Scope:** Monorepo-Gerüst mit QA und CI, zwei Metapakete, zwei Extensions, Split und Packagist-Anbindung,
Beitragsweg für Pull Requests, Umstellung von astrob2.at.

**Out of Scope:** Produkt-Extensions (eigene Repos), TER, v13-Unterstützung, framework-freie `library`-Pakete (E5),
alles aus „Out of Scope (v1)“ der Umbrella-Spec.

## 4. Reuse-Analyse

| Baustein | Quelle | Wiederverwendung | Score |
|---|---|---|---|
| robots.txt-Middleware mit Test | `astrob2.at/packages/astrob2/Classes/Seo/RobotsTxtMiddleware.php` | Übernahme, Projektbezug entfernt | hoch |
| 404-Handler | `astrob2.at/packages/astrob2/Classes/Seo/NotFoundErrorHandler.php` | Übernahme | hoch |
| OG/JSON-LD/Meta | `astrob2.at/.../Classes/Seo/{OpenGraphDefaults,StructuredData,SiteMetaTags}.php` | Übernahme, Kopplung an `PhotoRepository` durch `CollectPageMetaEvent` ersetzt | mittel |
| Seitentitel, Anker-Verschönerung | `~/Projekte/boilerplate/packages/wp-seo` | Nur die Idee, neu gebaut ohne `$GLOBALS['TSFE']` und `makeInstance` | niedrig (Code veraltet, Konzept bewährt) |
| Sprachwahl per Cookie | `astrob2.at/.../Classes/Localization/*`, `LanguageSwitch.html` | Übernahme, Cookie-Name und Erkennung per Setting | hoch |
| Permission-Set-Format | `~/Projekte/bg-halde.ch/config/permission-sets/*.yaml` | Format übernommen | hoch |
| QA-Konfiguration | `boilerplate/{fractor,rector}.php`, `build/.php-cs-fixer.php` | Vorlage, auf v14 und PHP 8.5 aktualisiert | mittel |
| Metapaket-Idee | `webprofil/live`, `webprofil/dev` | Konzept, eigener Inhalt | mittel |

## 5. Architektur-Entscheidungen

**Versions-Gegencheck TYPO3 14.3 (Stand 15.12.2026, Core 14.3.14):**

| Thema | Ergebnis | Konsequenz |
|---|---|---|
| `ext_emconf.php` | Seit 14.2 deprecated (Deprecation #108345) | Nur `composer.json`, `extra.typo3/cms.extension-key` explizit |
| Site Sets | `Configuration/Sets/<Name>/` mit `config.yaml`, `settings.definitions.yaml` | Jede Extension liefert ein Set `butu/orbit-<name>` |
| Middleware | `Configuration/RequestMiddlewares.php` | robots.txt bleibt Middleware |
| Assets | Concatenation/Compression in 14.0 entfernt (Breaking #108055) | `f:asset.*`, bei Inline-Code `csp="1"` statt `useNonce` |
| Event-Listener | Attribut `#[AsEventListener]` | Keine Registrierung in `Services.yaml` |
| Sitemap | Core-Set `typo3/seo-sitemap` bringt `route-enhancers.yaml` mit | `orbit-seo` hängt von diesem Set ab, kein eigenes Routing |

**Inhalt der Metapakete:**

| `butu/orbit-live` | `butu/orbit-dev` |
|---|---|
| `typo3/cms-core`, `-backend`, `-frontend`, `-fluid`, `-extbase`, `-install`, `-rte-ckeditor`, `-filelist`, `-setup`, `-redirects`, `-recycler` | `phpstan/phpstan`, `saschaegerer/phpstan-typo3` |
| `friendsoftypo3/content-blocks` | `friendsofphp/php-cs-fixer`, `typo3/coding-standards` |
| `helhum/typo3-console`, `helhum/dotenv-connector` | `ssch/typo3-rector`, `a9f/typo3-fractor` |
| `b13/permission-sets` | `phpunit/phpunit`, `typo3/testing-framework` |
| `butu/clean-backend` (Produkt-Extension) | `deployer/deployer`, `webprofil/wp-quicklogin`, `webprofil/todos`, `typo3/cms-styleguide` |

`ichhabrecht/filefill` fehlt, weil 5.0.0 nur `^13.4` unterstützt. Regel: nur Werkzeuge, die praktisch jedes Projekt
braucht, Constraints mit `^`. `orbit-live` und `orbit-dev` müssen in einem `composer require` installiert werden,
sonst blockiert ein vorab gelocktes `symfony/string` 8 die Rector-Abhängigkeit.

**Namen:** Composer `butu/orbit-<name>`, Extension-Key `orbit_<name>`, Namespace `Butu\Orbit<Name>`, Settings-Präfix
`orbit<Name>.`, Fluid-Namespace `orbit<name>`.

**`orbit-seo`:** Projekte liefern Titel, Beschreibung, Bild und OG-Typ über `CollectPageMetaEvent` und das DTO
`PageMeta`. Der Titel-Provider steht vor `seo` und `record`, aber nach `recordTitle`, damit `f:page.title` (z. B. auf
der 404-Seite) gewinnt. Anker-Verschönerung ist standardmäßig aus (`orbitSeo.anchors.beautify`).

**`orbit-multilingual`:** Gemerkte Sprache gewinnt vor Browser-Erkennung. Settings `orbitMultilingual.cookieName`
(Default `orbit_lang`) und `orbitMultilingual.detection.enabled` (Default an). Der Sprachumschalter ist eine
Fluid-Komponente, das Cookie setzt ein kleines ES-Modul per `f:asset.script`, ohne Inline-JavaScript.

**Monorepo-Split:** `git subtree split` im Workflow statt `danharrin/monorepo-split-github-action`: die Action kopiert
nur den aktuellen Stand und committet ihn (keine Ordner-Historie), `git subtree` erhält die Historie pro Paket und
liefert stabile SHAs. Version: `0.1.0` für alle Pakete (SemVer, unter 1.0 Breaking Changes erlaubt).

## 6. Datenmodell & DTOs

Keine eigenen Tabellen. `orbit-seo`: DTO `PageMeta` (title, description, image, type) als Ergebnis von
`CollectPageMetaEvent`. `orbit-multilingual`: Domain-Logik `LanguagePreference` ohne Framework-Abhängigkeit.

## 7. Umsetzungsplan in Inkrementen

Jedes Inkrement endet mit einem Mini-Smoke-Test. Beim ersten Runtime-Fehler stoppen und Ursache isolieren.
Laufzeit-Smokes laufen in der Wegwerf-Sandbox `~/Projekte/t3-orbit-sandbox` (Path-Repos auf dieses Monorepo und die
Produkt-Repos).

- [x] **P1 Monorepo-Gerüst**
  - [x] `git init -b main`, LICENSE, README, Root-`composer.json` mit Path-Repository `packages/*`, `platform.php` 8.5
  - [x] QA unter `Build/`: PHPStan `level: max` ohne Baseline, CS-Fixer, Rector, Fractor, PHPUnit Unit + Functional (SQLite)
  - [x] `.github/workflows/ci.yml`: validate, audit, gitleaks, QA, Tests
- [x] **P2 Metapakete** `orbit-live`, `orbit-dev` nach Tabelle in Abschnitt 5, `install-check.yml` (Push, PR, wöchentlich)
- [x] **P3 `orbit-seo`**
  - [x] robots.txt-Middleware (Sitemap-URLs pro Sprache), 404-Handler mit `noindex`, OG/Twitter/JSON-LD, `CollectPageMetaEvent`
  - [x] Seitentitel-Provider, Anker-Verschönerung (aus), Permission Set `seo.yaml`
  - [x] Smoke: `/robots.txt`, `/sitemap.xml`, 404, Meta-Tags in der Sandbox
- [x] **P4 `orbit-multilingual`**
  - [x] Sprachumschalter als Fluid-Komponente mit `hreflang`, `lang`, `aria-current`
  - [x] Gemerkte Sprachwahl per Cookie, Erkennung abschaltbar, Fehlerseiten ohne Erkennung, Permission Set `translator.yaml`
  - [x] Smoke: DE/EN-Sandbox, Umschalten setzt Cookie, Startseite leitet beim nächsten Besuch korrekt
- [x] **P5 Umbau auf zwei Welten**
  - [x] `t3-*` in `orbit-*` umbenannt, `clean-backend` und `record-widgets` in eigene Repos ausgelagert
  - [x] `orbit-live` verlangt `butu/clean-backend`, lokal und im Install-Check per Path-Repo aufgelöst
- [x] **P6 Review-Befunde einarbeiten** (Review vom 15.12.2026: Anker mit Sprach-Overlay und `-<uid>`, Wiring-Tests, Cookie nur für Site-Sprachen, Cookie-Name validiert, README-Hinweise, `suggest`, CI-Concurrency)
- [ ] **P7 Release** (erst wenn Benjamin zufrieden ist)
  - [ ] GitHub-Repo `butu/orbit-packages` anlegen, erster Commit, CI und Install-Check grün auf GitHub
  - [x] `.github/workflows/split.yml` (Push auf `main` und Tags, Historie per `git subtree split`, Secret `SPLIT_TOKEN`)
  - [ ] Schreibgeschützte Repos `butu/orbit-<name>` anlegen, Secret `SPLIT_TOKEN` setzen, erster Split grün (macht Benjamin)
  - [x] Beitragsweg: `CONTRIBUTING.md`, PR- und Issue-Vorlagen im Monorepo. In den Split-Repos README-Hinweis und Workflow `close-pull-request.yml`, der eingehende PRs mit Verweis aufs Monorepo schließt. `support.issues`, `support.source` und `homepage` jedes Pakets zeigen aufs Monorepo
  - [ ] Issues in den Split-Repos abschalten (GitHub-Einstellung, macht Benjamin)
  - [x] `CHANGELOG.md` mit 0.1.0, `orbit-live` verlangt `butu/clean-backend ^0.1`
  - [ ] Packagist-Registrierung der vier Pakete (macht Benjamin), Tag `0.1.0`, `renovate.json`
  - [x] Path-Repo und zweiter Checkout im Install-Check entfernt; erst pushen, wenn `butu/clean-backend` 0.1.0 auf Packagist liegt
  - [ ] Smoke: `composer require butu/orbit-live butu/orbit-dev` in einem leeren Ordner ohne `repositories`-Eintrag
- [ ] **P8 astrob2.at umstellen** (nach Release)
  - [ ] `webprofil/*` und lokale Pakete durch `butu/orbit-*`, `butu/clean-backend`, `butu/record-widgets` ersetzen, lokales `packages/record_widgets` und SEO-/Sprach-Code aus `packages/astrob2` entfernen
  - [ ] Smoke: astrob2.at lokal ohne Fehler, Dashboard-Widget, Backend-Branding, SEO und Sprachwahl wie vorher

**DI/Controller-Gate:** Nach jeder Änderung an Middleware, Event-Listenern oder DI: `ddev typo3 cache:flush`,
betroffene Route aufrufen, `var/log/` nur auf neue Einträge seit Teststart prüfen.

## 8. Risiken + Gegenmaßnahmen

| Risk | Trigger | Validation | Mitigation |
|---|---|---|---|
| Metapaket blockiert Installation | Teilpaket unterstützt neue TYPO3-Version nicht | Install-Check-Job | Paket weglassen, im README notieren (bei `filefill` schon so) |
| Split-Action schreibt falsch oder gar nicht | Token-Rechte, Repo-Namen | Test-Tag `0.0.1` | Erst mit einem Paket testen |
| `language-detection` ändert API | Major-Update über Renovate | Functional-Test `LanguageDetectionWiringTest` | Constraint `^6.1` |
| `orbit-live` nicht installierbar, solange `clean-backend` fehlt | Packagist-Release in falscher Reihenfolge | Install-Check | Erst `clean-backend` releasen, dann Orbit |
| Umbenennung bricht astrob2.at | Namespace- oder Extension-Key-Wechsel | Smoke P8 | DB-Snapshot vorher |

## 9. QA/Validierung

`composer validate --strict`, `composer qa` und `composer test` grün, Install-Check grün, Sandbox-Smokes pro
Extension, keine neuen `CRITICAL`, `TypeError`, `RouteNotFound` oder `ServiceNotFound` im Log.

## 10. Akzeptanzkriterien

- [ ] Alle vier Pakete auf Packagist unter `butu/`, ohne `repositories`-Eintrag installierbar
- [ ] `butu/orbit-live` + `butu/orbit-dev` ergeben auf TYPO3 14.3 und PHP 8.5 eine lauffähige Installation
- [ ] Jede Extension hat Site Set, README und, wo sinnvoll, Permission Set, keine `ext_emconf.php`
- [ ] CI prüft QA, Tests, Secrets, Audit und Installierbarkeit, alles grün
- [ ] astrob2.at läuft mit den neuen Paketen

## 11. Handoff an Builder

Builder: `coder`. P6 → P7 → P8. Abbruch bei nicht installierbarem Metapaket-Bestandteil (weglassen, README),
bei fehlschlagender Split-Action (an Benjamin melden), beim ersten Runtime-Fehler (Ursache isolieren). Packagist,
Token und GitHub-Repos legt Benjamin an.

## 12. Cleanup-Plan

- [ ] Sandbox `~/Projekte/t3-orbit-sandbox` nach P8 löschen (nach Rückfrage)
- [ ] `grep -rni "t3-orbit\|butu/t3-\|astrob2" packages/ Build/ .github/ README.md` ohne Treffer
- [ ] Keine ungenutzten Klassen oder Konfigurationsreste aus astrob2.at in den Paketen
