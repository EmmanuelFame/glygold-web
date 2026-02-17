.PHONY: up down build logs sh install key migrate fresh

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build

logs:
	docker compose logs -f

sh:
	docker compose exec php sh

install:
	docker compose exec php composer install

key:
	docker compose exec php php artisan key:generate

migrate:
	docker compose exec php php artisan migrate

fresh:
	docker compose exec php php artisan migrate:fresh --seed