#!/bin/sh
set -eu

php artisan migrate --force
php artisan config:cache

exec "$@"
