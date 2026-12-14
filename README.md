# Zen Co. — yoga studio

Laravel 13 monolith (Blade + Tailwind CSS 4 + daisyUI 5 + SQLite + Vite/Bun).
Site languages: Estonian (default), Russian, English.

## Features
- Class catalogue with search, filters, sorting and pagination
- Booking with seat-capacity and double-booking protection
- Accounts, password reset, roles (user / admin), policies
- Admin panel: dashboard, classes, instructors, schedules, bookings, messages, users
- Contact form with e-mail notification
- REST API (Sanctum tokens) + OpenAPI docs at `/api-docs`

## Setup
    composer install
    bun install
    cp .env.example .env && php artisan key:generate
    touch database/database.sqlite
    php artisan migrate --seed
    php artisan storage:link
    php artisan zenco:admin you@example.com --only
    bun run dev          # terminal 1
    php artisan serve    # terminal 2

## Tests
    php artisan test
    php vendor/bin/pint --test

## Security
CSRF tokens, escaped output, Eloquent (parameterised queries), hashed passwords,
server-side validation, policies and role middleware, rate limiting (login, API,
contact form), honeypot, upload whitelist (jpg/png/webp, 2 MB, generated file names),
token expiry (7 days), secrets only in `.env`, security response headers.

## Production checklist
`APP_ENV=production`, `APP_DEBUG=false`, HTTPS, `SESSION_SECURE_COOKIE=true`,
persistent volume for `database/database.sqlite` and `storage/`, regular backups,
`php artisan config:cache route:cache view:cache`.