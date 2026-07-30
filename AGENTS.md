# AGENTS.md

Entry point for AI agents and contributors working on **madcoders/sylius-einvoicing-plugin**,
the core e-invoicing plugin for Sylius 2. It generates and stores e-invoices for orders and
exposes a submission port implemented by adapter plugins (currently
`madcoders/sylius-einvoicing-ksef-plugin` for the Polish KSeF system).

## Read first

- `ai/coding-rules.md` - conventions to follow; the quality gates that must stay green.
- This file (`AGENTS.md`) - orientation, commands, and the testing policy.

## Deeper context (read on demand)

Pull these in **only when a change needs deeper understanding** of the area you are
touching - not as upfront reading for every task:

- `docs/adr-log/` - the **architectural decisions** and their rationale. Open the relevant
  ADR before changing the area it governs; index in `docs/adr-log/README.md`.
- `ai/architecture.md` - the structural map (entity, resource, state machine, services,
  admin UI, test setup).
- `ai/tasks/` - the ordered task breakdown; a record of how the plugin was built and what
  is planned next.
- `docs/workspace.md` - the two-repo workspace (core + KSeF adapter) and the composer
  path-repository development flow.

## Looking things up (Sylius docs & code examples)

Don't guess at Sylius/Symfony/Doctrine APIs from memory - they shift between versions and
this project pins specific ones (Sylius `^2.0`, Symfony `^6.4 || ^7.x`, PHP `^8.3`). When
you need framework behaviour, configuration, or a usage example, use the MCP tools:

- **context7** (`mcp__context7__*`) - fetch current, version-correct documentation for
  Sylius, Symfony, Doctrine and other libraries before relying on an API.
- **grep-app** (`mcp__grep-app__*`) - search real-world code across public repositories for
  concrete usage patterns (e.g. how other Sylius 2 plugins wire a resource or a grid).

## Golden rule

**Run the relevant gates after each change.** Make one logical change, run the matching
gate, confirm green, then continue. Keep diffs minimal and targeted.

## Layout

- `src/` - plugin source (`Madcoders\SyliusEinvoicingPlugin\`, PSR-4): `Entity/`,
  `Factory/`, `Generator/`, `Processor/`, `Submission/` (the port), `StateMachine/`,
  `Menu/`, `DependencyInjection/`, `Migrations/`.
- `config/` - `services.xml` (DI), `config.yaml` (resource, workflow, grid),
  `doctrine/model/` (XML mapping), `routes/`.
- `tests/` - `Unit/` (PHPUnit), `Behat/` (contexts + pages), `TestApplication/`
  (app-level test config; the runtime test app lives in `vendor/sylius/test-application`).
- `features/` - Behat feature files.
- `translations/` - `messages.<locale>.yaml`; never hardcode user-facing strings.

## Commands

All through Make (docker-first; `make help` lists everything):

```
make init          # bootstrap: containers, dependencies, assets, database
make static        # PHPStan + ECS
make phpunit       # PHPUnit (make phpunit-unit for DB-less unit suite)
make behat         # Behat suites
make verify        # static + full test suite
make fix           # auto-fix code style
```

## Architectural decisions (glance level)

1. Sylius 2 PluginSkeleton base with `sylius/test-application` (ADR-0001)
2. Core/adapter split: this plugin is vendor-neutral; government integrations are
   separate adapter plugins implementing `EInvoiceSubmitterInterface` (ADR-0002)
3. Doctrine XML mapping + Sylius resource model for `EInvoice` (ADR-0003)
4. Submission lifecycle as a Symfony Workflow state machine (ADR-0004)
5. XML service wiring; interface aliases are the extension points (ADR-0005)
6. Quality tooling: PHPStan (level max, no baseline) + ECS + Rector + PHPUnit + Behat
   via Make (ADR-0006)
7. Conventional Commits (ADR-0007); commit template in `.gitmessage`
8. GitHub Actions CI: static job + Sylius matrix via BuildTestAppAction (ADR-0008)
9. Docker-first development environment (ADR-0009)
10. Multi-repo workspace, adapter develops against core via composer path repo (ADR-0010)

## Testing policy

- Every new service gets PHPUnit tests under `tests/Unit/`, asserting behaviour.
- Every new user-facing feature gets a Behat feature under `features/`.
- The state machine graph in `config/config.yaml` and the one mirrored in
  `SubmitEInvoiceProcessorTest` must stay in sync.
- Never mark work done with a red gate.
