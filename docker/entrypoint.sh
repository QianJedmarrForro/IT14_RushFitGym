#!/bin/sh
set -eu

if [ "${APP_ENV:-}" = local ] && [ -z "${APP_KEY:-}" ]; then
    if [ ! -s storage/app/private/container-key ]; then
        (umask 077; php artisan key:generate --show > storage/app/private/container-key)
    fi
    export APP_KEY="$(cat storage/app/private/container-key)"
fi

if [ "$1" != web ]; then
    exec "$@"
fi

: "${APP_KEY:?Set a persistent APP_KEY}"
case "$PORT" in
    ''|*[!0-9]*) echo 'PORT must be numeric' >&2; exit 1 ;;
esac
sed "s/@PORT@/$PORT/g" /etc/nginx/nginx.conf.template > /tmp/nginx.conf

php-fpm -F &
php_pid=$!
nginx -c /tmp/nginx.conf -g 'daemon off;' &
nginx_pid=$!
stop() {
    kill -QUIT "$nginx_pid" "$php_pid" 2>/dev/null || true
    wait
}
trap 'stop; exit 0' TERM INT
wait -n || true
stop
exit 1
