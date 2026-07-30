# Contributing

Thanks for contributing to the madcoders e-invoicing plugin!

## Setup

```bash
git clone git@github.com:mad-coders/madcoders-einvoicing-plugin.git
cd madcoders-einvoicing-plugin
make init            # docker containers, dependencies, assets, database
make install-hooks   # versioned git pre-commit hook
```

Working on the KSeF adapter too? Run `make init-workspace` instead - see
[workspace.md](workspace.md).

## Workflow

1. Branch from `main`.
2. Make one logical change at a time; keep the gates green as you go:
   `make static`, `make phpunit`, `make behat` (or `make verify` for everything).
3. Follow [ai/coding-rules.md](../ai/coding-rules.md); check `docs/adr-log/` before
   changing an area an ADR governs.
4. Commit using Conventional Commits (`.gitmessage` documents the format; enable it with
   `git config commit.template .gitmessage`).
5. Update `CHANGELOG.md` under `[Unreleased]` for notable changes.
6. Open a PR; CI (static + Sylius matrix) must pass.

## Testing policy

- New services get PHPUnit tests in `tests/Unit/`.
- New user-facing behaviour gets a Behat feature in `features/`.
- Never lower PHPStan strictness or add a baseline (ADR-0006).
