#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's dynamic PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage symlink exists and sync bundled catalog product photos
php artisan storage:link || true
mkdir -p storage/app/public/products
cp -f database/seeders/assets/products/* storage/app/public/products/ || true
chown -R www-data:www-data storage/app/public/products || true

# Run database migrations safely
php artisan migrate --force

# Optionally seed demo data (idempotent) when RUN_DEMO_SEED=true
if [ "${RUN_DEMO_SEED:-false}" = "true" ]; then
    php artisan db:seed --force || true
fi

# Warm Laravel production caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
