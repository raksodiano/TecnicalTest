include ./environments/.env.docker

ENV_FILE ?= ./environments/.env.docker
DOCKER_COMPOSE := docker compose --env-file $(ENV_FILE)

.PHONY: up down build reload install-node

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

install-node:
	@docker exec -it app_front_dev sh -c "npm install"

exec-%:
	@docker exec -it $* sh -c "$(CMD)"
