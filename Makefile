DOCKER_COMPOSE=docker compose

.PHONY: build up down restart composer-install test phpstan cs-fix ecs consume bash

build:
	$(DOCKER_COMPOSE) build

up:
	$(DOCKER_COMPOSE) up -d

down:
	$(DOCKER_COMPOSE) down

restart: down up

composer-install:
	$(DOCKER_COMPOSE) run --rm app composer install

test:
	$(DOCKER_COMPOSE) run --rm -e APP_ENV=test -e MESSENGER_TRANSPORT_DSN=in-memory:// app vendor/bin/phpunit

phpstan:
	$(DOCKER_COMPOSE) run --rm app vendor/bin/phpstan analyse

cs-fix:
	$(DOCKER_COMPOSE) run --rm app vendor/bin/php-cs-fixer fix --diff

ecs:
	$(DOCKER_COMPOSE) run --rm app vendor/bin/ecs check

consume:
	$(DOCKER_COMPOSE) run --rm app php bin/console messenger:consume async -vv

bash:
	$(DOCKER_COMPOSE) run --rm app bash
