#!/bin/bash

# Installation des dépendances Composer
echo "📦 Installation des dépendances Composer..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# Génération de la clé d'application si nécessaire
if [ ! -f .env ]; then
    echo "📝 Copie du fichier .env..."
    cp .env.example .env
    php artisan key:generate
fi

# Attendre que MySQL soit prêt
echo "⏳ Attente de MySQL..."
until php artisan migrate:status 2>/dev/null; do
    echo "MySQL n'est pas encore prêt - attente..."
    sleep 2
done

# Exécution des migrations
echo "🔄 Exécution des migrations..."
php artisan migrate --force

# Exécution des seeders
echo "🌱 Exécution des seeders..."
php artisan db:seed --force

# Optimisation du cache
echo "⚡ Optimisation..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
echo "🔐 Configuration des permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "✅ Application prête!"

# Démarrage de PHP-FPM
php-fpm
