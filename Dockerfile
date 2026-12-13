# syntax=docker/dockerfile:1

# --- Frontend assets -------------------------------------------------------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# --- PHP dependencies ------------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
# package:discover (post-autoload-dump) needs a .env to boot; the throwaway
# copy is deleted in the final stage so no baked-in env ever ships.
RUN cp .env.example .env && \
    composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# --- Runtime ---------------------------------------------------------------
FROM php:8.3-apache

# Extensions beyond the defaults bundled in the php image:
# pgsql (Supabase), mbstring, bcmath (Laravel money/math helpers), zip (Composer).
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev libonig-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql mbstring bcmath zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build
COPY docker/laravel.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN rm -f /var/www/html/.env \
    && mkdir -p storage/framework/cache/data storage/framework/sessions \
             storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html
EXPOSE 10000
ENTRYPOINT ["entrypoint.sh"]
