#!/bin/sh
set -eu
cd "$(dirname "$0")"
docker compose version >/dev/null
docker info >/dev/null
if [ ! -f .env ]; then
    (
        umask 077
        for key in APP_SECRET DB_PASSWORD ROOT_PASSWORD; do
            value=$(openssl rand -hex 32)
            printf '%s=%s\n' "$key" "$value"
        done > .env.tmp
        mv .env.tmp .env
    )
fi
chmod +x learn study db-password app/bin/console app/bin/phpunit
if [ ! -f app/.env ]; then cp app/env.example app/.env; fi
docker compose build web
docker compose run --rm --no-deps -T -e COMPOSER_ALLOW_SUPERUSER=1 web sh -ec '
    composer install --prefer-dist --no-interaction --no-progress --no-scripts
    composer dump-autoload --working-dir=lessons/basics/49 --no-plugins --no-scripts
    mkdir -p var
    chown -R www-data:www-data var
'
docker compose up -d --wait
docker compose exec -T --user www-data web php bin/console cache:clear
docker compose exec -T web php bin/console assets:install public --no-interaction
printf '%s\n' 'Курс запущен. Открой http://127.0.0.1:18122/course/'
