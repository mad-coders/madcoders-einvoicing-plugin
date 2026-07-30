# 0009 - Docker-first development environment

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The plugin requires PHP ^8.3, MySQL, Node and a web server to run its Sylius test
application. Contributors' host setups vary; the RMA plugin ran PHP on the host with only
MySQL/Chrome in Docker, which kept a host-PHP requirement. The Sylius 2 PluginSkeleton
ships a full docker compose setup (`ghcr.io/sylius/sylius-php`, MySQL, nginx, nodejs,
mailhog).

## Decision

- Development is **docker-first**: every Make target that needs PHP or Node runs it in
  the compose services (`docker compose run --rm php ...`). `make init` bootstraps the
  whole environment; no host PHP/Node/MySQL is required.
- `compose.yml` pins the service images (PHP 8.3 alpine, MySQL 8.4, nginx, mailhog);
  `compose.override.dist.yml` (copied to the git-ignored `compose.override.yml` by
  `make init`) carries local conveniences: xdebug image, port mappings, volumes,
  environment.
- Working with host PHP (>= 8.3) remains possible - the repo layout doesn't depend on
  Docker - but the Make targets and docs assume containers.

## Consequences

- New tooling must be invocable through `docker compose run` and get a Make target.
- Environment changes go to `compose.override.dist.yml` (documented defaults), never
  only to a personal `compose.override.yml`.
- CI does not reuse these containers (it uses `BuildTestAppAction`); keep versions
  (PHP, MySQL, Node) aligned between `compose.yml` and `.github/workflows/ci.yml`.
