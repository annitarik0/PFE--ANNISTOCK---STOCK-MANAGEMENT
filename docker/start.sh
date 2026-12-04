#!/bin/sh
# Container start on Render: prepare Laravel, migrate, make sure the admin exists, serve.
set -e
cd /app

# The disk is not persistent on Render's free plan: recreate the runtime folders.
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force
php artisan storage:link --force >/dev/null 2>&1 || true

# Create the admin from ADMIN_EMAIL / ADMIN_PASSWORD. The command does nothing
# (and says so) when that account already exists, so this is safe on every start.
if [ -n "$ADMIN_EMAIL" ]; then
    php artisan app:create-admin --no-interaction || true
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile
