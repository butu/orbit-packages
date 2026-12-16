# Contributing

Orbit is my personal, opinionated base for TYPO3 projects. The code is public, issues and pull
requests are welcome, but there is no guarantee they will be handled.

## Where do issues and pull requests go?

Only into this monorepo: [butu/orbit-packages](https://github.com/butu/orbit-packages). The repos
`butu/orbit-live`, `butu/orbit-dev`, `butu/orbit-seo` and `butu/orbit-multilingual` are read-only splits;
pull requests there are closed automatically.

The product extensions have their own repos and accept issues and pull requests there:
[butu/clean-backend](https://github.com/butu/clean-backend) and [butu/record-widgets](https://github.com/butu/record-widgets).

## Development

```bash
ddev start
ddev composer install --no-interaction
ddev composer qa        # CS-Fixer, PHPStan, Rector, Fractor (check only)
ddev composer qa:fix    # apply fixes
ddev composer test      # unit and functional tests
```

## Pull requests

- One topic per pull request, name the affected package in the title, e.g. `[orbit-seo] robots.txt per site`.
- `composer qa` and `composer test` run green.
- Visible changes go under `## [Unreleased]` in [CHANGELOG.md](CHANGELOG.md).
- New dependencies only with a `^` constraint and a short rationale in the pull request.
