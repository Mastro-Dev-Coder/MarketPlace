# MarketOS - Premium Laravel Commerce Platform

## Stack
- Laravel 13.x (compatible with Laravel 12 architecture patterns)
- PHP 8.3
- Tailwind CSS 4
- Alpine.js
- Blade components + Vite
- MySQL (production) / SQLite (tests)

## Quick Installation
1. `composer install`
2. `cp .env.example .env`
3. Configure DB credentials in `.env`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `npm install`
7. `npm run dev` (or `npm run build`)
8. `php artisan serve`

## Admin Credentials
- Email: `admin@marketos.test`
- Password: `password123`

## Architecture
- `app/Repositories`: data access layer
- `app/Services`: business logic (catalog, checkout)
- `app/Policies`: authorization boundaries
- `app/Http/Requests`: validation layer
- `app/Events`, `app/Jobs`, `app/Notifications`: async/event-driven workflow
- `resources/views/layouts`: reusable UI shell
- `resources/views/storefront`, `resources/views/admin`: bounded UI modules

## Production Notes
- Queue worker: `php artisan queue:work`
- Cache warmup:
  - `php artisan config:cache`
  - `php artisan route:cache`
  - `php artisan view:cache`
- Storage link: `php artisan storage:link`

## Deployment Guide
1. Provision PHP 8.3, MySQL 8+, Redis (recommended), Nginx/Apache.
2. Set environment values (`APP_ENV=production`, `APP_DEBUG=false`).
3. Run:
   - `composer install --no-dev --optimize-autoloader`
   - `php artisan migrate --force`
   - `php artisan db:seed --class=DatabaseSeeder --force` (optional)
   - `npm ci && npm run build`
4. Configure supervisor/systemd for queue workers.
5. Enable HTTPS and secure headers.

## AI Feature Hooks
This foundation includes architecture points to add:
- AI product copy/SEO service class (`app/Services/AI/*`)
- AI moderation queue jobs
- AI recommendation endpoints via API resources

## Security Baseline
- CSRF enabled
- Validation via Form Requests
- Admin gate through middleware + policies
- Escaped Blade output by default
- Authentication-ready route groups
