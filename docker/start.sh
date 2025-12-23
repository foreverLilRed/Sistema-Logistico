#!/bin/bash
set -e

echo ">>> INICIANDO LOGISTICA..."

# Asegurar directorios de logs
mkdir -p /var/log/nginx
touch /var/log/nginx/access.log
touch /var/log/nginx/error.log
chown -R www-data:www-data /var/log/nginx

# Asegurar permisos de carpetas críticas de Laravel
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

echo ">>> INICIANDO PHP-FPM..."
# Iniciamos PHP-FPM (escuchará en puerto 9000 por defecto de la imagen)
php-fpm -D

sleep 3

if [ ! -f /var/www/.env ]; then
    echo ".env file not found, copying from .env.example..."
    cp /var/www/.env.example /var/www/.env
    php artisan key:generate
fi

if [ "$APP_ENV" = "production" ]; then
    echo "⚡ Optimizing Laravel..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "🌐 Verificando configuración de Nginx..."
nginx -t

echo "🌐 Starting Nginx..."
nginx -g "daemon off;"