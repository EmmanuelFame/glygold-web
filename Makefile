.PHONY: up down build logs sh install key migrate fresh perm optimize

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

# Fix permissions (run often; safe)
perm:
	docker compose exec php sh -lc '\
	  mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache; \
	  touch storage/logs/laravel.log; \
	  chown -R www-data:www-data storage bootstrap/cache; \
	  chmod -R ug+rw storage bootstrap/cache; \
	'

install:
	docker compose exec php sh -lc 'composer install'

key:
	docker compose exec php sh -lc 'php artisan key:generate'

migrate:
	docker compose exec php sh -lc 'php artisan migrate'

fresh:
	docker compose exec php sh -lc 'php artisan migrate:fresh --seed'

optimize:
	docker compose exec php sh -lc 'php artisan optimize:clear'
