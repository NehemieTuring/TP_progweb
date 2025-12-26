# Script de démarrage complet pour Delivery API
# Exécuter dans PowerShell : .\start-api.ps1

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  🚀 DELIVERY API - DÉMARRAGE" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Se placer dans le bon répertoire
Set-Location "d:\MAGIE\delivery-api"
Write-Host "📂 Répertoire : $(Get-Location)" -ForegroundColor Gray
Write-Host ""

# Vérifier si Docker est disponible
try {
    $dockerVersion = docker --version
    Write-Host "✅ Docker détecté : $dockerVersion" -ForegroundColor Green
} catch {
    Write-Host "❌ Docker n'est pas installé ou n'est pas dans le PATH" -ForegroundColor Red
    Write-Host "   Installez Docker Desktop : https://www.docker.com/products/docker-desktop/" -ForegroundColor Yellow
    exit 1
}

# Vérifier si le fichier .env existe
Write-Host ""
Write-Host "[1/7] Vérification du fichier .env..." -ForegroundColor Yellow
if (!(Test-Path ".env")) {
    Write-Host "  📋 Création du fichier .env depuis .env.example..." -ForegroundColor Gray
    Copy-Item ".env.example" ".env"
    Write-Host "  ✅ Fichier .env créé" -ForegroundColor Green
} else {
    Write-Host "  ✅ Fichier .env existe déjà" -ForegroundColor Green
}

# Arrêter les conteneurs existants
Write-Host ""
Write-Host "[2/7] Arrêt des conteneurs existants..." -ForegroundColor Yellow
docker-compose down 2>$null
Write-Host "  ✅ Conteneurs arrêtés" -ForegroundColor Green

# Construire et démarrer les conteneurs
Write-Host ""
Write-Host "[3/7] Construction et démarrage des conteneurs Docker..." -ForegroundColor Yellow
Write-Host "  ⏳ Cette étape peut prendre quelques minutes..." -ForegroundColor Gray
docker-compose up -d --build

# Attendre que la base de données soit prête
Write-Host ""
Write-Host "[4/7] Attente de la base de données (30 secondes)..." -ForegroundColor Yellow
Start-Sleep -Seconds 30
Write-Host "  ✅ Base de données prête" -ForegroundColor Green

# Installer les dépendances Composer
Write-Host ""
Write-Host "[5/7] Installation des dépendances Composer..." -ForegroundColor Yellow
docker-compose exec -T app composer install --no-interaction
Write-Host "  ✅ Dépendances installées" -ForegroundColor Green

# Générer la clé d'application
Write-Host ""
Write-Host "[6/7] Configuration de Laravel..." -ForegroundColor Yellow
docker-compose exec -T app php artisan key:generate
docker-compose exec -T app php artisan migrate --force
docker-compose exec -T app php artisan storage:link 2>$null
Write-Host "  ✅ Laravel configuré" -ForegroundColor Green

# Générer la documentation Swagger
Write-Host ""
Write-Host "[7/7] Génération de la documentation Swagger..." -ForegroundColor Yellow
docker-compose exec -T app php artisan l5-swagger:generate
Write-Host "  ✅ Documentation Swagger générée" -ForegroundColor Green

# Afficher les URLs
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  🎉 API PRÊTE !" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "📍 URLs d'accès :" -ForegroundColor White
Write-Host "   • API Base      : http://localhost:8000/api" -ForegroundColor Green
Write-Host "   • Swagger UI    : http://localhost:8000/api/documentation" -ForegroundColor Green
Write-Host "   • Health Check  : http://localhost:8000/api/health" -ForegroundColor Green
Write-Host "   • PhpMyAdmin    : http://localhost:8080" -ForegroundColor Green
Write-Host ""
Write-Host "🔐 Accès PhpMyAdmin :" -ForegroundColor White
Write-Host "   • Serveur   : db" -ForegroundColor Gray
Write-Host "   • Utilisateur: delivery_user" -ForegroundColor Gray
Write-Host "   • Mot de passe: delivery_password" -ForegroundColor Gray
Write-Host ""
Write-Host "📝 Commandes utiles :" -ForegroundColor White
Write-Host "   • Voir les logs    : docker-compose logs -f app" -ForegroundColor Gray
Write-Host "   • Arrêter l'API    : docker-compose down" -ForegroundColor Gray
Write-Host "   • Redémarrer       : docker-compose restart" -ForegroundColor Gray
Write-Host ""
Write-Host "Ouvrez votre navigateur et testez l'API sur Swagger ! 🎯" -ForegroundColor Cyan
Write-Host ""

# Ouvrir Swagger dans le navigateur par défaut
$openBrowser = Read-Host "Voulez-vous ouvrir Swagger dans votre navigateur ? (o/n)"
if ($openBrowser -eq "o" -or $openBrowser -eq "O" -or $openBrowser -eq "oui") {
    Start-Process "http://localhost:8000/api/documentation"
}
