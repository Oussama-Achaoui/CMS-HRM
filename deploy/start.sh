#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    printf '%s\n' 'APP_KEY is required. Generate one with php artisan key:generate --show.' >&2
    exit 1
fi

if [ "$DB_CONNECTION" = sqlite ]; then
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
    chown www-data:www-data "$(dirname "$DB_DATABASE")" "$DB_DATABASE"
    chmod 750 "$(dirname "$DB_DATABASE")"
    chmod 640 "$DB_DATABASE"
fi

install -d -o www-data -g www-data -m 750 "$APP_MEDIA_PATH" "$APP_DOCUMENTS_PATH"

su -s /bin/sh www-data -c 'php artisan migrate --force && php artisan db:seed --force && php artisan view:cache'
exec su -s /bin/sh www-data -c 'exec frankenphp run --config /etc/frankenphp/Caddyfile --adapter caddyfile'
