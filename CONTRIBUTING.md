# Mitmachen

Orbit ist meine persönliche, meinungsstarke Basis für TYPO3-Projekte. Der Code ist öffentlich, Issues und Pull
Requests sind willkommen, eine Bearbeitung ist aber nicht garantiert.

## Wohin mit Issues und Pull Requests?

Ausschließlich in dieses Monorepo: [butu/orbit-packages](https://github.com/butu/orbit-packages). Die Repos
`butu/orbit-live`, `butu/orbit-dev`, `butu/orbit-seo` und `butu/orbit-multilingual` sind schreibgeschützte Splits;
Pull Requests dort werden automatisch geschlossen.

Die Produkt-Extensions haben eigene Repos und nehmen Issues und Pull Requests dort an:
[butu/clean-backend](https://github.com/butu/clean-backend) und [butu/record-widgets](https://github.com/butu/record-widgets).

## Entwicklung

```bash
ddev start
ddev composer install --no-interaction
ddev composer qa        # CS-Fixer, PHPStan, Rector, Fractor (nur prüfen)
ddev composer qa:fix    # Korrekturen anwenden
ddev composer test      # Unit- und Functional-Tests
```

## Pull Requests

- Ein Thema pro Pull Request, das betroffene Paket im Titel nennen, z. B. `[orbit-seo] robots.txt pro Site`.
- `composer qa` und `composer test` laufen grün.
- Sichtbare Änderungen kommen unter `## [Unreleased]` in [CHANGELOG.md](CHANGELOG.md).
- Neue Abhängigkeiten nur mit `^`-Constraint und kurzer Begründung im Pull Request.
