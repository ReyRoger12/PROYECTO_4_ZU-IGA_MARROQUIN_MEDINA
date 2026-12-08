#!/bin/sh
set -eu

if [ "${APP_ENV:-}" = production ]; then
    : "${APP_KEY:?Configura APP_KEY en el servicio antes de desplegar}"
    : "${DB_URL:?Configura DB_URL con el servicio PostgreSQL}"
    [ "${DB_CONNECTION:-}" = pgsql ] || {
        echo 'Configura DB_CONNECTION=pgsql en el servicio.' >&2
        exit 1
    }
fi

exec php artisan migrate --force --no-interaction
