#!/usr/bin/env bash
set -e

# Render memberikan PORT lewat environment variable
sed -i "s/Listen 80/Listen ${PORT:-80}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT:-80}>/g" /etc/apache2/sites-available/000-default.conf

# Migrasi otomatis setiap container start
php artisan migrate --force

# Cache konfigurasi, route, dan view untuk performa
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan Apache di foreground
apache2-foreground