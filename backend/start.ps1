# Script de démarrage automatique - Delivery API
# Usage: .\start.ps1

$BackendPath = "d:\MAGIE\progweb\TP_Livraison\backend"

Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║       🚀 Delivery API - Démarrage Automatique 🚀          ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Vérifier Docker
Write-Host "🔍 Vérification de Docker..." -ForegroundColor Yellow
try {
    $dockerVersion = docker --version 2>&1
    if ($dockerVersion -match "Docker version") {
        Write-Host "   ✅ Docker est installé: $dockerVersion" -ForegroundColor Green
    } else {
        throw "Docker non trouvé"
    }
} catch {
    Write-Host "   ❌ Docker n'est pas installé ou pas dans PATH" -ForegroundColor Red
    Write-Host "   📥 Installez Docker Desktop: https://www.docker.com/products/docker-desktop" -ForegroundColor Yellow
    exit 1
}

# Vérifier si Docker Desktop est démarré
Write-Host ""
Write-Host "🔍 Vérification de Docker Desktop..." -ForegroundColor Yellow
try {
    docker ps 2>&1 | Out-Null
    if ($LASTEXITCODE -eq 0) {
        Write-Host "   ✅ Docker Desktop est démarré" -ForegroundColor Green
    } else {
        throw "Docker Desktop non démarré"
    }
} catch {
    Write-Host "   ❌ Docker Desktop n'est pas démarré!" -ForegroundColor Red
    Write-Host "   🔄 Veuillez démarrer Docker Desktop et réessayer." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "   Appuyez sur une touche une fois Docker Desktop démarré..." -ForegroundColor Gray
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    Write-Host ""
}

# Naviguer vers le backend
Write-Host ""
Write-Host "📂 Navigation vers: $BackendPath" -ForegroundColor Yellow
Set-Location $BackendPath

# Arrêter les anciens conteneurs si nécessaire
Write-Host ""
Write-Host "🧹 Nettoyage des anciens conteneurs..." -ForegroundColor Yellow
docker-compose down 2>&1 | Out-Null
Write-Host "   ✅ Nettoyé!" -ForegroundColor Green

# Démarrer les conteneurs
Write-Host ""
Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║       🐳 Démarrage des conteneurs Docker...               ║" -ForegroundColor Green
Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""
Write-Host "📋 Ce processus va automatiquement:" -ForegroundColor Cyan
Write-Host "   1. ✅ Construire l'image Docker" -ForegroundColor Gray
Write-Host "   2. ✅ Démarrer MySQL et attendre qu'il soit prêt" -ForegroundColor Gray
Write-Host "   3. ✅ Installer les dépendances Composer" -ForegroundColor Gray
Write-Host "   4. ✅ Générer la clé d'application Laravel" -ForegroundColor Gray
Write-Host "   5. ✅ Exécuter les migrations" -ForegroundColor Gray
Write-Host "   6. ✅ Exécuter les seeders (si nécessaire)" -ForegroundColor Gray
Write-Host "   7. ✅ Générer la documentation Swagger" -ForegroundColor Gray
Write-Host "   8. ✅ Démarrer l'API" -ForegroundColor Gray
Write-Host ""
Write-Host "⏳ Cela peut prendre 1-2 minutes au premier démarrage..." -ForegroundColor Yellow
Write-Host ""

# Lancer docker-compose
docker-compose up -d --build

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Green
    Write-Host "║       ✨ Démarrage en cours... ✨                          ║" -ForegroundColor Green
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Green
    Write-Host ""
    Write-Host "⏳ Attente de l'initialisation complète (30 secondes)..." -ForegroundColor Yellow
    
    # Attendre l'initialisation
    Start-Sleep -Seconds 30
    
    # Vérifier les logs
    Write-Host ""
    Write-Host "📋 Vérification des logs..." -ForegroundColor Yellow
    Write-Host ""
    docker-compose logs app | Select-Object -Last 20
    
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Green
    Write-Host "║       🎉 Delivery API est maintenant en ligne! 🎉         ║" -ForegroundColor Green
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Green
    Write-Host ""
    Write-Host "📊 Services disponibles:" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "   🌐 Swagger UI:   " -NoNewline -ForegroundColor Yellow
    Write-Host "http://localhost:8001/api/documentation" -ForegroundColor Green
    Write-Host "   📡 API Base:     " -NoNewline -ForegroundColor Yellow
    Write-Host "http://localhost:8001/api" -ForegroundColor Green
    Write-Host "   ❤️  Health Check: " -NoNewline -ForegroundColor Yellow
    Write-Host "http://localhost:8001/api/health" -ForegroundColor Green
    Write-Host "   🗄️  PhpMyAdmin:  " -NoNewline -ForegroundColor Yellow
    Write-Host "http://localhost:8080" -ForegroundColor Green
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
    Write-Host "║       Commandes utiles                                     ║" -ForegroundColor Cyan
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "   Voir les logs en temps réel:" -ForegroundColor Yellow
    Write-Host "   docker-compose logs -f app" -ForegroundColor Gray
    Write-Host ""
    Write-Host "   Arrêter l'API:" -ForegroundColor Yellow
    Write-Host "   docker-compose down" -ForegroundColor Gray
    Write-Host ""
    Write-Host "   Redémarrer l'API:" -ForegroundColor Yellow
    Write-Host "   docker-compose restart app" -ForegroundColor Gray
    Write-Host ""
    Write-Host "   État des conteneurs:" -ForegroundColor Yellow
    Write-Host "   docker-compose ps" -ForegroundColor Gray
    Write-Host ""
    
    # Demander si l'utilisateur veut ouvrir Swagger
    Write-Host "🌐 Voulez-vous ouvrir Swagger UI dans le navigateur? (O/N): " -NoNewline -ForegroundColor Cyan
    $response = Read-Host
    
    if ($response -eq "O" -or $response -eq "o" -or $response -eq "Y" -or $response -eq "y") {
        Write-Host "   🚀 Ouverture de Swagger UI..." -ForegroundColor Green
        Start-Process "http://localhost:8001/api/documentation"
    }
    
    Write-Host ""
    Write-Host "✨ Prêt à utiliser! ✨" -ForegroundColor Green
    Write-Host ""
    
} else {
    Write-Host ""
    Write-Host "❌ Erreur lors du démarrage des conteneurs" -ForegroundColor Red
    Write-Host ""
    Write-Host "📋 Logs d'erreur:" -ForegroundColor Yellow
    docker-compose logs app
    Write-Host ""
    exit 1
}
