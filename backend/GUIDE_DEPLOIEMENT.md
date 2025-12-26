# 🚀 Guide de Déploiement - Delivery API

## 📋 Description du Projet

**Delivery API** est une API REST Laravel 10 pour la gestion des livreurs et des livraisons. Elle inclut :

- Gestion des **livreurs** (CRUD + géolocalisation)
- Gestion des **commandes** (CRUD + statuts)
- Gestion des **livraisons** (CRUD + tracking)
- **Assignation** automatique des livreurs
- **Géolocalisation** en temps réel
- **Preuves de livraison** (photos, signatures, QR codes)

---

## 🛠️ Stack Technique

| Technologie | Version | Description |
|-------------|---------|-------------|
| **PHP** | 8.2+ | Langage backend |
| **Laravel** | 10.x | Framework PHP |
| **MySQL** | 8.0 | Base de données |
| **Nginx** | Alpine | Serveur web |
| **Docker** | 20.x+ | Conteneurisation |
| **Sanctum** | 3.x | Authentification API |
| **L5-Swagger** | 8.x | Documentation API |

---

## 📁 Structure du Projet

```
delivery-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── LivreurController.php
│   │   │   ├── LivraisonController.php
│   │   │   ├── CommandeController.php
│   │   │   ├── AssignationController.php
│   │   │   ├── GeolocationController.php
│   │   │   └── DeliveryProofController.php
│   │   └── Middleware/
│   └── Models/
│       ├── Livreur.php
│       ├── Commande.php
│       ├── Livraison.php
│       └── DeliveryProof.php
├── database/
│   └── migrations/
│       ├── create_livreurs_table.php
│       ├── create_commandes_table.php
│       ├── create_livraisons_table.php
│       └── create_delivery_proofs_table.php
├── routes/
│   └── api.php
├── docker/
│   └── nginx/conf.d/
├── docker-compose.yml
├── Dockerfile
├── .env.example
└── composer.json
```

---

## 🐳 Déploiement avec Docker (Recommandé)

### Prérequis

- **Docker Desktop** installé ([download](https://www.docker.com/products/docker-desktop/))
- **Docker Compose** (inclus avec Docker Desktop)
- **Git** (optionnel)

### ✨ Déploiement Automatique en 1 Commande

**Tout se fait automatiquement !**

#### Option 1 : Script PowerShell (Recommandé)

```powershell
cd d:\MAGIE\progweb\TP_Livraison\backend
.\start.ps1
```

#### Option 2 : Docker Compose Direct

```powershell
cd d:\MAGIE\progweb\TP_Livraison\backend
docker-compose up -d --build
```

### 🎯 Ce qui se passe automatiquement

La commande `docker-compose up -d --build` lance un processus automatisé complet :

1. ✅ **Construction** de l'image PHP 8.2 avec Laravel
2. ✅ **Démarrage** du conteneur MySQL 8.0 avec healthcheck
3. ✅ **Démarrage** du conteneur Nginx (port 8001)
4. ✅ **Démarrage** de PhpMyAdmin (port 8080)
5. ✅ **Installation** automatique des dépendances Composer
6. ✅ **Génération** automatique de la clé Laravel
7. ✅ **Exécution** automatique des migrations (base réinitialisée)
8. ✅ **Remplissage** automatique de TOUTES les tables avec **20 données chacune** !
9. ✅ **Génération** automatique de la documentation Swagger
10. ✅ **Démarrage** de l'API

**Temps total : ~1-2 minutes au premier démarrage, ~30 secondes ensuite**

### 📊 Données Automatiquement Créées

Au démarrage, le système remplit automatiquement la base avec :

- **20 Livreurs** (avec coordonnées GPS, véhicules variés)
- **20 Commandes** (avec différents statuts)
- **20 Livraisons** (à différentes étapes)
- **20 Preuves de livraison** (photos, signatures, QR codes)

**Total : 80 enregistrements** créés automatiquement pour tester immédiatement l'API !

---

## 🌐 URLs d'Accès

Après le déploiement, l'application est automatiquement accessible sur :

| Service | URL | Description |
|---------|-----|-------------|
| **🌐 Swagger UI** | **`http://localhost:8001/api/documentation`** | **Documentation API Interactive** |
| **📡 API Base** | `http://localhost:8001/api` | Endpoint principal de l'API |
| **❤️ Health Check** | `http://localhost:8001/api/health` | Vérification de l'état de l'API |
| **🗄️ PhpMyAdmin** | `http://localhost:8080` | Interface de gestion MySQL |
| **📊 API JSON Spec** | `http://localhost:8001/docs/api-docs.json` | Spécification OpenAPI |

### 🎯 URL Principale à Retenir

**Swagger UI** : [http://localhost:8001/api/documentation](http://localhost:8001/api/documentation)

C'est ici que vous pouvez tester tous les endpoints de l'API de manière interactive !

---

## 🔌 Endpoints API

### Health Check
```
GET /api/health
```

### Livreurs
```
GET    /api/livreurs                  # Liste tous les livreurs
GET    /api/livreurs/{id}             # Détails d'un livreur
POST   /api/livreurs                  # Créer un livreur
PUT    /api/livreurs/{id}             # Modifier un livreur
DELETE /api/livreurs/{id}             # Supprimer un livreur
GET    /api/livreurs/disponibles      # Livreurs disponibles
POST   /api/livreurs/{id}/photo       # Upload photo livreur
```

### Commandes
```
GET    /api/commandes                 # Liste toutes les commandes
GET    /api/commandes/{id}            # Détails d'une commande
POST   /api/commandes                 # Créer une commande
PUT    /api/commandes/{id}            # Modifier une commande
DELETE /api/commandes/{id}            # Supprimer une commande
GET    /api/commandes/numero/{num}    # Rechercher par numéro
PATCH  /api/commandes/{id}/statut     # Mettre à jour statut
```

### Livraisons
```
GET    /api/livraisons                # Liste toutes les livraisons
GET    /api/livraisons/{id}           # Détails d'une livraison
POST   /api/livraisons                # Créer une livraison
PUT    /api/livraisons/{id}           # Modifier une livraison
DELETE /api/livraisons/{id}           # Supprimer une livraison
GET    /api/livraisons/en-cours       # Livraisons en cours
GET    /api/livraisons/livreur/{id}   # Livraisons d'un livreur
PATCH  /api/livraisons/{id}/statut    # Mettre à jour statut
```

### Assignation
```
POST   /api/assignation/commande/{cmdId}/livreur/{livId}  # Assigner
DELETE /api/assignation/commande/{cmdId}/livreur          # Désassigner
GET    /api/assignation/livreurs-disponibles              # Livreurs dispo
POST   /api/assignation/auto                              # Assignation auto
GET    /api/assignation/commandes-non-assignees           # Cmd non assignées
```

### Géolocalisation
```
PUT    /api/geolocation/livreur/{id}/position    # Mettre à jour position
GET    /api/geolocation/livreur/{id}/position    # Récupérer position
GET    /api/geolocation/livreurs/actifs          # Livreurs actifs
GET    /api/geolocation/livraison/{id}/tracking  # Suivre livraison
GET    /api/geolocation/livreurs/proximite       # Livreurs proches
POST   /api/geolocation/batch-update             # Mise à jour batch
```

### Preuves de Livraison
```
POST   /api/delivery-proof/photo                    # Upload photo
POST   /api/delivery-proof/signature                # Enregistrer signature
POST   /api/delivery-proof/qr-scan                  # Valider QR code
GET    /api/delivery-proof/livraison/{id}           # Preuves d'une livraison
DELETE /api/delivery-proof/{id}                     # Supprimer preuve
POST   /api/delivery-proof/livraison/{id}/complete  # Compléter livraison
POST   /api/delivery-proof/generate-qr/{cmdId}      # Générer QR code
```

---

## ⚙️ Configuration

### Variables d'Environnement (.env)

```env
# Application
APP_NAME="Delivery API"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://votre-domaine.com

# Base de données
DB_CONNECTION=mysql
DB_HOST=db              # Nom du conteneur Docker
DB_PORT=3306
DB_DATABASE=delivery_db
DB_USERNAME=delivery_user
DB_PASSWORD=delivery_password

# Swagger
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://localhost:8001/api
```

### Configuration Nginx (docker/nginx/conf.d/app.conf)

```nginx
server {
    listen 80;
    index index.php index.html;
    error_log  /var/log/nginx/error.log;
    access_log /var/log/nginx/access.log;
    root /var/www/public;

    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_split_path_info ^(.+\.php)(/.+)$;
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param PATH_INFO $fastcgi_path_info;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
        gzip_static on;
    }
}
```

---

## 💻 Déploiement Local (Sans Docker)

### Prérequis

- PHP 8.2+
- Composer 2.x
- MySQL 8.0
- Extensions PHP : pdo_mysql, mbstring, zip, exif, pcntl, gd

### Étapes

```bash
# 1. Aller dans le projet
cd d:\MAGIE\delivery-api

# 2. Copier le .env
copy .env.example .env

# 3. Configurer la base de données dans .env
# Modifier DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Installer les dépendances
composer install

# 5. Générer la clé
php artisan key:generate

# 6. Créer la base de données MySQL
# (Via MySQL Workbench ou phpMyAdmin)

# 7. Exécuter les migrations
php artisan migrate

# 8. Créer le lien de stockage
php artisan storage:link

# 9. Démarrer le serveur
php artisan serve --port=8000
```

L'API sera accessible sur `http://localhost:8000/api`

---

## 🔧 Commandes Utiles

### Docker

```bash
# Démarrer les conteneurs
docker-compose up -d

# Arrêter les conteneurs
docker-compose down

# Voir les logs
docker-compose logs -f app

# Accéder au conteneur PHP
docker-compose exec app bash

# Reconstruire les images
docker-compose up -d --build

# Voir l'état des conteneurs
docker-compose ps
```

### Laravel (dans le conteneur ou local)

```bash
# Migrations
php artisan migrate
php artisan migrate:fresh          # Réinitialiser la BDD
php artisan migrate:fresh --seed   # Avec données de test

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Vider les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Swagger
php artisan l5-swagger:generate

# Tests
php artisan test
```

---

## 🗄️ Base de Données

### Schema Principal

#### Table `livreurs`
```sql
- id (BIGINT, PK)
- nom (VARCHAR)
- prenom (VARCHAR)
- telephone (VARCHAR, unique)
- email (VARCHAR, unique)
- photo (VARCHAR, nullable)
- vehicule (ENUM: moto, velo, voiture, pied)
- statut (ENUM: disponible, occupe, hors_ligne)
- latitude (DECIMAL, nullable)
- longitude (DECIMAL, nullable)
- derniere_position_at (TIMESTAMP, nullable)
- created_at, updated_at
```

#### Table `commandes`
```sql
- id (BIGINT, PK)
- numero (VARCHAR, unique)
- client_nom (VARCHAR)
- client_telephone (VARCHAR)
- adresse_pickup (TEXT)
- adresse_livraison (TEXT)
- latitude_pickup/longitude_pickup (DECIMAL)
- latitude_livraison/longitude_livraison (DECIMAL)
- statut (ENUM: en_attente, assignee, en_cours, livree, annulee)
- montant (DECIMAL)
- notes (TEXT, nullable)
- livreur_id (FK, nullable)
- created_at, updated_at
```

#### Table `livraisons`
```sql
- id (BIGINT, PK)
- commande_id (FK)
- livreur_id (FK)
- statut (ENUM: assignee, prise_en_charge, en_route, livree, echouee)
- prise_en_charge_at (TIMESTAMP, nullable)
- livree_at (TIMESTAMP, nullable)
- notes (TEXT, nullable)
- created_at, updated_at
```

#### Table `delivery_proofs`
```sql
- id (BIGINT, PK)
- livraison_id (FK)
- type (ENUM: photo, signature, qr_code)
- file_path (VARCHAR, nullable)
- signature_data (TEXT, nullable)
- qr_data (VARCHAR, nullable)
- validated (BOOLEAN)
- validated_at (TIMESTAMP, nullable)
- created_at, updated_at
```

---

## 🔒 Sécurité

### Recommandations pour la Production

1. **Désactiver le debug** :
   ```env
   APP_DEBUG=false
   ```

2. **Activer HTTPS** :
   - Configurer SSL/TLS dans Nginx
   - Mettre à jour APP_URL avec https://

3. **Sécuriser les mots de passe** :
   - Changer les mots de passe par défaut
   - Utiliser des secrets forts

4. **Activer l'authentification** :
   - Décommenter les routes Sanctum dans `api.php`
   - Protéger les endpoints sensibles

5. **Configurer CORS** :
   - Éditer `config/cors.php` selon vos besoins

---

## 📊 Monitoring

### Health Check

```bash
curl http://localhost:8000/api/health
```

Réponse attendue :
```json
{
    "status": "ok",
    "message": "Delivery API is running",
    "timestamp": "2024-12-22T08:00:00+00:00"
}
```

### Logs

```bash
# Application logs
docker-compose logs -f app

# Nginx logs
docker-compose logs -f webserver

# Logs Laravel
tail -f storage/logs/laravel.log
```

---

## 🚨 Dépannage

### Problème : Erreur de connexion BDD

```bash
# Vérifier que MySQL est démarré
docker-compose ps

# Vérifier les variables d'environnement
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan config:cache
```

### Problème : Permission denied

```bash
# Donner les permissions sur storage et bootstrap/cache
docker-compose exec app chmod -R 777 storage bootstrap/cache
```

### Problème : Composer out of memory

```bash
# Augmenter la mémoire
COMPOSER_MEMORY_LIMIT=-1 composer install
```

### Problème : Port déjà utilisé

```bash
# Changer le port dans docker-compose.yml
ports:
  - "8001:80"  # Au lieu de 8000:80
```

---

## 📝 Checklist de Déploiement

### Pré-déploiement
- [ ] Docker installé et fonctionnel
- [ ] Fichier .env configuré
- [ ] Ports 8000, 8080, 3306 disponibles

### Déploiement
- [ ] `docker-compose up -d --build` exécuté
- [ ] `composer install` terminé
- [ ] `php artisan key:generate` exécuté
- [ ] `php artisan migrate` terminé
- [ ] `php artisan storage:link` créé

### Vérification
- [ ] `/api/health` répond correctement
- [ ] PhpMyAdmin accessible
- [ ] Tables créées en BDD
- [ ] Swagger documentation accessible

---

## 📞 Support

Pour toute question ou problème :

1. Vérifier les logs : `docker-compose logs -f`
2. Consulter la documentation Swagger
3. Vérifier la configuration .env

---

**Version** : 1.0  
**Date** : 22 décembre 2024  
**Auteur** : Équipe MAGIE
