#!/bin/bash
set -e

# Render binds the web service to $PORT (defaults to 10000 if not set)
PORT=${PORT:-10000}
sed -i "s/listen 10000;/listen ${PORT};/g" /etc/nginx/nginx.conf

# Ensure required storage folders exist
mkdir -p /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/storage/app/public

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# If APP_KEY is supplied, optimize and migrate
if [ -n "$APP_KEY" ]; then
    echo "==> Production: Optimizing Laravel..."
    php artisan storage:link || true
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true

    echo "==> Production: Running database migrations..."
    php artisan migrate --force || true
else
    echo "==> WARNING: APP_KEY is missing! Set APP_KEY in Render Environment Variables."
fi

echo "==> Starting PHP-FPM..."
php-fpm -D

echo "==> Starting Nginx on port ${PORT}..."
exec nginx -g "daemon off;"
