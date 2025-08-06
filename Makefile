# Laravel CRUD API Makefile

.PHONY: help build up down restart logs shell migrate fresh seed test docs

# Default target
help:
	@echo "Available commands:"
	@echo "  build    - Build Docker containers"
	@echo "  up       - Start containers"
	@echo "  down     - Stop containers"
	@echo "  restart  - Restart containers"
	@echo "  logs     - Show container logs"
	@echo "  shell    - Open shell in app container"
	@echo "  migrate  - Run database migrations"
	@echo "  fresh    - Fresh migrate and seed"
	@echo "  seed     - Run database seeders"
	@echo "  test     - Run tests"
	@echo "  docs     - Generate Swagger documentation"

# Build containers
build:
	docker-compose build

# Start containers
up:
	docker-compose up -d

# Stop containers
down:
	docker-compose down

# Restart containers
restart: down up

# Show logs
logs:
	docker-compose logs -f

# Open shell in app container
shell:
	docker-compose exec --user laravel app bash

# Run migrations
migrate:
	docker-compose exec --user laravel app php artisan migrate --force

# Fresh migrate and seed
fresh:
	docker-compose exec --user laravel app php artisan migrate:fresh --seed --force

# Run seeders
seed:
	docker-compose exec --user laravel app php artisan db:seed --force

# Run tests
test:
	docker-compose exec --user laravel app php artisan test

# Generate Swagger documentation
docs:
	docker-compose exec --user laravel app php artisan l5-swagger:generate

# Clear all caches
clear:
	docker-compose exec --user laravel app php artisan config:clear
	docker-compose exec --user laravel app php artisan route:clear
	docker-compose exec --user laravel app php artisan cache:clear

# Install dependencies
install:
	docker-compose exec --user laravel app composer install

# Update dependencies
update:
	docker-compose exec --user laravel app composer update 