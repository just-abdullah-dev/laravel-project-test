#!/bin/sh
set -eu

cd /app

mkdir -p \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache \
  database

touch database/database.sqlite

if [ ! -f .env ]; then
  cp .env.example .env
fi

# Coolify can inject APP_KEY. If it does not, generate one for this container.
# artisan serve only forwards env vars when --no-reload is set, so export the key
# and mirror it into .env.
if [ -z "${APP_KEY:-}" ]; then
  APP_KEY="$(php artisan key:generate --show --no-ansi | tail -n 1)"
  export APP_KEY
  if grep -q '^APP_KEY=' .env; then
    sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" .env
  else
    printf '\nAPP_KEY=%s\n' "$APP_KEY" >> .env
  fi
fi

php artisan migrate --force --no-ansi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-80}" --no-reload
