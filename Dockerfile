FROM node:24-alpine AS assets
WORKDIR /app
COPY package*.json vite.config.js ./
COPY resources ./resources
RUN npm ci
RUN npm run build

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
COPY . .
RUN composer dump-autoload --optimize
RUN php artisan package:discover --ansi

FROM php:8.3-cli-alpine AS runtime

RUN apk add --no-cache bash icu-dev libzip-dev oniguruma-dev unzip linux-headers ${PHPIZE_DEPS} \
    && docker-php-ext-install intl pdo_mysql pcntl zip opcache \
    && apk del ${PHPIZE_DEPS}

WORKDIR /var/www/html

COPY --from=vendor /app .
COPY --from=assets /app/public/build ./public/build
COPY docker/start.sh /usr/local/bin/start

RUN chmod +x /usr/local/bin/start \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chmod -R ug+rw storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=8080

EXPOSE 8080

CMD ["start"]
