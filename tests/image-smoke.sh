#!/bin/sh
set -eu
image=${1:?Pass a locally built image}
docker run --rm "$image" sh -ec '
    test "$(id -u)" != 0
    test -s public/build/manifest.json
    test -s vendor/autoload.php
    test -s /etc/ssl/certs/ca-certificates.crt
    for path in .git .env* tmp tests docs database/seeders docker-compose.yml node_modules vendor/phpunit; do
        test ! -e "$path"
    done
    test -z "$(find . -iname "*.sql" -o -iname "*.zip")"
    php -m | grep -qx pdo_mysql
    ls -la
'

# No database supplied. Startup must not depend on migrations or seeding.
id=$(docker run -d -p 127.0.0.1::8765 -e PORT=8765 -e SESSION_DRIVER=array \
    -e CACHE_STORE=array -e RAILWAY_ENVIRONMENT_ID=smoke \
    -e APP_KEY="base64:$(openssl rand -base64 32)" "$image")
trap 'docker stop "$id" >/dev/null; docker rm "$id" >/dev/null' EXIT
url="http://$(docker port "$id" 8765/tcp)"
curl -fsS --retry 10 --retry-connrefused --retry-delay 1 "$url/up" >/dev/null
headers=$(curl -fsS -I -H 'X-Forwarded-Proto: https' -H 'X-Forwarded-Host: gym.example' \
    "$url/admin")
printf '%s\n' "$headers" | grep -qi 'location: https://gym.example/login'
for path in /.env /.htaccess /composer.json /vendor/autoload.php /tmp/rushfit-before-mvp.sql; do
    test "$(curl -sS -I -w '%{http_code}' "$url$path" | tail -n 1)" = 404
done
