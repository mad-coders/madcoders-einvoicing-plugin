# 0007 - Adopt Conventional Commits

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

Commit history should be scannable and mechanically useful (changelog generation, semver
hints). The madcoders RMA plugin already adopted Conventional Commits (its ADR-0009); the
e-invoicing repos follow the same convention from the first commit.

## Decision

- Commit messages follow **Conventional Commits 1.0.0**:
  `<type>(<scope>): <subject>` with types
  `feat | fix | docs | refactor | test | build | ci | chore | perf | style | revert`.
- Scopes are free-form areas, e.g. `(invoice)`, `(submission)`, `(admin)`, `(deps)`;
  in the KSeF repo also `(client)`, `(fa3)`, `(auth)`.
- Breaking changes: `!` after type/scope and/or a `BREAKING CHANGE:` footer.
- The commit template `.gitmessage` documents the format
  (`git config commit.template .gitmessage`).
- Notable changes are additionally recorded in `CHANGELOG.md` under `[Unreleased]`.

## Consequences

- Squashed PR titles must themselves be valid Conventional Commit subjects.
- Release notes and semver decisions read from commit types (`feat` -> minor,
  `fix` -> patch, breaking -> major).
