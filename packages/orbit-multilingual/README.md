# butu/orbit-multilingual

> **Read-only split:** This repository is generated automatically from the monorepo
> [butu/orbit-packages](https://github.com/butu/orbit-packages). Please open issues and pull requests there.

Multilingual basics for TYPO3 14 sites of Orbit: a language switch as Fluid component, a remembered language
choice (cookie) and a browser language redirect that can be switched off per site. Builds on
`lochmueller/language-detection`.

## Installation

```bash
composer require butu/orbit-multilingual
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

Extension key `orbit_multilingual`. Requires `lochmueller/language-detection` ^6.1 (installed automatically).

## Site Set

Add `butu/orbit-multilingual` to the site's dependencies. Visitors of the site root (`/`) are redirected to their
language:

1. The language remembered by the language switch (cookie) wins, if the site has that language.
2. Otherwise the browser languages count, regional variants also for their base language (`en-US` also matches `en`).
3. Error pages (sub-requests of the error handler) are never redirected; their language follows the failed request.

Links within the site (referer on the same host) are not redirected either, that is a rule of
`lochmueller/language-detection`.

## Settings

| Setting | Default | Meaning |
|---|---|---|
| `orbitMultilingual.cookieName` | `orbit_lang` | Cookie in which the language switch stores the chosen language; letters, digits, `-` and `_` only, otherwise the default applies |
| `orbitMultilingual.detection.enabled` | `true` | Redirect visitors of the site root by remembered or browser language |

## Language switch

The component renders the items of the core `language-menu` data processor with `hreflang`, `lang` and
`aria-current` on the active language. A click stores the language code in the cookie (one year, `SameSite=Lax`).
The code is the two-letter ISO code of the site language (`data-lang`), so regional variants of one language
(`pt_BR`, `pt_PT`) are not distinguished.
The script is added once per page via `f:asset.script` and needs no inline JavaScript.

```typoscript
page.10 = PAGEVIEW
page.10.dataProcessing.10 = language-menu
page.10.dataProcessing.10.as = languageNavigation
```

```html
<orbitmultilingual:languageSwitch items="{languageNavigation}" cookieName="{settings.orbitMultilingual.cookieName}" />
```

`cookieName` is required, so switch and detection always use the same cookie: PAGEVIEW provides the site
settings as `{settings}`; in a `FLUIDTEMPLATE` pass `settings.cookieName = {$orbitMultilingual.cookieName}`.
Optional argument `modifier` adds the class `lang-switch--<modifier>`. Languages without a translation of the
current page are hidden.

## Permission Set

`EXT:orbit_multilingual/Configuration/PermissionSets/translator.yaml` ("Orbit: Translator") grants the page and
list module, read and write on `pages` (title, navigation title, subtitle, slug, abstract, description, hidden,
language fields), `tt_content` (all fields) and the texts of file references and file metadata. Languages and
page mounts stay part of the backend group, because they depend on the project (requires `b13/permission-sets`).
