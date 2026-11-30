FROM composer:2 AS composer

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libzip-dev libpng-dev libpq-dev \
    && docker-php-ext-install -j"$(nproc)" intl zip gd pdo_mysql pdo_pgsql \
    && a2dismod -f mpm_event mpm_worker \
    && a2enmod mpm_prefork rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY . .
COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/php.ini /usr/local/etc/php/conf.d/codeup.ini
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite DB_DATABASE=/data/database.sqlite \
    APP_DOCUMENTS_PATH=/data/documents APP_MEDIA_PATH=/data/media SESSION_DRIVER=database CACHE_DRIVER=file

EXPOSE 80
ENTRYPOINT ["sh", "/var/www/html/deploy/start.sh"]
