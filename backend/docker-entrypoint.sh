#!/bin/bash

set -e

echo "=========================================="
echo "🚀 Démarrage de Delivery API..."
echo "=========================================="

# Attendre que MySQL soit prêt
echo "⏳ Attente de la base de données MySQL..."
until php artisan db:show --database=mysql 2>/dev/null; do
    echo "   ⏳ MySQL n'est pas encore prêt - attente 2 secondes..."
    sleep 2
done
echo "✅ MySQL est prêt!"

# Installer les dépendances si vendor n'existe pas
if [ ! -d "vendor" ]; then
    echo "📦 Installation des dépendances Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
    echo "✅ Dépendances installées!"
else
    echo "✅ Dépendances déjà installées!"
fi

# Générer la clé d'application si elle n'existe pas
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then
    echo "🔑 Génération de la clé d'application..."
    php artisan key:generate --force
    echo "✅ Clé générée!"
else
    echo "✅ Clé d'application déjà configurée!"
fi

# Créer le lien symbolique pour le storage
echo "🔗 Création du lien symbolique storage..."
php artisan storage:link 2>/dev/null || echo "✅ Lien déjà existant!"

# Donner les permissions au dossier storage et bootstrap/cache
echo "🔒 Configuration des permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
echo "✅ Permissions configurées!"

# Exécuter les migrations
echo "🗄️  Vérification et exécution des migrations..."
php artisan migrate:fresh --force
echo "✅ Migrations exécutées (base réinitialisée)!"

# Exécuter TOUJOURS les seeders pour avoir 20 données par table
echo "🌱 Remplissage de la base de données avec 20 données par table..."
php artisan db:seed --force
echo "✅ Seeders exécutés - Base remplie avec succès!"

# Nettoyer les caches
echo "🧹 Nettoyage des caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo "✅ Caches nettoyés!"

# Générer la documentation Swagger
echo "📚 Génération de la documentation Swagger..."
php artisan l5-swagger:generate
echo "✅ Documentation Swagger générée!"

# Afficher les informations de démarrage
echo ""
echo "=========================================="
echo "✨ Delivery API est prêt! ✨"
echo "=========================================="
echo ""
echo "📊 Services disponibles:"
echo "   • Swagger UI:   http://localhost:8001/api/documentation"
echo "   • API Base:     http://localhost:8001/api"
echo "   • Health Check: http://localhost:8001/api/health"
echo "   • PhpMyAdmin:   http://localhost:8080"
echo ""
echo "=========================================="
echo "🎯 Démarrage de PHP-FPM..."
echo "=========================================="

# Démarrer PHP-FPM
exec php-fpm
