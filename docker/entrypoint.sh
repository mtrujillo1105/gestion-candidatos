#!/bin/bash
set -e

cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY no está definido."
    echo "Genera uno con: docker compose run --rm --no-deps -e APP_KEY=x app php artisan key:generate --show"
    echo "y defínelo en el archivo .env junto al docker-compose.yml (APP_KEY=base64:...)."
    exit 1
fi

mkdir -p storage/app/public/cvs storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache

echo "Esperando a la base de datos ${DB_HOST}:${DB_PORT}..."
for i in $(seq 1 40); do
    if php -r '
        try {
            new PDO(
                "mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"),
                getenv("DB_USERNAME"),
                getenv("DB_PASSWORD")
            );
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; then
        break
    fi
    if [ "$i" = "40" ]; then
        echo "ERROR: no se pudo conectar a la base de datos."
        exit 1
    fi
    sleep 3
done

php artisan storage:link --force --no-interaction || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

# Los seeders se ejecutan solo si la BD está vacía (primer arranque)
if [ "${RUN_SEEDERS:-true}" = "true" ]; then
    TOTAL=$(php artisan tinker --execute='echo DB::table("candidatos")->count();' 2>/dev/null | tail -n 1 | tr -dc '0-9')
    if [ "${TOTAL:-0}" = "0" ]; then
        echo "Base de datos vacía: ejecutando seeders..."
        php artisan db:seed --force --no-interaction
    fi
fi

php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

exec "$@"
