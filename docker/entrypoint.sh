#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

# توليد مفتاح التطبيق عند أول تشغيل
if [ -z "${APP_KEY}" ] && ! grep -q '^APP_KEY=base64' .env; then
    php artisan key:generate --force --no-interaction
fi

# انتظار قاعدة البيانات حتى تقبل الاتصال
if [ "${DB_CONNECTION}" = "mysql" ]; then
    echo "انتظار MySQL على ${DB_HOST}:${DB_PORT}..."
    for i in $(seq 1 30); do
        if php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); exit(0); } catch (Throwable $e) { exit(1); }'; then
            break
        fi
        sleep 2
    done
fi

php artisan storage:link --no-interaction 2>/dev/null || true
php artisan migrate --seed --force --no-interaction
php artisan config:clear >/dev/null 2>&1 || true

exec "$@"
