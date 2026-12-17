FROM node:22-alpine AS frontend

WORKDIR /app
COPY package*.json ./
RUN npm ci --ignore-scripts
COPY resources ./resources
COPY public ./public
COPY vite.config.js ./
RUN npm run build

FROM composer:2 AS dependencies

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --no-interaction --no-progress --optimize-autoloader

FROM php:8.5-fpm-alpine AS runtime

RUN apk add --no-cache ca-certificates nginx icu-libs libzip \
    && apk add --no-cache --virtual .build-deps icu-dev libzip-dev \
    && docker-php-ext-install -j2 intl pdo_mysql zip \
    && apk del .build-deps \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf '[www]\nlisten = 127.0.0.1:9000\naccess.log = /dev/null\n' > /usr/local/etc/php-fpm.d/zzz-rushfit.conf

WORKDIR /var/www/html
COPY --from=dependencies /app/vendor ./vendor
COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database/migrations ./database/migrations
COPY public ./public
COPY resources/views ./resources/views
COPY routes ./routes
COPY artisan composer.json ./
COPY --from=frontend /app/public/build ./public/build
COPY docker/nginx.conf /etc/nginx/nginx.conf.template
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/rushfit-entrypoint

RUN mkdir -p bootstrap/cache storage/app/private storage/app/public \
        storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && php artisan package:discover --ansi \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APP_ENV=production APP_DEBUG=false PORT=8000 LOG_CHANNEL='"null"'
USER www-data
EXPOSE 8000
ENTRYPOINT ["rushfit-entrypoint"]
CMD ["web"]

FROM runtime AS demo
COPY database/seeders ./database/seeders

FROM runtime AS production
