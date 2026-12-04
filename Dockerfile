# ANNISTOCK production image: Laravel served by FrankenPHP (Caddy + PHP 8.2).
# Built by Render from this repo on every push to main. Render injects the
# environment variables (APP_KEY, DB_URL, ADMIN_*) when the container starts.

# 1) Front-end assets (Vite + Tailwind)
FROM node:20-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# 2) PHP runtime with the extensions the app needs
FROM dunglas/frankenphp:1-php8.2-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_pgsql gd zip intl bcmath exif opcache \
    && printf "upload_max_filesize=4M\npost_max_size=8M\nmemory_limit=256M\nexpose_php=Off\n" > "$PHP_INI_DIR/conf.d/app.ini"
WORKDIR /app

# 3) Composer dependencies (no dev packages) + app code + built assets
FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --prefer-dist
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN rm -f public/storage \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi

# 4) Final image
FROM base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data docker/Caddyfile /etc/frankenphp/Caddyfile
RUN chmod +x /app/docker/start.sh \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=10000 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    DB_CONNECTION=pgsql

USER www-data
EXPOSE 10000
CMD ["/app/docker/start.sh"]
