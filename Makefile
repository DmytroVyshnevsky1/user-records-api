DOCKER_COMPOSE=docker compose
APP_URL=http://localhost:8080
API_DOC_URL=$(APP_URL)/api/doc

.DEFAULT_GOAL := help

.PHONY: help init build start up down restart composer-install test phpstan cs-fix ecs consume bash

help: ## Show available commands.
	@echo "Available commands:"
	@echo "  make init              Build images, install dependencies, and start the app."
	@echo "  make start             Start API, MongoDB, Redis, and async worker."
	@echo "  make down              Stop and remove Docker Compose containers."
	@echo "  make restart           Restart the application stack."
	@echo "  make build             Build Docker images."
	@echo "  make composer-install  Install Composer dependencies inside Docker."
	@echo "  make test              Run PHPUnit tests."
	@echo "  make phpstan           Run PHPStan static analysis."
	@echo "  make ecs               Run Easy Coding Standard checks."
	@echo "  make cs-fix            Run PHP CS Fixer."
	@echo "  make consume           Run Messenger worker in the foreground."
	@echo "  make bash              Open a shell in the app container."

init: build composer-install start ## Build images, install dependencies, and start the app.

build: ## Build Docker images.
	$(DOCKER_COMPOSE) build

start: ## Start API, MongoDB, Redis, and async worker.
	$(DOCKER_COMPOSE) up -d
	@echo ""
	@echo "Application: $(APP_URL)"
	@echo "API docs:    $(API_DOC_URL)"

up: start ## Alias for start.

down: ## Stop and remove Docker Compose containers.
	$(DOCKER_COMPOSE) down

restart: down start ## Restart the application stack.

composer-install: ## Install Composer dependencies inside Docker.
	$(DOCKER_COMPOSE) run --rm app composer install

test: ## Run PHPUnit tests.
	$(DOCKER_COMPOSE) run --rm -e APP_ENV=test -e MESSENGER_TRANSPORT_DSN=in-memory:// -e MESSENGER_FAILED_TRANSPORT_DSN=in-memory:// app vendor/bin/phpunit

phpstan: ## Run PHPStan static analysis.
	$(DOCKER_COMPOSE) run --rm app vendor/bin/phpstan analyse

cs-fix: ## Run PHP CS Fixer.
	$(DOCKER_COMPOSE) run --rm app vendor/bin/php-cs-fixer fix --diff

ecs: ## Run Easy Coding Standard checks.
	$(DOCKER_COMPOSE) run --rm app vendor/bin/ecs check

consume: ## Run Messenger worker in the foreground.
	$(DOCKER_COMPOSE) run --rm app php bin/console messenger:consume async -vv

bash: ## Open a shell in the app container.
	$(DOCKER_COMPOSE) run --rm app bash
