# Script PowerShell pour gérer Swagger
# Usage: .\manage-swagger.ps1 [commande]

param(
    [Parameter(Position=0)]
    [string]$Command = "help"
)

$BackendPath = "d:\MAGIE\progweb\TP_Livraison\backend"

function Show-Help {
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
    Write-Host "║       Gestionnaire Swagger - Delivery API                 ║" -ForegroundColor Cyan
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Commandes disponibles:" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "  setup          " -ForegroundColor Green -NoNewline
    Write-Host "   - Démarrer Docker et générer la documentation"
    Write-Host "  start          " -ForegroundColor Green -NoNewline
    Write-Host "   - Démarrer uniquement Docker"
    Write-Host "  generate       " -ForegroundColor Green -NoNewline
    Write-Host "   - Régénérer la documentation Swagger"
    Write-Host "  open           " -ForegroundColor Green -NoNewline
    Write-Host "   - Ouvrir Swagger dans le navigateur"
    Write-Host "  stop           " -ForegroundColor Green -NoNewline
    Write-Host "   - Arrêter Docker"
    Write-Host "  logs           " -ForegroundColor Green -NoNewline
    Write-Host "   - Afficher les logs Docker"
    Write-Host "  status         " -ForegroundColor Green -NoNewline
    Write-Host "   - Vérifier l'état des conteneurs"
    Write-Host "  clean          " -ForegroundColor Green -NoNewline
    Write-Host "   - Nettoyer les caches Laravel"
    Write-Host "  help           " -ForegroundColor Green -NoNewline
    Write-Host "   - Afficher cette aide"
    Write-Host ""
    Write-Host "Exemples:" -ForegroundColor Yellow
    Write-Host "  .\manage-swagger.ps1 setup    " -ForegroundColor Gray
    Write-Host "  .\manage-swagger.ps1 generate " -ForegroundColor Gray
    Write-Host "  .\manage-swagger.ps1 open     " -ForegroundColor Gray
    Write-Host ""
}

function Start-DockerContainers {
    Write-Host "🐳 Démarrage des conteneurs Docker..." -ForegroundColor Cyan
    Set-Location $BackendPath
    
    try {
        docker-compose up -d
        if ($LASTEXITCODE -eq 0) {
            Write-Host "✅ Conteneurs démarrés avec succès!" -ForegroundColor Green
            Start-Sleep -Seconds 3
            return $true
        } else {
            Write-Host "❌ Erreur lors du démarrage des conteneurs" -ForegroundColor Red
            return $false
        }
    } catch {
        Write-Host "❌ Docker Desktop n'est pas démarré!" -ForegroundColor Red
        Write-Host "   Veuillez démarrer Docker Desktop et réessayer." -ForegroundColor Yellow
        return $false
    }
}

function Stop-DockerContainers {
    Write-Host "🛑 Arrêt des conteneurs Docker..." -ForegroundColor Cyan
    Set-Location $BackendPath
    docker-compose down
    Write-Host "✅ Conteneurs arrêtés!" -ForegroundColor Green
}

function Generate-SwaggerDocs {
    Write-Host "📚 Génération de la documentation Swagger..." -ForegroundColor Cyan
    Set-Location $BackendPath
    
    try {
        docker-compose exec -T app php artisan l5-swagger:generate
        if ($LASTEXITCODE -eq 0) {
            Write-Host "✅ Documentation générée avec succès!" -ForegroundColor Green
            return $true
        } else {
            Write-Host "❌ Erreur lors de la génération" -ForegroundColor Red
            return $false
        }
    } catch {
        Write-Host "❌ Erreur: Les conteneurs ne sont pas démarrés" -ForegroundColor Red
        Write-Host "   Exécutez d'abord: .\manage-swagger.ps1 start" -ForegroundColor Yellow
        return $false
    }
}

function Open-SwaggerUI {
    $url = "http://localhost:8001/api/documentation"
    Write-Host "🌐 Ouverture de Swagger UI dans le navigateur..." -ForegroundColor Cyan
    Write-Host "   URL: $url" -ForegroundColor Gray
    Start-Process $url
}

function Show-DockerStatus {
    Write-Host "📊 État des conteneurs Docker:" -ForegroundColor Cyan
    Set-Location $BackendPath
    docker-compose ps
}

function Show-DockerLogs {
    Write-Host "📋 Logs des conteneurs (Ctrl+C pour quitter):" -ForegroundColor Cyan
    Set-Location $BackendPath
    docker-compose logs -f
}

function Clean-Caches {
    Write-Host "🧹 Nettoyage des caches Laravel..." -ForegroundColor Cyan
    Set-Location $BackendPath
    
    docker-compose exec -T app php artisan cache:clear
    docker-compose exec -T app php artisan config:clear
    docker-compose exec -T app php artisan route:clear
    docker-compose exec -T app php artisan view:clear
    
    Write-Host "✅ Caches nettoyés!" -ForegroundColor Green
}

function Complete-Setup {
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
    Write-Host "║       Configuration Complète de Swagger                   ║" -ForegroundColor Cyan
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
    Write-Host ""
    
    # Étape 1: Vérifier Docker
    Write-Host "📋 Étape 1/4: Vérification de Docker..." -ForegroundColor Yellow
    try {
        docker --version | Out-Null
        Write-Host "   ✅ Docker est installé" -ForegroundColor Green
    } catch {
        Write-Host "   ❌ Docker n'est pas installé ou pas dans PATH" -ForegroundColor Red
        return
    }
    
    # Étape 2: Démarrer les conteneurs
    Write-Host ""
    Write-Host "📋 Étape 2/4: Démarrage des conteneurs..." -ForegroundColor Yellow
    if (-not (Start-DockerContainers)) {
        return
    }
    
    # Étape 3: Attendre que les services soient prêts
    Write-Host ""
    Write-Host "📋 Étape 3/4: Attente du démarrage des services (10s)..." -ForegroundColor Yellow
    Start-Sleep -Seconds 10
    
    # Étape 4: Générer la documentation
    Write-Host ""
    Write-Host "📋 Étape 4/4: Génération de la documentation Swagger..." -ForegroundColor Yellow
    if (-not (Generate-SwaggerDocs)) {
        return
    }
    
    # Résumé
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Green
    Write-Host "║       ✅ Configuration Terminée avec Succès! ✅            ║" -ForegroundColor Green
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Green
    Write-Host ""
    Write-Host "📊 URLs disponibles:" -ForegroundColor Yellow
    Write-Host "   • Swagger UI:   http://localhost:8001/api/documentation" -ForegroundColor Cyan
    Write-Host "   • API Base:     http://localhost:8001/api" -ForegroundColor Cyan
    Write-Host "   • PhpMyAdmin:   http://localhost:8080" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "🚀 Prêt à utiliser! Pour ouvrir Swagger:" -ForegroundColor Yellow
    Write-Host "   .\manage-swagger.ps1 open" -ForegroundColor Gray
    Write-Host ""
}

# Exécution de la commande
switch ($Command.ToLower()) {
    "setup" {
        Complete-Setup
    }
    "start" {
        Start-DockerContainers
    }
    "stop" {
        Stop-DockerContainers
    }
    "generate" {
        Generate-SwaggerDocs
    }
    "open" {
        Open-SwaggerUI
    }
    "status" {
        Show-DockerStatus
    }
    "logs" {
        Show-DockerLogs
    }
    "clean" {
        Clean-Caches
    }
    "help" {
        Show-Help
    }
    default {
        Write-Host "❌ Commande inconnue: $Command" -ForegroundColor Red
        Write-Host ""
        Show-Help
    }
}
