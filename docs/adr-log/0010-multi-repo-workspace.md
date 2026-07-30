# 0010 - Multi-repo workspace with composer path repository for local dev

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The ecosystem is split into a core plugin and adapter plugins (ADR-0002) in separate
GitHub repositories. Developers usually work on both at once (a port change lands
together with its adapter implementation), which needs a friction-free cross-repo dev
flow, while CI and production installs must resolve published packages.

## Decision

- The repos are **siblings on disk**, and the **core repo is the workspace entry point**:
  `make init-workspace` (backed by `bin/init-workspace.sh`) clones
  `madcoders-einvoicing-ksef-plugin` next to this checkout (SSH, HTTPS fallback) and
  bootstraps both repos. The script is idempotent.
- The adapter declares a **composer `path` repository** pointing at
  `../madcoders-einvoicing-plugin`. When the sibling checkout exists, `composer install`
  in the adapter symlinks the local core, so port changes are visible immediately;
  otherwise composer falls back to the published package (VCS/Packagist).
- Cross-repo work is two PRs (one per repo) referencing each other; the adapter's CI
  tests against the core's published branch, not the local path.

## Consequences

- Neither repo commits a `composer.lock` (standard library practice); this also
  prevents accidentally locking the adapter to a local `path` symlink.
- A port change in the core is only "done" when the adapter's suite passes against it in
  the workspace.
- New adapter repos join the workspace by extending `bin/init-workspace.sh`'s repo list.
