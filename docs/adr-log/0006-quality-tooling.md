# 0006 - Quality tooling: PHPStan + ECS + Rector + PHPUnit + Behat via Make

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The madcoders RMA plugin settled on PHPStan + ECS + PHPUnit + Behat driven through Make
(its ADR-0008), dropping Psalm and PhpSpec. This repo starts fresh on Sylius 2, so the
same gates can be adopted **without a baseline** from day one.

## Decision

- **PHPStan** at `level: max` over `src/` and `tests/Behat`, **no baseline file** - fix
  or narrowly ignore (with an identifier) instead of accumulating a baseline.
- **ECS** with `sylius-labs/coding-standard`.
- **Rector** configured for PHP 8.3 + Sylius/Symfony sets (`rector.php`); run as a
  refactoring aid (`make rector` / `make rector-fix`), not as a CI gate.
- **PHPUnit** suites: `unit` (no database), `integration`, `functional`, `non-unit`.
- **Behat** for user-facing behaviour against the Sylius test application.
- All gates run through **Make targets** (`make static`, `make phpunit`, `make behat`,
  `make verify`), which pin flags and environment so local and CI runs match.
- A versioned **pre-commit hook** (`.githooks/`, installed via `make install-hooks`)
  auto-fixes style and runs PHPStan + ECS + unit tests.

## Consequences

- Do not introduce a `phpstan-baseline.neon`; do not lower the level. Unavoidable
  vendor-level false positives get a narrow, commented `ignoreErrors` entry in
  `phpstan.neon`.
- New code is covered per the testing policy in `AGENTS.md` (unit tests for services,
  Behat for user-facing features).
- Contributors and agents use the Make targets, not the raw binaries.
