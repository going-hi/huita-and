#!/bin/sh
set -e
# Права на каталоги, куда пишет PHP (загрузки, при SQLite — data/)
mkdir -p /var/www/html/uploads /var/www/html/data
chown -R www-data:www-data /var/www/html/uploads /var/www/html/data 2>/dev/null || true
chmod -R ug+rwX /var/www/html/uploads /var/www/html/data 2>/dev/null || true
exec apache2-foreground
