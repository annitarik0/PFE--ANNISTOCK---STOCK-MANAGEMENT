# ANNISTOCK on a Hugging Face Docker Space (free, no card).
# The Space only holds this file and README.md: the app code comes from the
# public GitHub repo. A new commit on main changes the API answer fetched
# below, which invalidates the cache, so "Restart / Rebuild" picks it up.

FROM alpine/git:latest AS src
ADD https://api.github.com/repos/annitarik0/PFE--ANNISTOCK---STOCK-MANAGEMENT/commits/main /tmp/main.json
RUN git clone --depth 1 --branch main https://github.com/annitarik0/PFE--ANNISTOCK---STOCK-MANAGEMENT.git /src

# 1) Front-end assets (Vite + Tailwind)
FROM node:20-bookworm-slim AS assets
WORKDIR /app
COPY --from=src /src/package.json /src/package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY --from=src /src/vite.config.js /src/tailwind.config.js /src/postcss.config.js ./
COPY --from=src /src/resources ./resources
COPY --from=src /src/public ./public
RUN npm run build

# 2) PHP runtime
FROM dunglas/frankenphp:1-php8.2-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_pgsql gd zip intl bcmath exif opcache \
    && printf "upload_max_filesize=4M\npost_max_size=8M\nmemory_limit=256M\nexpose_php=Off\n" > "$PHP_INI_DIR/conf.d/app.ini"
WORKDIR /app

# 3) Composer dependencies + code + built assets
FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=src /src/composer.json /src/composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --prefer-dist
COPY --from=src /src/ ./
COPY --from=assets /app/public/build ./public/build
RUN rm -rf .git tests public/storage \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi

# 4) Final image. Spaces run the container as user 1000.
FROM base AS runtime
COPY --from=dependencies --chown=1000:1000 /app /app
RUN cp /app/docker/Caddyfile /etc/frankenphp/Caddyfile \
    && chmod +x /app/docker/start.sh \
    && mkdir -p /config/caddy /data/caddy \
    && chown -R 1000:1000 /config/caddy /data/caddy /app

ENV PORT=7860 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    SESSION_DRIVER=database \
    SESSION_SECURE_COOKIE=true \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    MAIL_MAILER=log \
    DB_CONNECTION=pgsql

USER 1000
EXPOSE 7860
CMD ["/app/docker/start.sh"]
