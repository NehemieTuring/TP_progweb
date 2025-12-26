# 📦 Delivery API - Backend Laravel

API REST pour la gestion des livreurs, livraisons, commandes et preuves de livraison avec géolocalisation en temps réel.

---

## ✨ Fonctionnalités

- 🚴 **Gestion des Livreurs** : CRUD complet, authentification, gestion des photos
- 📦 **Gestion des Commandes** : Création, suivi, statuts
- 🚚 **Gestion des Livraisons** : Assignation, tracking, statuts
- 📍 **Géolocalisation** : Position en temps réel des livreurs
- 📸 **Preuves de Livraison** : Photos, signatures, QR codes
- 🔄 **Assignation Automatique** : Algorithme d'assignation intelligent
- 📚 **Documentation Swagger** : API interactive complète

---

## 🚀 Démarrage Rapide

### Prérequis

- Docker Desktop
- Windows PowerShell

### Démarrage Automatique ✨ (Nouveau!)

**Tout se lance avec UNE seule commande !**

#### Option 1 : Script PowerShell Interactif (Recommandé)

```powershell
# Démarrage complet automatisé
cd d:\MAGIE\progweb\TP_Livraison\backend
.\start.ps1
```

Ce script fait **TOUT** automatiquement :
- ✅ Vérifier Docker
- ✅ Construire l'image
- ✅ Démarrer MySQL
- ✅ Installer les dépendances
- ✅ Générer la clé Laravel
- ✅ Exécuter les migrations
- ✅ Exécuter les seeders
- ✅ Générer Swagger
- ✅ Démarrer l'API

**Temps : ~1-2 minutes au premier démarrage**

#### Option 2 : Docker Compose Direct

```powershell
cd d:\MAGIE\progweb\TP_Livraison\backend
docker-compose up -d --build
```

**C'est tout !** Grâce au script `docker-entrypoint.sh`, tout s'initialise automatiquement.

### Accès

Une fois démarré, accédez aux services :

| Service | URL | Description |
|---------|-----|-------------|
| **🌐 Swagger UI** | **http://localhost:8001/api/documentation** | Interface de test API |
| **📡 API Base** | http://localhost:8001/api | Endpoint principal |
| **❤️ Health Check** | http://localhost:8001/api/health | Vérification de l'état |
| **🗄️ PhpMyAdmin** | http://localhost:8080 | Gestion de la BDD |

### 📊 Données Automatiques

**Le système remplit automatiquement la base avec 20 données dans chaque table** :

- ✅ **20 Livreurs** (avec GPS, véhicules variés, mot de passe : `password123`)
- ✅ **20 Commandes** (numérotées CMD-2025-000001 à 000020)
- ✅ **20 Livraisons** (avec adresses à Yaoundé et Douala)
- ✅ **20 Preuves de livraison** (photos, signatures, QR codes)

**Total : 80 enregistrements** créés automatiquement pour tester l'API immédiatement !

**➡️ Pour plus de détails, voir [DATABASE_SEEDING_REPORT.md](DATABASE_SEEDING_REPORT.md)**

---

## 📚 Documentation

### Guides Disponibles

| Fichier | Description |
|---------|-------------|
| **[QUICK_START_SWAGGER.md](QUICK_START_SWAGGER.md)** | 🚀 Démarrage rapide Swagger |
| **[SWAGGER_SETUP.md](SWAGGER_SETUP.md)** | 📚 Configuration complète Swagger |
| **[GUIDE_SWAGGER.md](GUIDE_SWAGGER.md)** | 📖 Guide détaillé d'utilisation |
| **[GUIDE_DEPLOIEMENT.md](GUIDE_DEPLOIEMENT.md)** | 🚢 Guide de déploiement |

### Scripts PowerShell

```powershell
# Script de gestion Swagger
.\manage-swagger.ps1 [commande]

# Commandes disponibles :
#   setup      - Configuration complète
#   start      - Démarrer Docker
#   stop       - Arrêter Docker
#   generate   - Régénérer la documentation
#   open       - Ouvrir Swagger UI
#   status     - État des conteneurs
#   logs       - Logs Docker
#   clean      - Nettoyer les caches
#   help       - Afficher l'aide
```

---

## 🏗️ Architecture

### Technologies

- **Framework** : Laravel 10
- **PHP** : 8.2
- **Base de données** : MySQL 8.0
- **Serveur Web** : Nginx
- **Documentation** : L5-Swagger (OpenAPI 3.0)
- **Containerisation** : Docker + Docker Compose

### Structure du Projet

```
backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php           # Annotations Swagger principales
│   │       └── Api/
│   │           ├── LivreurController.php
│   │           ├── CommandeController.php
│   │           ├── LivraisonController.php
│   │           ├── AssignationController.php
│   │           ├── GeolocationController.php
│   │           └── DeliveryProofController.php
│   └── Models/
│       ├── Livreur.php
│       ├── Commande.php
│       ├── Livraison.php
│       └── DeliveryProof.php
├── config/
│   └── l5-swagger.php                   # Configuration Swagger
├── routes/
│   └── api.php                          # Routes API
├── storage/
│   └── api-docs/
│       └── api-docs.json                # Documentation générée
├── docker-compose.yml                   # Configuration Docker
├── Dockerfile                           # Image PHP 8.2
└── manage-swagger.ps1                   # Script de gestion
```

---

## 🔌 Endpoints API

### Livreurs

- `POST /api/livreurs/login` - Connexion
- `GET /api/livreurs` - Liste des livreurs
- `POST /api/livreurs` - Créer un livreur
- `GET /api/livreurs/{id}` - Détails d'un livreur
- `PUT /api/livreurs/{id}` - Modifier un livreur
- `DELETE /api/livreurs/{id}` - Supprimer un livreur
- `GET /api/livreurs/disponibles` - Livreurs disponibles
- `POST /api/livreurs/{id}/photo` - Upload photo

### Commandes

- `GET /api/commandes` - Liste des commandes
- `POST /api/commandes` - Créer une commande
- `GET /api/commandes/{id}` - Détails d'une commande
- `PUT /api/commandes/{id}` - Modifier une commande
- `DELETE /api/commandes/{id}` - Supprimer une commande
- `GET /api/commandes/numero/{numero}` - Recherche par numéro
- `PATCH /api/commandes/{id}/statut` - Changer le statut

### Livraisons

- `GET /api/livraisons` - Liste des livraisons
- `POST /api/livraisons` - Créer une livraison
- `GET /api/livraisons/{id}` - Détails d'une livraison
- `PUT /api/livraisons/{id}` - Modifier une livraison
- `DELETE /api/livraisons/{id}` - Supprimer une livraison
- `GET /api/livraisons/en-cours` - Livraisons en cours
- `GET /api/livraisons/livreur/{id}` - Par livreur
- `PATCH /api/livraisons/{id}/statut` - Changer le statut

### Assignation

- `POST /api/assignation/commande/{cmdId}/livreur/{livId}` - Assigner
- `DELETE /api/assignation/commande/{cmdId}/livreur` - Désassigner
- `GET /api/assignation/livreurs-disponibles` - Livreurs disponibles
- `POST /api/assignation/auto` - Auto-assignation
- `GET /api/assignation/commandes-non-assignees` - Non assignées

### Géolocalisation

- `PUT /api/geolocation/livreur/{id}/position` - MAJ position
- `GET /api/geolocation/livreur/{id}/position` - Position actuelle
- `GET /api/geolocation/livreurs/actifs` - Livreurs actifs
- `GET /api/geolocation/livraison/{id}/tracking` - Suivre livraison
- `GET /api/geolocation/livreurs/proximite` - Livreurs proches
- `POST /api/geolocation/batch-update` - MAJ batch

### Preuves de Livraison

- `POST /api/delivery-proof/photo` - Upload photo
- `POST /api/delivery-proof/signature` - Signature
- `POST /api/delivery-proof/qr-scan` - Scan QR
- `GET /api/delivery-proof/livraison/{id}` - Par livraison
- `DELETE /api/delivery-proof/{id}` - Supprimer
- `POST /api/delivery-proof/livraison/{id}/complete` - Compléter
- `POST /api/delivery-proof/generate-qr/{cmdId}` - Générer QR

**➡️ Documentation complète dans Swagger UI**

---

## 🔧 Configuration

### Variables d'Environnement (.env)

```env
APP_NAME="Delivery API"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=delivery_db
DB_USERNAME=delivery_user
DB_PASSWORD=delivery_password

L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://localhost:8001/api
```

### Docker Compose

Le projet utilise 4 services Docker :

1. **app** : Application Laravel PHP 8.2
2. **webserver** : Nginx (port 8001)
3. **db** : MySQL 8.0 (port 3306)
4. **phpmyadmin** : Interface admin BDD (port 8080)

---

## 🧪 Tests

### Tester avec Swagger UI

1. Ouvrez http://localhost:8001/api/documentation
2. Choisissez un endpoint
3. Cliquez sur **Try it out**
4. Remplissez les paramètres
5. Cliquez sur **Execute**

### Tester avec cURL

```bash
# Health check
curl http://localhost:8001/api/health

# Liste des livreurs
curl http://localhost:8001/api/livreurs

# Créer une commande
curl -X POST http://localhost:8001/api/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "client_nom": "Test User",
    "client_telephone": "+33612345678"
  }'
```

---

## 🔄 Gestion des Conteneurs

### Démarrer

```powershell
docker-compose up -d
```

### Arrêter

```powershell
docker-compose down
```

### Logs

```powershell
docker-compose logs -f
```

### Reconstruire

```powershell
docker-compose up -d --build
```

### Commandes Laravel dans Docker

```powershell
# Accéder au conteneur
docker-compose exec app bash

# Migrations
docker-compose exec app php artisan migrate

# Seeders
docker-compose exec app php artisan db:seed

# Swagger
docker-compose exec app php artisan l5-swagger:generate

# Cache
docker-compose exec app php artisan cache:clear
```

---

## 📊 Base de Données

### Schéma

- **livreurs** : Informations des livreurs
- **commandes** : Commandes clients
- **livraisons** : Détails des livraisons
- **delivery_proofs** : Preuves de livraison

### Accès PhpMyAdmin

- **URL** : http://localhost:8080
- **Serveur** : db
- **Utilisateur** : delivery_user
- **Mot de passe** : delivery_password

---

## 🤝 Contribution

1. Créez une branche : `git checkout -b feature/ma-fonctionnalite`
2. Committez : `git commit -m "Ajout de ma fonctionnalité"`
3. Pushez : `git push origin feature/ma-fonctionnalite`
4. Créez une Pull Request

---

## 📝 Licence

MIT License - Voir le fichier LICENSE

---

## 📞 Support

Pour toute question ou problème :

1. Consultez la [documentation Swagger](http://localhost:8001/api/documentation)
2. Lisez les [guides disponibles](#-documentation)
3. Vérifiez les [problèmes courants](QUICK_START_SWAGGER.md#-problèmes-courants)

---

**✨ Développé avec ❤️ pour la gestion de livraisons efficace**
