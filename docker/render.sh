#!/bin/sh
set -eu
: "${DB_URL:?Set DB_URL to the Neon connection string}"
: "${APP_SECRET:?Generate a private APP_SECRET in Render}"
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("APP_SECRET"), true));')"
if [ -n "${RENDER_EXTERNAL_HOSTNAME:-}" ]; then
    export APP_URL="https://$RENDER_EXTERNAL_HOSTNAME"
fi
sed -i "s/^Listen 80$/Listen ${PORT:-10000}/" /etc/apache2/ports.conf
sed -i "s/[*]:80>/*:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf
php artisan package:discover --quiet
php artisan migrate --force
php artisan db:seed --force
[ -L public/storage ] || php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
