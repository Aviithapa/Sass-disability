# ----------------------------------------
# Variables
# ----------------------------------------
APP=Planit
PHP=php
COMPOSER=composer
ARTISAN=$(PHP) artisan
PINT=./vendor/bin/pint
PHPUNIT=./vendor/bin/phpunit
PHPSTAN=./vendor/bin/phpstan

# ----------------------------------------
# Default
# ----------------------------------------
.PHONY: help
help:
	@echo "Laravel Makefile commands:"
	@echo ""
	@echo "  make setup           Initial project setup"
	@echo "  make install         Install dependencies"
	@echo "  make serve           Run local server"
	@echo "  make cache           Optimize & cache"
	@echo "  make clear           Clear all caches"
	@echo "  make migrate         Run migrations"
	@echo "  make test            Run tests"
	@echo "  make lint            Run Pint (fix)"
	@echo "  make lint-test       Run Pint (check only)"
	@echo "  make stan            Run PHPStan"
	@echo "  make quality         Pint + PHPStan + Tests"
	@echo ""

# ----------------------------------------
# Setup & Install
# ----------------------------------------
.PHONY: setup install
setup: install key storage migrate

install:
	$(COMPOSER) install

key:
	$(ARTISAN) key:generate

storage:
	$(ARTISAN) storage:link || true

# ----------------------------------------
# Development
# ----------------------------------------
.PHONY: serve
serve:
	$(ARTISAN) serve

# ----------------------------------------
# Database
# ----------------------------------------
.PHONY: migrate
migrate:
	$(ARTISAN) migrate


# ----------------------------------------
# Cache & Optimization
# ----------------------------------------
.PHONY: cache clear
cache:
	$(ARTISAN) optimize
	$(ARTISAN) config:cache
	$(ARTISAN) route:cache
	$(ARTISAN) view:cache

clear:
	$(ARTISAN) optimize:clear
	$(ARTISAN) config:clear
	$(ARTISAN) route:clear
	$(ARTISAN) view:clear
	$(ARTISAN) cache:clear

# ----------------------------------------
# Code Quality
# ----------------------------------------
.PHONY: lint lint-test stan test quality

lint:
	@test -f $(PINT) || $(COMPOSER) require laravel/pint --dev
	$(PINT)

lint-test:
	$(PINT) --test

stan:
	@test -f $(PHPSTAN) || $(COMPOSER) require phpstan/phpstan --dev
	$(PHPSTAN) analyse

test:
	$(PHPUNIT)

quality: lint stan test

# ----------------------------------------
# Maintenance
# ----------------------------------------
.PHONY: dump update
dump:
	$(COMPOSER) dump-autoload

update:
	$(COMPOSER) update
