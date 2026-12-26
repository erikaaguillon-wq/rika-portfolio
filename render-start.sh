#!/usr/bin/env bash
set -euo pipefail

mkdir -p database
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

php artisan config:clear
php artisan migrate --force --seed

PORT="${PORT:-8080}"
exec php artisan serve --host=0.0.0.0 --port="$PORT"
