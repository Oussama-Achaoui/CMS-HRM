FROM composer:2 AS composer

FROM dunglas/frankenphp:1-php8.4-bookworm

RUN install-php-extensions pdo_sqlite pdo_mysql pdo_pgsql intl zip gd

WORKDIR /app
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY . .
COPY deploy/Caddyfile /etc/frankenphp/Caddyfile
COPY deploy/php.ini /usr/local/etc/php/conf.d/codeup.ini
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && chown -R www-data:www-data storage bootstrap/cache \
    && frankenphp validate --config /etc/frankenphp/Caddyfile --adapter caddyfile

ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite DB_DATABASE=/data/database.sqlite \
    APP_DOCUMENTS_PATH=/data/documents APP_MEDIA_PATH=/data/media SESSION_DRIVER=database CACHE_DRIVER=file

EXPOSE 8080
ENTRYPOINT ["sh", "/app/deploy/start.sh"]
