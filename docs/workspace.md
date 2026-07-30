# Multi-repo workspace

The madcoders e-invoicing ecosystem spans two GitHub repositories (see
[ADR-0002](adr-log/0002-core-and-adapter-split.md) and
[ADR-0010](adr-log/0010-multi-repo-workspace.md)):

| Repo | Package | Role |
| :--- | :--- | :--- |
| [madcoders-einvoicing-plugin](https://github.com/mad-coders/madcoders-einvoicing-plugin) | `madcoders/sylius-einvoicing-plugin` | Core: domain, lifecycle, submission port. **Workspace entry point.** |
| [madcoders-einvoicing-ksef-plugin](https://github.com/mad-coders/madcoders-einvoicing-ksef-plugin) | `madcoders/sylius-einvoicing-ksef-plugin` | Adapter for KSeF (Polish national e-invoicing system). Requires the core. |

## Bootstrap

From a checkout of **this** (core) repository:

```bash
make init-workspace
```

This runs `bin/init-workspace.sh`, which:

1. Clones `madcoders-einvoicing-ksef-plugin` as a **sibling directory** of this checkout
   (SSH first, HTTPS fallback). Existing checkouts are left untouched - the script is
   idempotent.
2. Runs `make init` in each repo that is not yet initialised (containers, dependencies,
   assets, database).

Resulting layout:

```
<parent>/
├── madcoders-einvoicing-plugin/        <- you are here (core)
└── madcoders-einvoicing-ksef-plugin/   <- adapter
```

## Local development across repos

The adapter's `composer.json` declares a `path` repository pointing at
`../madcoders-einvoicing-plugin`. When the sibling checkout exists, composer symlinks
your local core into the adapter's vendor dir, so a port change in the core is
immediately visible in the adapter - no publishing, no `composer update` loop.

Without the sibling checkout (e.g. a standalone clone of the adapter), composer resolves
the published `madcoders/sylius-einvoicing-plugin` package instead.

## Rules of the road

- Dependency direction is strictly **adapter -> core**; nothing KSeF-specific may appear
  in the core (ADR-0002).
- A change to the submission port is only done when the adapter's suite is green against
  it in the workspace.
- Cross-repo changes ship as two PRs referencing each other; each repo's CI runs
  independently (the adapter's CI installs the core from GitHub, not from the path).
- Architectural decisions binding both repos live in this repo's `docs/adr-log/`;
  adapter-only decisions live in the adapter's log.
