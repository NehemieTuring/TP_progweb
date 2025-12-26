# 🚀 Démarrage Rapide - Swagger API Documentation

## ⚡ Option 1 : Démarrage Ultra-Rapide (Nouveau! ✨)

**Tout se lance automatiquement avec une seule commande !**

```powershell
# Dans PowerShell, exécutez :
cd d:\MAGIE\progweb\TP_Livraison\backend
.\start.ps1
```

Ce script va **TOUT** faire automatiquement :
1. ✅ Vérifier Docker
2. ✅ Construire l'image Docker
3. ✅ Démarrer MySQL et attendre qu'il soit prêt
4. ✅ Installer les dépendances Composer
5. ✅ Générer la clé Laravel
6. ✅ Exécuter les migrations
7. ✅ Exécuter les seeders
8. ✅ Générer la documentation Swagger
9. ✅ Démarrer l'API

**Temps total : ~1-2 minutes au premier démarrage**

---

## ⚡ Option 2 : Docker Compose Direct

Si vous préférez utiliser Docker Compose directement :

```powershell
cd d:\MAGIE\progweb\TP_Livraison\backend
docker-compose up -d --build
```

**C'est tout !** Le reste se fait automatiquement grâce au script `docker-entrypoint.sh`

Attendez environ 30 secondes pour l'initialisation complète, puis accédez à Swagger.

```powershell
# 1. Démarrer Docker Desktop (manuellement)

# 2. Démarrer les conteneurs
cd d:\MAGIE\progweb\TP_Livraison\backend
docker-compose up -d

# 3. Générer la documentation
docker-compose exec app php artisan l5-swagger:generate

# 4. Ouvrir dans le navigateur
start http://localhost:8001/api/documentation
```

---

## 📊 URLs d'Accès

| Service | URL | Description |
|---------|-----|-------------|
| **Swagger UI** | http://localhost:8001/api/documentation | Interface interactive Swagger |
| **API JSON** | http://localhost:8001/docs/api-docs.json | Définition OpenAPI JSON |
| **API Base** | http://localhost:8001/api | Point d'entrée de l'API |
| **Health Check** | http://localhost:8001/api/health | État de l'API |
| **PhpMyAdmin** | http://localhost:8080 | Gestion de la base de données |

---

## 🧪 Tester un Endpoint

1. Ouvrez http://localhost:8001/api/documentation
2. Cliquez sur **Livreurs** → **POST /livreurs/login**
3. Cliquez sur **Try it out**
4. Entrez :
   ```json
   {
     "email": "test@example.com",
     "password": "password"
   }
   ```
5. Cliquez sur **Execute**

---

## 📝 Commandes Utiles

### Avec le script PowerShell

```powershell
.\manage-swagger.ps1 setup       # Configuration complète
.\manage-swagger.ps1 open        # Ouvrir Swagger
.\manage-swagger.ps1 generate    # Régénérer la doc
.\manage-swagger.ps1 status      # État des conteneurs
.\manage-swagger.ps1 logs        # Voir les logs
.\manage-swagger.ps1 stop        # Arrêter Docker
.\manage-swagger.ps1 help        # Aide
```

### Commandes Docker directes

```powershell
# Démarrer
docker-compose up -d

# Arrêter
docker-compose down

# Voir les logs
docker-compose logs -f

# Régénérer Swagger
docker-compose exec app php artisan l5-swagger:generate

# Nettoyer les caches
docker-compose exec app php artisan cache:clear
```

---

## ❗ Problèmes Courants

### Docker Desktop n'est pas démarré
**Solution** : Lancez Docker Desktop manuellement, puis réessayez.

### Port 8001 déjà utilisé
**Solution** : 
1. Changez le port dans `docker-compose.yml` (ligne 34)
2. Ou arrêtez l'application qui utilise le port 8001

### Documentation vide
**Solution** :
```powershell
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan l5-swagger:generate
```

---

## 📚 Documentation Complète

Pour plus de détails, consultez :
- **SWAGGER_SETUP.md** - Configuration complète
- **GUIDE_SWAGGER.md** - Guide détaillé d'utilisation
- **GUIDE_DEPLOIEMENT.md** - Guide de déploiement

---

**✨ C'est tout ! Swagger est prêt à l'emploi ! 🎉**
