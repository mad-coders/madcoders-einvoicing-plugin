# 0008 - CI on GitHub Actions: static job + Sylius test matrix

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The repos live on GitHub (`mad-coders` organisation), so GitHub Actions is the natural CI.
The PluginSkeleton ships a workflow that builds the full Sylius test application via
`SyliusLabs/BuildTestAppAction` and runs PHPUnit + Behat, but it has no static-analysis
job and a very wide matrix (multiple databases, scheduled runs).

## Decision

One workflow, `.github/workflows/ci.yml`, with two jobs:

- **static** - fast fail: plain PHP 8.3 setup, `composer install`,
  `composer validate --strict`, PHPStan, ECS. No Sylius app build.
- **tests** - `SyliusLabs/BuildTestAppAction@v4` matrix: PHP 8.3/8.4, Sylius ~2.1/~2.2,
  Symfony ^6.4/^7.4, MySQL 8.4, Node 22; then unit tests, `lint:container`, non-unit
  tests, Behat (with one `--rerun` retry), uploading `etc/build/` artifacts on failure.

Docs-only changes (`*.md`, `docs/**`, `ai/**`) do not trigger CI. The KSeF adapter uses
the same workflow shape, with an extra step wiring the core dependency from GitHub.

## Consequences

- Keep `make static`/`make phpunit`/`make behat` equivalent to the CI steps - the
  Makefile is the single source of truth for what "green" means.
- Matrix additions (new PHP/Sylius versions) happen here and in `composer.json`
  constraints together.
- Behat flakiness is mitigated by the single `--rerun`; a suite that needs more retries
  is a bug to fix, not to re-run harder.
