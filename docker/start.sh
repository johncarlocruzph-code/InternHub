#!/bin/sh
set -e

PORT="${PORT:-10000}"

sed -ri "s/Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p database storage/logs storage/app/private storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
touch database/database.sqlite

# Staging only: rebuild the database and seeded dummy accounts on every start.
php artisan migrate:fresh --seed --force

chown -R www-data:www-data database storage bootstrap/cache

exec apache2-foreground