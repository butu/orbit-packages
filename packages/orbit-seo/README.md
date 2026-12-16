# butu/orbit-seo

> **Read-only split:** This repository is generated automatically from the monorepo
> [butu/orbit-packages](https://github.com/butu/orbit-packages). Please open issues and pull requests there.

SEO basics for TYPO3 14 sites of TYPO3 Orbit: `robots.txt`, a 404 page with `noindex`, Open Graph, Twitter and
JSON-LD defaults, a page title hook for projects and optional readable content anchors. Builds on `typo3/cms-seo`.

## Installation

```bash
composer require butu/orbit-seo
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

Extension key `orbit_seo`. Requires `typo3/cms-seo` 14.3 (installed automatically).

## Site Set

Add `butu/orbit-seo` to the site's dependencies. It pulls in `typo3/seo-sitemap`, which routes `/sitemap.xml`
(page type 1533906435) for every language. The `base` of every language must be absolute (`https://…`),
otherwise the `Sitemap:` lines in `robots.txt` and the JSON-LD `@id` are not valid URLs. The set adds:

| Part | Effect |
|---|---|
| `/robots.txt` (middleware) | `Disallow: /typo3/` plus one absolute `Sitemap:` line per language, host from the active base variant |
| `page.headerData.1700` | Open Graph, Twitter card and WebSite JSON-LD; values set by plugins win |
| `config.pageTitleProviders.orbitSeoPageMeta` | Title from `CollectPageMetaEvent`; a template title (`f:page.title`) still wins |
| `notFoundPage` (typeNum 1404) | 404 page from `Resources/Private/Templates/NotFound/NotFound.html`, `noindex, follow` |
| `og:url` listener | Mirrors the canonical URL |

The 404 handler is site configuration and has to be added to `config/sites/<site>/config.yaml`:

```yaml
errorHandling:
  -
    errorCode: 404
    errorHandler: PHP
    errorPhpClassFQCN: Butu\OrbitSeo\NotFound\Infrastructure\ErrorHandling\NotFoundErrorHandler
    errorContentSource: 't3://page?uid=1'
```

Own design: set `notFoundPage.10.templateRootPaths.10` to a folder with a `NotFound.html`.

## Settings

| Setting | Default | Meaning |
|---|---|---|
| `orbitSeo.defaultImage` | empty | Absolute URL used as `og:image` on pages without their own image |
| `orbitSeo.twitterCard` | `summary_large_image` | Twitter card when the page field is empty |
| `orbitSeo.structuredData.enabled` | `true` | Render the WebSite JSON-LD |
| `orbitSeo.anchors.beautify` | `false` | Rewrite `#c123` page links to header slug and uid (`#ueber-uns-team-123`) |

Readable anchors only work when content templates render the same id:

```html
<div id="{orbitseo:contentAnchor(uid: data.uid, header: data.header)}">
```

Without the setting the ViewHelper returns `c<uid>`, so templates can use it unconditionally. The uid suffix keeps
anchors unique when two elements on one page share a header; elements without a header keep `c<uid>`. The link
reads the header in the language of the current request, so links and ids match on translated pages as well.

## Project meta data

Projects add meta data (e.g. of a detail record) with a PSR-14 listener instead of a dependency in this package:

```php
#[AsEventListener('myproject/page-meta')]
final class PhotoPageMeta
{
    public function __invoke(CollectPageMetaEvent $event): void
    {
        // read the detail record from $event->getRequest()
        $event->setPageMeta($event->getPageMeta()->withTitle($title)->withImage($absoluteImageUrl)->withType('article'));
    }
}
```

`PageMeta` carries `title`, `description`, `image` (absolute URL) and `type` (Open Graph type). Empty values fall
back to the EXT:seo fields and then to the page fields.

## Permission Set

`EXT:orbit_seo/Configuration/PermissionSets/seo.yaml` ("Orbit: SEO fields of pages") grants read and write on
`pages` and the SEO fields (title, description, robots, canonical, sitemap, Open Graph, Twitter). Combine it with
a set that grants the page module and page tree access (requires `b13/permission-sets`).
