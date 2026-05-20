# Booking System — common commands.
# Run `make help` to see what's available.

DC          := docker compose
APP         := $(DC) exec app
APP_NO_TTY  := $(DC) exec -T app
PHP         := $(APP) php
ARTISAN     := $(APP) php artisan
COMPOSER    := $(APP) composer
NPM         := $(APP) npm
PEST        := $(APP) ./vendor/bin/pest
DB_NAME     := booking-system
DB_USER     := postgres
DB_HOST     := localhost
DB_PORT     := 5432

.DEFAULT_GOAL := help
.PHONY: help setup db build up down restart status logs shell composer-install \
        key migrate fresh seed test docs npm-install npm-build npm-dev clean

help:  ## show this help
	@awk 'BEGIN {FS = ":.*##"; printf "Usage: make <target>\n\nTargets:\n"} \
	      /^[a-zA-Z_-]+:.*##/ { printf "  \033[36m%-18s\033[0m %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

# ----- first-time setup ------------------------------------------------------

setup: db build up composer-install key npm-install npm-build migrate seed docs  ## full first-time bootstrap
	@echo ""
	@echo "Setup done. Open http://localhost:8080"
	@echo "Demo user: demo@example.com / password"

db:  ## create the host postgres database (idempotent)
	@if psql -h $(DB_HOST) -p $(DB_PORT) -U $(DB_USER) -lqt | cut -d \| -f 1 | grep -qw "$(DB_NAME)"; then \
		echo "database '$(DB_NAME)' already exists"; \
	else \
		echo "creating database '$(DB_NAME)'..."; \
		createdb -h $(DB_HOST) -p $(DB_PORT) -U $(DB_USER) "$(DB_NAME)"; \
	fi

# ----- docker stack ---------------------------------------------------------

build:  ## build the app image
	$(DC) build

up:  ## start the stack in the background
	$(DC) up -d

down:  ## stop the stack
	$(DC) down

restart:  ## restart all services
	$(DC) restart

status:  ## list running containers
	$(DC) ps

logs:  ## tail logs for all services
	$(DC) logs -f

shell:  ## open a bash shell inside the app container
	$(APP) bash

# ----- php / laravel --------------------------------------------------------

composer-install:  ## install composer dependencies
	$(COMPOSER) install --no-interaction --no-progress

key:  ## generate APP_KEY (only if .env is missing one)
	$(ARTISAN) key:generate --force

migrate:  ## run database migrations
	$(ARTISAN) migrate --force

fresh:  ## drop everything and re-migrate + re-seed
	$(ARTISAN) migrate:fresh --seed --force

seed:  ## run database seeders
	$(ARTISAN) db:seed --force

test:  ## run the pest test suite
	$(PEST)

docs:  ## regenerate scribe api docs
	$(ARTISAN) scribe:generate

# ----- frontend -------------------------------------------------------------

npm-install:  ## install npm dependencies
	$(NPM) install --no-audit --no-fund

npm-build:  ## build production assets
	$(NPM) run build

npm-dev:  ## start vite dev server
	$(NPM) run dev

# ----- cleanup --------------------------------------------------------------

clean:  ## stop stack and wipe images + volumes
	$(DC) down -v --rmi local
