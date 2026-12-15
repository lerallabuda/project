#!/bin/sh
set -e

cd /var/www/html

mkdir -p /data storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

[ -f /data/database.sqlite ] || touch /data/database.sqlite

chown -R www-data:www-data /data storage bootstrap/cache

rm -f bootstrap/cache/*.php

php artisan package:discover --ansi
php artisan migrate --force
php artisan storage:link --force >/dev/null 2>&1 || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data /data storage bootstrap/cache

exec "$@"
