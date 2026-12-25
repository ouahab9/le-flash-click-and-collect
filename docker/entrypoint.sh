#!/bin/sh
set -eu

PORT="${PORT:-10000}"

# Render fournit le port dans la variable PORT.
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/\*:10000/*:${PORT}/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Prépare la base PostgreSQL avant de démarrer le site.
php artisan migrate --force

# Importe le catalogue vape sans remettre a zero les stocks existants.
php artisan db:seed --class="Database\\Seeders\\VapeCatalogSeeder" --force

exec "$@"
