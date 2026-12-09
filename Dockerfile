FROM composer:2 AS composer-bin

FROM dunglas/frankenphp:1-php8.4-bookworm AS php-base

WORKDIR /app
RUN install-php-extensions intl mbstring pdo_mysql pdo_sqlite zip opcache

FROM php-base AS php-build

COPY --from=composer-bin /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && composer dump-autoload --no-dev --optimize --no-interaction

FROM node:22-bookworm-slim AS frontend

WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit

COPY resources ./resources
COPY vite.config.js ./
COPY --from=php-build /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

FROM php-base AS production

ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
COPY --from=php-build /app /app
COPY --from=frontend /app/public/build /app/public/build
COPY Caddyfile /etc/caddy/Caddyfile

RUN ln -s ../storage/app/public public/storage

EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=5s --start-period=10s CMD curl --fail --silent "http://127.0.0.1:${PORT:-8080}/up"

CMD ["sh", "-c", "mkdir -p storage/app/public storage/app/private && exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile"]
