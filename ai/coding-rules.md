# Coding rules - madcoders/sylius-einvoicing-plugin

Conventions to follow when working in this repository. The same rules apply in the KSeF
adapter repo (`madcoders/sylius-einvoicing-ksef-plugin`).

## PHP

- Every PHP file starts with `declare(strict_types=1);`.
- Target runtime is PHP `^8.3`: typed properties, constructor property promotion,
  `readonly` where a service/value object is immutable. Classes are `final` except
  entities (which stay extensible with `protected` properties).
- Keep explicit parameter and return types. Satisfy the analysers by fixing the real
  type: narrow with `Webmozart\Assert` or guard for null; do not cast `mixed` or widen
  types to silence PHPStan.
- No string literals for states/transitions - use the constants on `EInvoiceInterface`
  and `EInvoiceTransitions`.

## Sylius / Symfony conventions

- Doctrine mapping stays **XML** in `config/doctrine/model/` (ADR-0003). No attributes.
- Service wiring stays **XML** in `config/services.xml` / `config/services/`
  (ADR-0005): snake_case ids + interface aliases; no autodiscovery.
- State changes go through the `madcoders_einvoicing` workflow, never `setState()`
  (ADR-0004).
- Routing and grids stay YAML under `config/`; admin routes use `sylius.resource` type.
- Translations live in `translations/messages.<locale>.yaml`
  (`madcoders_sylius_einvoicing.*` keys); never hardcode user-facing strings.
- Schema changes ship as Doctrine migrations in `src/Migrations/`.

## Quality gates (must stay green)

Run the relevant subset after every change; the full set before considering a task done.
Always drive them through the **Make targets** (`make help` lists them) - they pin the
right environment and flags:

```
make static        # PHPStan (level max, no baseline) + ECS
make fix           # auto-fix code style
make phpunit       # PHPUnit (phpunit-unit for the DB-less suite)
make behat         # Behat suites
make verify        # everything
```

PHPStan has **no baseline** (ADR-0006) - do not add one.

## Commits

Conventional Commits 1.0.0 (ADR-0007); template in `.gitmessage`. Update
`CHANGELOG.md` under `[Unreleased]` for notable changes. Never use em/en dashes in any
committed text - plain hyphens only.
