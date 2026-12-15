# Stage 1: Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

# Stage 2: Laravel application
FROM serversideup/php:8.4-fpm-nginx

USER root

RUN install-php-extensions intl

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build

USER www-data

RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

RUN php artisan package:discover --ansi
