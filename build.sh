#!/usr/bin/env bash
# Script de build pour Render.com (MySQL externe)
set -e

echo "=== Installation des dependances Composer ==="
composer install --no-dev --optimize-autoloader --no-interaction

echo "=== Generation de la cle APP_KEY ==="
php artisan key:generate --force

echo "=== Optimisation configuration ==="
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=== Migration de la base de donnees ==="
php artisan migrate --force

echo "=== Seeder (Super Admin + Admin + Parametres) ==="
php artisan db:seed --force

echo "=== Lien stockage public ==="
php artisan storage:link || true

echo "=== Build termine avec succes ! ==="
