#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Adapter Apache au port fourni par Render
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Garantir une APP_KEY valide de 32 octets (AES-256-CBC) même si Render génère une chaîne brute
if [[ -z "${APP_KEY}" || "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY") ?: "chicory-computer-services-key", true));')"
fi

# Nettoyer d'éventuels espaces copiés dans les identifiants DB
export DB_HOST="$(printf '%s' "${DB_HOST}" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')"
export DB_DATABASE="$(printf '%s' "${DB_DATABASE}" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')"
export DB_USERNAME="$(printf '%s' "${DB_USERNAME}" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')"
export DB_PASSWORD="$(printf '%s' "${DB_PASSWORD}" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')"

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

# S'assurer que Apache (www-data) peut écrire dans storage et bootstrap/cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

exec apache2-foreground
