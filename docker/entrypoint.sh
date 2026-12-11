#!/bin/sh
set -eu

mkdir -p storage/app/private storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
php artisan config:clear
php artisan view:clear
if [ -z "${APP_KEY:-}" ]; then
    if [ ! -s storage/app/private/container-key ]; then
        (umask 077; php artisan key:generate --show > storage/app/private/container-key)
    fi
    export APP_KEY="$(cat storage/app/private/container-key)"
fi
php artisan storage:link --force >/dev/null 2>&1 || true
php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port=8000
