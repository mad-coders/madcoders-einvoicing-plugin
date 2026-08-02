# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this
project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Initial plugin skeleton based on Sylius PluginSkeleton 2.2 (PHP ^8.3, Sylius ^2.0).
- `EInvoice` resource (entity, XML Doctrine mapping, Sylius resource registration).
- Submission lifecycle state machine (`madcoders_einvoicing` Symfony Workflow):
  `new -> queued -> submitted -> accepted | rejected | failed`, with `requeue`.
- `EInvoiceSubmitterInterface` port with `NullSubmitter` default implementation.
- `SubmitEInvoiceProcessor` orchestrating queueing, submission and result handling.
- Order-based e-invoice number generator (`EINV/<year>/<order number>`).
- Admin grid and menu entry for browsing e-invoices.
- Automatic e-invoice creation after payment completion, enabled per channel code, with
  one-invoice-per-order idempotency.
- Docker + Make based development environment, PHPStan/ECS/Rector/PHPUnit/Behat gates,
  GitHub Actions CI, architecture decision log, `ai/` docs, workspace bootstrap script.
