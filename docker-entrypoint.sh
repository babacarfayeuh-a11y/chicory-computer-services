#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Adapter Apache au port fourni par Render
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Créer le lien storage si absent
php artisan storage:link || true

# Mettre en cache la config/routes/vues avec les variables d'environnement Render
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Exécuter les migrations et le seeder si DB_HOST est configuré
if [ -n "${DB_HOST}" ]; then
    php artisan migrate --force || true
    php artisan db:seed --force || true
fi

exec apache2-foreground
