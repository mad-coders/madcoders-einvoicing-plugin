.PHONY: help \
        init install update up run down clean logs docker-compose-check \
        php-shell node-shell node-watch frontend \
        database-init database-reset load-fixtures \
        test phpunit phpunit-unit behat \
        static phpstan ecs fix rector rector-fix \
        verify pre-commit install-hooks \
        validate lint-container ci \
        init-workspace

DOCKER_COMPOSE ?= docker compose
DOCKER_USER ?= "$(shell id -u):$(shell id -g)"
ENV ?= dev

DC      = ENV=$(ENV) DOCKER_USER=$(DOCKER_USER) $(DOCKER_COMPOSE)
PHP_RUN = $(DC) run --rm php

.DEFAULT_GOAL := help

help: ## List the available commands
	@grep -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| sort \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-18s\033[0m %s\n", $$1, $$2}'

## --- Bootstrap --------------------------------------------------------------

init: ## Bootstrap the plugin: containers, dependencies, assets, database
	@make -s docker-compose-check
	@if [ ! -e compose.override.yml ]; then \
		cp compose.override.dist.yml compose.override.yml; \
	fi
	@$(PHP_RUN) composer install --no-interaction --no-scripts --no-plugins
	@$(DC) run --rm nodejs
	@$(DC) up -d --wait
	@make -s database-init

init-workspace: ## Clone the KSeF adapter repo next to this one and bootstrap both
	@bin/init-workspace.sh

docker-compose-check:
	@$(DOCKER_COMPOSE) version >/dev/null 2>&1 || (echo "Please install docker compose or set DOCKER_COMPOSE=\"docker-compose\" for the legacy binary" && exit 1)

## --- Dependencies -----------------------------------------------------------

install: ## Install composer dependencies (in the php container)
	@$(PHP_RUN) composer install --no-interaction

update: ## Update composer dependencies (in the php container)
	@$(PHP_RUN) composer update --no-interaction

## --- Docker -----------------------------------------------------------------

up: ## Start all containers (php, mysql, nginx, mailhog)
	@$(DC) up -d --wait

run: up ## Alias for "make up"

down: ## Stop and remove the containers
	@$(DC) down

clean: ## Stop the containers and remove the volumes (destroys the database)
	@$(DC) down -v

logs: ## Tail the container logs
	@$(DC) logs -f

php-shell: ## Open a shell in the php container
	@$(DC) exec php sh

node-shell: ## Open a shell in the nodejs container
	@$(DC) run --rm -i nodejs sh

node-watch: ## Rebuild test application assets on change
	@$(DC) run --rm -i nodejs "npm run watch"

frontend: ## Install and build the test application assets
	@$(DC) run --rm nodejs

## --- Database ---------------------------------------------------------------

database-init: ## Create the database and run migrations
	@$(PHP_RUN) vendor/bin/console doctrine:database:create -n --if-not-exists
	@$(PHP_RUN) vendor/bin/console doctrine:migrations:migrate -n

database-reset: ## Drop and recreate the database, then run migrations
	@$(PHP_RUN) vendor/bin/console doctrine:database:drop -n --force --if-exists
	@$(PHP_RUN) vendor/bin/console doctrine:database:create -n
	@$(PHP_RUN) vendor/bin/console doctrine:migrations:migrate -n

load-fixtures: ## Load the Sylius fixtures
	@$(PHP_RUN) vendor/bin/console sylius:fixtures:load -n

## --- Tests ------------------------------------------------------------------

test: phpunit behat ## Run the full test suite (PHPUnit + Behat)

phpunit: ## Run all PHPUnit tests
	@$(PHP_RUN) vendor/bin/phpunit --colors=always

phpunit-unit: ## Run only the unit test suite (no database required)
	@$(PHP_RUN) vendor/bin/phpunit --colors=always --testsuite=unit

behat: ## Run the Behat suites (ENV=test)
	@ENV=test DOCKER_USER=root $(DOCKER_COMPOSE) run --rm php vendor/bin/behat --colors --strict --no-interaction -f progress

## --- Static analysis --------------------------------------------------------

static: phpstan ecs ## Run all static checks (PHPStan + ECS)

phpstan: ## Run PHPStan
	@$(PHP_RUN) vendor/bin/phpstan analyse -c phpstan.neon

ecs: ## Check the coding standard
	@$(PHP_RUN) vendor/bin/ecs check --no-progress-bar

fix: ## Auto-fix the coding standard violations
	@$(PHP_RUN) vendor/bin/ecs check --fix --no-progress-bar

rector: ## Preview Rector refactorings (dry run)
	@$(PHP_RUN) vendor/bin/rector process --dry-run

rector-fix: ## Apply Rector refactorings
	@$(PHP_RUN) vendor/bin/rector process

validate: ## Validate composer.json
	@$(PHP_RUN) composer validate --ansi --strict

lint-container: ## Lint the Symfony service container
	@$(PHP_RUN) vendor/bin/console lint:container

## --- Aggregates -------------------------------------------------------------

verify: static test ## Static checks + full test suite

pre-commit: static phpunit-unit ## Checks run by the git pre-commit hook

ci: validate static lint-container phpunit ## What the CI pipeline runs (without Behat)

install-hooks: ## Use the versioned git hooks in .githooks
	git config core.hooksPath .githooks
	@echo "Git hooks installed (core.hooksPath = .githooks)."
