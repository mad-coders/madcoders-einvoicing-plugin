# 0005 - XML service wiring; interface aliases as extension points

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The plugin's services must be explicit (plugins are consumed by unknown applications;
autowiring surprises are costly), overridable per application, and consistent with the
madcoders RMA plugin conventions (XML wiring).

## Decision

- Services are wired in **XML** (`config/services.xml`, with room for per-concern files
  under `config/services/`). No service autowiring/autodiscovery in the plugin.
- Every replaceable collaborator gets a **snake_case service id** plus an
  **interface alias**:
  `madcoders_sylius_einvoicing.generator.e_invoice_number`,
  `madcoders_sylius_einvoicing.submitter`,
  `madcoders_sylius_einvoicing.processor.submit_e_invoice`, each aliased from its
  interface FQCN. Applications and adapters override behaviour by re-aliasing or
  decorating the snake_case id - most importantly the **submitter** (see ADR-0002).
- The resource factory is customised by **decorating**
  `madcoders_sylius_einvoicing.factory.e_invoice` (the id Sylius registers), so
  `EInvoiceFactory` stays compatible with everything that consumes the resource factory.

## Consequences

- New services: add the XML definition + interface alias; keep constructor injection and
  final classes (entities excepted).
- Renaming a snake_case service id is a breaking change for adapters and applications -
  treat ids as public API.
- Behat-only services live in `tests/Behat/Resources/services.xml`, not in the plugin
  container config.
