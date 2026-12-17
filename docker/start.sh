#!/bin/sh
set -e

# .env y clave de la aplicación (se genera una nueva en cada arranque: solo afecta a las sesiones)
php artisan config:clear --no-interaction >/dev/null 2>&1 || true
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force --no-interaction

# URL pública que asigna Render
if [ -n "$RENDER_EXTERNAL_URL" ]; then export APP_URL="$RENDER_EXTERNAL_URL"; fi

# Base de datos SQLite dentro del contenedor
touch database/database.sqlite
php artisan migrate --force --no-interaction
# Los 151 Pokémon ya vienen en database/database.sqlite (importados de la PokeAPI)

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
