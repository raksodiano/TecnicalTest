include ./environments/.env.docker

ENV_FILE ?= ./environments/.env.docker
DOCKER_COMPOSE := docker compose --env-file $(ENV_FILE)

.PHONY: up down build reload

up:
	@$(DOCKER_COMPOSE) up -d --force-recreate

down:
	@$(DOCKER_COMPOSE) down

build:
	@$(DOCKER_COMPOSE) build

reload:
	@echo "Reconstruyendo y levantando servidor local..."
	@$(MAKE) -s build
	@$(MAKE) -s down
	@$(MAKE) -s up

initial-%:
	@docker exec -it $* sh -c "composer install --optimize-autoloader --no-dev"

artisan-cache-%:
	@docker exec -it $* sh -c "php artisan config:cache && php artisan route:cache && php artisan cache:clear"

exec-%:
	@docker exec -it $* sh -c "$(CMD)"
