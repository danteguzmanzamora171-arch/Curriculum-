#!/bin/sh
set -eu
if [ ! -f /data/.env ]; then cp .env.example /data/.env; fi
ln -sf /data/.env /app/.env
if ! grep -q '^APP_KEY=base64:' /data/.env; then php artisan key:generate --force; fi
touch /data/database.sqlite
php artisan migrate --force
php artisan db:seed --force
exec php artisan serve --host=0.0.0.0 --port=8000
