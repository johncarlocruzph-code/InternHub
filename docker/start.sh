#!/bin/sh
set -e

PORT="${PORT:-10000}"

sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p database storage/logs storage/app/private storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
touch database/database.sqlite

chown -R www-data:www-data database storage bootstrap/cache

# Staging only: rebuild the database and seeded dummy accounts on every start.
php artisan migrate:fresh --seed --force

exec apache2-foreground
