# butu/orbit-live

Metapaket mit der Produktionsbasis für TYPO3-14-Projekte von Orbit.

## Installation

```bash
composer require butu/orbit-live
```

## Inhalt

| Paket | Zweck |
|---|---|
| `typo3/cms-core`, `-backend`, `-frontend`, `-fluid`, `-extbase`, `-install` | Minimaler Core |
| `typo3/cms-rte-ckeditor`, `-filelist`, `-setup`, `-redirects`, `-recycler` | Redaktionelle Grundausstattung |
| `friendsoftypo3/content-blocks` | Content-Elemente als Code |
| `helhum/typo3-console` | CLI-Befehle für Deployment und Setup |
| `helhum/dotenv-connector` | Konfiguration über `.env` |
| `b13/permission-sets` | Backend-Rechte als Code, die Orbit-Extensions liefern ihre Permission Sets mit |
| `butu/clean-backend` | Aufgeräumtes Backend und Login-Branding (eigenständiges Produkt, eigenes Repo) |

Regel: Nur Pakete, die praktisch jedes Projekt braucht. Constraints mit `^`, keine exakten Versionen.
Optionale Funktionen kommen als eigene Extensions (`butu/orbit-seo`, `butu/orbit-multilingual`, …).

`butu/clean-backend` ist noch nicht auf Packagist. Bis dahin braucht das Projekt ein Path-Repository auf einen
lokalen Checkout, z. B. `{"type": "path", "url": "../clean-backend"}`.
