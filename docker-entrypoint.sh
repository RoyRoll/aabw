#!/bin/sh
set -e

PORT_TO_USE="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT_TO_USE}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT_TO_USE}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/writable/database \
         /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads \
         /var/www/html/writable/debugbar

if [ -z "${DB_HOST}" ]; then
    php /var/www/html/spark migrate --all
    php /var/www/html/spark db:seed InitialSeeder
fi

chown -R www-data:www-data /var/www/html/writable
chmod -R 775 /var/www/html/writable

exec apache2-foreground
