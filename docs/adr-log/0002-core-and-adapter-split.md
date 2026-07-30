# 0002 - Vendor-neutral core plugin + adapter plugins (ports and adapters)

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

E-invoicing has a stable domain core (generate an invoice for an order, number it, track
its lifecycle) and a volatile integration edge (per-country/government systems with their
own APIs, schemas and credentials - e.g. Poland's KSeF, mandatory since February/April
2026). Bundling an integration into the core would force every shop to carry every
integration's dependencies and release cadence.

## Decision

Split the ecosystem into a **vendor-neutral core** and **adapter plugins**, in separate
repositories:

- **Core** (`madcoders/sylius-einvoicing-plugin`, this repo): owns the `EInvoice`
  resource, numbering, the lifecycle state machine, admin UI, and the **submission port**
  `Madcoders\SyliusEinvoicingPlugin\Submission\EInvoiceSubmitterInterface`
  (returning a `SubmissionResult`). Ships a `NullSubmitter` so the core is fully
  functional standalone. The core never references any concrete external system.
- **Adapters** (e.g. `madcoders/sylius-einvoicing-ksef-plugin`): depend on the core,
  implement the port, and alias the `madcoders_sylius_einvoicing.submitter` service to
  their implementation. One adapter repo per external system.

Dependency direction is strictly adapter -> core.

## Consequences

- Anything KSeF-specific (FA(3) XML, tokens, API clients) is rejected from this repo; it
  belongs in the adapter.
- Changes to the port are breaking changes for all adapters - version them accordingly
  (semver major/minor) and note them in `UPGRADE.md`.
- New integrations follow the same recipe: new repo, require the core, implement
  `EInvoiceSubmitterInterface`, override the submitter alias.
- The core's `SubmissionResult` must stay expressive enough for adapters (accepted with
  external id / rejected with error); extend it in the core, never fork it in adapters.
