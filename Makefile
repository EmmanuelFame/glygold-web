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
	docker compose exec php bash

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

.PHONY: routes tinker leadlast

routes:
	docker compose exec php sh -lc 'php artisan route:list'

tinker:
	docker compose exec php sh -lc 'php artisan tinker'

leadlast:
	docker compose exec php sh -lc 'php artisan tinker --execute="dump(\App\Models\Lead::query()->latest()->first()?->toArray());"'

.PHONY: prod-up prod-down prod-migrate prod-cache prod-health prod-smoke

prod-up:
	docker compose up -d --build

prod-down:
	docker compose down

prod-migrate:
	docker compose exec -T php sh -lc 'php artisan migrate --force'

prod-cache:
	docker compose exec -T php sh -lc 'php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache'

prod-health:
	docker compose ps
	docker compose exec -T php sh -lc 'php artisan route:list | grep -E "up|ai/health|admin/subscriptions|order/{plan}" || true'
	curl -fsS http://localhost:8080/health || true
	curl -fsS http://localhost:8080/up || true
	curl -fsS http://localhost:8080/api/ai/health || true

prod-smoke:
	docker compose exec -T php sh -lc 'php artisan migrate:status'
	docker compose exec -T php sh -lc 'php artisan about'
	docker compose exec -T php sh -lc 'php artisan list | grep subscriptions:send-maintenance-reminders || true'
