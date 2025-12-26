# 🎯 Démarrage Automatique - Delivery API

## ✨ Nouveau Système de Démarrage

Le backend a été configuré pour se lancer **entièrement automatiquement** avec une seule commande Docker Compose !

---

## 🚀 Comment ça marche ?

### Avant (Ancien système)
```powershell
docker-compose up -d
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate
docker-compose exec app php artisan l5-swagger:generate
# ... et plusieurs autres commandes
```

### Maintenant (Nouveau système) ✨
```powershell
docker-compose up -d --build
# C'EST TOUT ! 🎉
```

---

## 📋 Que fait le système automatiquement ?

Lorsque vous lancez `docker-compose up -d --build`, le système :

### 1. 🏗️ Construction de l'image Docker
- Installe PHP 8.2-FPM
- Installe toutes les extensions PHP nécessaires
- Installe Composer
- Configure les permissions

### 2. ⏳ Attente de MySQL
- Vérifie que la base de données est prête
- Attend automatiquement si MySQL n'est pas encore démarré
- Effectue des vérifications toutes les 2 secondes

### 3. 📦 Installation des dépendances
- Exécute `composer install` si nécessaire
- Optimise l'autoloader
- Cache les configurations

### 4. 🔑 Configuration Laravel
- Génère la clé d'application (`APP_KEY`) si absente
- Crée le lien symbolique pour le storage
- Configure les permissions sur les dossiers

### 5. 🗄️ Base de données
- Exécute les migrations automatiquement
- Lance les seeders si la base est vide
- Crée toutes les tables nécessaires

### 6. 🧹 Nettoyage
- Vide tous les caches Laravel
- Nettoie les routes, configs, vues

### 7. 📚 Documentation Swagger
- Génère automatiquement la documentation OpenAPI
- Crée le fichier `api-docs.json`
- Rend Swagger UI immédiatement accessible

### 8. 🎯 Démarrage de l'API
- Lance PHP-FPM
- Affiche les URLs disponibles dans les logs

---

## 🛠️ Fichiers impliqués

### 1. `docker-entrypoint.sh`
Script Bash qui s'exécute au démarrage du conteneur. Il contient toute la logique d'initialisation.

```bash
#!/bin/bash
# - Attend MySQL
# - Installe les dépendances
# - Configure Laravel
# - Exécute migrations
# - Génère Swagger
# - Démarre PHP-FPM
```

### 2. `Dockerfile` (modifié)
- Ajout de `default-mysql-client` pour communiquer avec MySQL
- Copie du script `docker-entrypoint.sh`
- Configuration de l'ENTRYPOINT pour exécuter le script
- Création des dossiers nécessaires avec bonnes permissions

### 3. `docker-compose.yml` (amélioré)
- Ajout d'un healthcheck pour MySQL
- Configuration pour que `app` attende que `db` soit prêt

### 4. `.dockerignore` (nouveau)
- Optimise la construction en excluant les fichiers inutiles
- Réduit la taille de l'image Docker

---

## 🎬 Scripts de démarrage disponibles

### Option 1 : Script PowerShell interactif (Recommandé)

```powershell
.\start.ps1
```

**Avantages :**
- ✅ Interface colorée et conviviale
- ✅ Vérifications automatiques
- ✅ Affichage des URLs
- ✅ Propose d'ouvrir Swagger UI
- ✅ Gère les erreurs

### Option 2 : Docker Compose direct

```powershell
docker-compose up -d --build
```

**Avantages :**
- ✅ Commande standard Docker
- ✅ Pas de script intermédiaire
- ✅ Fonctionne partout

---

## 📊 Logs de démarrage

Pour voir tout ce qui se passe en temps réel :

```powershell
docker-compose logs -f app
```

Vous verrez quelque chose comme :

```
==========================================
🚀 Démarrage de Delivery API...
==========================================
⏳ Attente de la base de données MySQL...
✅ MySQL est prêt!
📦 Installation des dépendances Composer...
✅ Dépendances installées!
🔑 Génération de la clé d'application...
✅ Clé générée!
🔗 Création du lien symbolique storage...
✅ Lien créé!
🔒 Configuration des permissions...
✅ Permissions configurées!
🗄️  Vérification et exécution des migrations...
✅ Migrations exécutées!
🌱 Base de données vide - Exécution des seeders...
✅ Seeders exécutés!
🧹 Nettoyage des caches...
✅ Caches nettoyés!
📚 Génération de la documentation Swagger...
✅ Documentation Swagger générée!

==========================================
✨ Delivery API est prêt! ✨
==========================================

📊 Services disponibles:
   • Swagger UI:   http://localhost:8001/api/documentation
   • API Base:     http://localhost:8001/api
   • Health Check: http://localhost:8001/api/health
   • PhpMyAdmin:   http://localhost:8080

==========================================
🎯 Démarrage de PHP-FPM...
==========================================
```

---

## ⏱️ Temps de démarrage

- **Premier démarrage** : ~1-2 minutes (construction de l'image)
- **Démarrages suivants** : ~30 secondes (image déjà construite)
- **Redémarrage** : ~10 secondes

---

## 🔄 Commandes utiles

### Démarrer
```powershell
docker-compose up -d
```

### Arrêter
```powershell
docker-compose down
```

### Redémarrer
```powershell
docker-compose restart app
```

### Voir les logs
```powershell
docker-compose logs -f app
```

### Reconstruire (si modifications du Dockerfile)
```powershell
docker-compose up -d --build
```

### État des conteneurs
```powershell
docker-compose ps
```

### Accéder au conteneur
```powershell
docker-compose exec app bash
```

---

## 🐛 Dépannage

### Le démarrage échoue
```powershell
# Voir les logs détaillés
docker-compose logs app

# Reconstruire proprement
docker-compose down
docker-compose up -d --build
```

### MySQL n'est pas prêt
Le script attend automatiquement jusqu'à 20 secondes. Si ça échoue :
```powershell
# Vérifier l'état de MySQL
docker-compose logs db

# Redémarrer MySQL
docker-compose restart db
```

### Problème de permissions
```powershell
# Reconstruire l'image
docker-compose down
docker-compose up -d --build --force-recreate
```

### Swagger ne se génère pas
```powershell
# Générer manuellement
docker-compose exec app php artisan l5-swagger:generate
```

---

## ✅ Avantages du nouveau système

### Pour les développeurs
- ✅ **Zéro configuration manuelle**
- ✅ **Démarrage en une commande**
- ✅ **Reproductible à 100%**
- ✅ **Onboarding rapide pour nouveaux devs**

### Pour la production
- ✅ **Migrations automatiques**
- ✅ **Healthchecks pour orchestration**
- ✅ **Logs structurés**
- ✅ **Idempotent (peut redémarrer sans problème)**

### Pour le testing
- ✅ **Environnement propre à chaque fois**
- ✅ **Base de données automatiquement remplie**
- ✅ **Swagger toujours à jour**

---

## 📝 Variables d'environnement

Le fichier `.env` est utilisé automatiquement. Principales variables :

```env
# Application
APP_NAME="Delivery API"
APP_ENV=local
APP_DEBUG=true

# Database (utilisé par le script)
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=delivery_db
DB_USERNAME=delivery_user
DB_PASSWORD=delivery_password

# Swagger (génération automatique)
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://localhost:8001/api
```

---

## 🎯 Résumé

**Avant :** 8-10 commandes manuelles  
**Maintenant :** 1 seule commande

```powershell
docker-compose up -d --build
```

**Tout le reste est automatique ! 🎉**

---

## 📞 Support

- **Documentation** : Voir `README.md`
- **Démarrage rapide** : Voir `QUICK_START_SWAGGER.md`
- **Configuration Swagger** : Voir `SWAGGER_SETUP.md`

---

**✨ Développé pour une expérience de développement optimale ! 🚀**
