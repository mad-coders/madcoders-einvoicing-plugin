# 0004 - Submission lifecycle via a Symfony Workflow state machine

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

An e-invoice moves through a submission lifecycle with externally-caused outcomes
(accepted/rejected by the external system, failed on transport). Sylius 2 standardised on
**Symfony Workflow** for state machines (Sylius 1.x used `winzou/state-machine`). Free
`state` strings would allow illegal jumps (e.g. `accepted -> new`).

## Decision

Model the lifecycle as a Symfony Workflow **state machine** named `madcoders_einvoicing`
(`framework.workflows` in `config/config.yaml`), marking stored in the entity's `state`
property via the `method` marking store:

```
new -> queued -> submitted -> accepted
                          \-> rejected
new|queued|submitted -> failed        (transport/unexpected errors)
rejected|failed -> queued             (requeue)
```

- States and transition names are constants on `EInvoiceInterface` and
  `EInvoiceTransitions` - no string literals at call sites.
- `SubmitEInvoiceProcessor` is the only orchestrator: it queues, calls the submitter,
  stamps `submittedAt`/`externalId`/`errorMessage`, and applies the outcome transition.
  A throwing submitter yields `failed` with the error recorded; a `SubmissionResult`
  rejection yields `rejected`.
- `rejected` means the external system refused the invoice (content problem); `failed`
  means the submission attempt itself broke (transport problem). Both are re-queueable.

## Consequences

- Never call `setState()` from business code; apply transitions through the workflow
  (`state_machine.madcoders_einvoicing`). `setState()` exists only for the marking store
  and Doctrine.
- New lifecycle steps are added to the workflow config, the constants, and the mirrored
  graph in `SubmitEInvoiceProcessorTest` - keep the three in sync.
- Adapters signal outcomes exclusively through `SubmissionResult` or exceptions; they do
  not touch the state machine themselves.
