# GlyGold

GlyGold is a Laravel-first e-commerce scaffolding engine for quickly generating modular store applications with sane defaults for storefront, admin, checkout, orders, inventory, coupons, and payments, while keeping the codebase extensible and pack-driven instead of locked into a monolith.

## V1 Includes
- Modular template packs with a generated Laravel app baseline.
- Core commerce domain: products, categories, carts, cart items, orders, order items, payments, coupons, reviews.
- Storefront flows: product browsing, cart, checkout, payment pages, order history, review submission.
- Admin flows: dashboard, order management, status updates, payment mark-as-paid, CSV exports, product/category/coupon/review management.
- Payment routing with gateway abstraction:
  - Flutterwave hosted checkout for `NGN` and `USD`.
  - Offline/manual flow for `RUB` with pending payment records.
- Inventory protections (transactional decrement on order placement + restoration on refund) and low-stock event hooks.
- Auth pack support via Jetstream (email/password) and optional social-auth add-on (Google enabled in UI, Apple code path present).
- Docker-first local stack templates and `Makefile` workflow.
- Baseline test suite for V1 commerce-critical behaviors.

## V1 Excludes
- Multi-vendor marketplace features.
- Multi-warehouse inventory.
- Advanced analytics dashboards and BI pipelines.
- AI assistant module runtime features.
- Additional payment providers beyond Flutterwave and Offline.
- Plugin marketplace and licensing server implementation.

## Packs Overview
- `core` (required): commerce models, routes, modules, migrations, docs, and baseline admin/storefront.
- `auth`: Jetstream Livewire auth setup and related route/view integration.
- `auth-social`: Socialite-based social auth integration (Google active in UI; Apple support retained in code/config).
- Placeholders/future direction packs present in repo: `api`, `analytics`, `ai`, `themes`, `admin`.

## Quickstart
Prerequisites: PHP + Composer + Node + Docker/Compose available in your dev environment.

```bash
# 1) Create a new app with interactive setup wizard
npx @glygold/cli init my-store

# Follow prompts for:
# - theme
# - packs (core/auth/auth-social)
# - optional auto-setup (make/composer/migrate/npm build)
# - loader-first output (full command logs go to .glygold/install.log)

cd my-store

# 2) If you skipped auto-setup, run manually:
make up
make install
make key
make migrate

# 3) Optional packs (if not selected in wizard):
glygold add core
glygold add auth
# optional
glygold add auth-social
```

Default URLs:
- App: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`

## Deployment Notes
- GlyGold templates are Docker-ready; generated apps include compose and make targets.
- Ensure production env vars are explicitly set (do not rely on development defaults).
- Minimum env essentials:
  - `APP_ENV`, `APP_KEY`, `APP_URL`
  - `DB_*`, `REDIS_*`, `QUEUE_CONNECTION`, `SESSION_DRIVER`
  - `MAIL_*`
  - `GLYGOLD_CURRENCY_DEFAULT`, `GLYGOLD_SUPPORTED_CURRENCIES`
  - `GLYGOLD_ADMIN_EMAIL`, `GLYGOLD_ORDER_NOTIFY_EMAILS`
  - `FLUTTERWAVE_PUBLIC_KEY`, `FLUTTERWAVE_SECRET_KEY`, `FLUTTERWAVE_ENCRYPTION_KEY`
  - Optional: `FLUTTERWAVE_WEBHOOK_HASH`, `GLYGOLD_OFFLINE_RUB_INSTRUCTIONS`
  - Optional social auth: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` (and Apple vars if enabled)

## Payments Overview
- Gateway selection is currency-driven via core payment support classes.
- Flutterwave path verifies transaction success before final paid transition.
- Offline path creates a pending payment with instruction snapshot.
- Payment confirmation is idempotent and centralized.
- Inventory/payment behavior reference: `templates/packs/core/files/modules/Core/Docs/payments-inventory-rules.md` (generated app path: `modules/Core/Docs/payments-inventory-rules.md`).

## Notifications
- Order, payment, order-status, and low-stock notifications are wired from domain events in `App\Providers\EventServiceProvider`.
- Notification listeners send emails immediately (`Notification::sendNow(...)`), so delivery does not depend on queue workers.
- Admin recipients are resolved in this order: `GLYGOLD_ORDER_NOTIFY_EMAILS` (comma-separated), then `GLYGOLD_ADMIN_EMAIL`, then `MAIL_FROM_ADDRESS`.
- Customer notifications require a valid email on the related user account.
- If delivery fails, warnings are written to `storage/logs/laravel.log` (for example: `Failed sending payment email to customer/admin`).

Operational checks:
- Ensure `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_FROM_ADDRESS` are valid.
- Set at least one admin recipient via `GLYGOLD_ORDER_NOTIFY_EMAILS` or `GLYGOLD_ADMIN_EMAIL`.
- After env changes, run `php artisan optimize:clear` in the generated app.

## Testing
Run tests inside a generated app:

```bash
php artisan test
```

For focused V1 commerce checks:

```bash
php artisan test tests/Feature
```

## License
TBD (license decision pending).

## Production Ship Checklist (VPS)
1. Copy `.env.production.example` to `.env` and fill all secrets.
2. Run `make prod-up`.
3. Run `make perm` (fix writable paths).
4. Run `make prod-migrate`.
5. Run `make prod-cache`.
6. Run `make prod-health` and `make prod-smoke`.
7. Verify workers are running (`queue`, `scheduler`) and healthy.
8. Keep `phpmyadmin` disabled in production (it is under `devtools` profile).

Notes:
- Health endpoints: `/health`, `/up`, `/api/ai/health`.
- Reminder command: `subscriptions:send-maintenance-reminders` (scheduler runs it daily).
- AI chat is rate-limited at route level and controller level.
