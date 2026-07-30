# Architecture Decision Log

This folder records the **architectural decisions** for the madcoders e-invoicing
ecosystem - the load-bearing choices about how the plugins are built, and why. It is the
canonical home for those decisions; `ai/architecture.md` describes the resulting structure.

This log lives in the **core** repository (`madcoders/sylius-einvoicing-plugin`) and its
decisions bind the whole ecosystem, including the adapter repositories. Adapter-specific
decisions (e.g. KSeF API details) live in the adapter's own `docs/adr-log/`, numbered in
their own sequence and referencing this log where relevant.

Read these **on demand**, when you need the rationale behind a decision before changing
the area it covers - not as upfront reading for every task.

## Format

Each decision is one file, `NNNN-short-title.md`, using a lightweight template:

```
# NNNN - Title

- **Status:** Accepted | Superseded by [NNNN] | Deprecated
- **Date:** YYYY-MM-DD

## Context
Why a decision was needed.

## Decision
What we chose.

## Consequences
What this implies for new code (the rules to honour) and any trade-offs.
```

To add one: copy the next number, fill the template, and add a row to the index below.
Decisions are immutable once Accepted - to change one, add a new ADR that supersedes it
and flip the old one's status.

## Index

| ADR | Title | Status |
| :--- | :--- | :--- |
| [0001](0001-sylius-2-plugin-skeleton-base.md) | Build on Sylius 2 PluginSkeleton with sylius/test-application | Accepted |
| [0002](0002-core-and-adapter-split.md) | Vendor-neutral core plugin + adapter plugins (ports and adapters) | Accepted |
| [0003](0003-doctrine-xml-mapping-resource-model.md) | EInvoice via the Sylius resource model with XML Doctrine mapping | Accepted |
| [0004](0004-einvoice-lifecycle-state-machine.md) | Submission lifecycle via a Symfony Workflow state machine | Accepted |
| [0005](0005-xml-service-wiring-extension-points.md) | XML service wiring; interface aliases as extension points | Accepted |
| [0006](0006-quality-tooling.md) | Quality tooling: PHPStan + ECS + Rector + PHPUnit + Behat via Make | Accepted |
| [0007](0007-conventional-commits.md) | Adopt Conventional Commits | Accepted |
| [0008](0008-github-actions-ci.md) | CI on GitHub Actions: static job + Sylius test matrix | Accepted |
| [0009](0009-docker-first-development.md) | Docker-first development environment | Accepted |
| [0010](0010-multi-repo-workspace.md) | Multi-repo workspace with composer path repository for local dev | Accepted |
