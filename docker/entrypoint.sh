#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is missing. Set it in the .env file before starting ShPaws." >&2
    exit 1
fi

mkdir -p /data
if [ ! -f /data/database.sqlite ]; then
    touch /data/database.sqlite
fi
chown www-data:www-data /data /data/database.sqlite

php artisan migrate --force

exec apache2-foreground
