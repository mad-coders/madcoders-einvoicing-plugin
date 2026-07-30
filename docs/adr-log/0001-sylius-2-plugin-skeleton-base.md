# 0001 - Build on Sylius 2 PluginSkeleton with sylius/test-application

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The plugin targets Sylius 2 shops. Sylius provides an official `Sylius/PluginSkeleton`
(branch 2.2 at bootstrap time) whose 2.x line replaced the old in-repo
`tests/Application` Sylius app with the `sylius/test-application` composer package: the
full test shop lives in `vendor/sylius/test-application`, while the repository keeps only
app-level overrides in `tests/TestApplication/` (config, entities, templates). Our earlier
plugin (`madcoders/sylius-rma-plugin`, Sylius 1.12) predates this and carries the whole
test app in the repo.

## Decision

Bootstrap from **PluginSkeleton 2.2** and keep its modern layout:

- Plugin requires **PHP `^8.3`** and **Sylius `^2.0`** (Symfony `^6.4 || ^7.x`).
- The runtime test application comes from `sylius/test-application`; repo-side overrides
  live in `tests/TestApplication/` and `phpunit.xml.dist`/`behat.yml.dist` boot the
  `Sylius\TestApplication\Kernel`.
- Plugin config lives top-level (`src/`, `config/`, `templates/`, `translations/`,
  `assets/`) rather than under `src/Resources/` as in Sylius 1.x plugins.
- The plugin class uses `SyliusPluginTrait` and overrides `getPath()` to the repo root.

## Consequences

- Do not re-create a `tests/Application` app; extend the test app only through
  `tests/TestApplication/` overrides.
- Framework-integration surface (webpack entrypoints in `assets/`, layout hook templates
  in `templates/`) must keep the paths the test-application's webpack config expects.
- Sylius 1.x plugin idioms (Resources dir, `~1.x` pins, winzou state machine) do not
  apply here; see ADR-0004 for the state machine choice.
