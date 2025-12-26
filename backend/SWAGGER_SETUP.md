# 📚 Swagger - Configuration Complète ✅

## ✨ État de la Configuration

**Swagger est déjà COMPLÈTEMENT configuré et prêt à l'emploi !** 🎉

### ✅ Ce qui est déjà en place :

1. **Package L5-Swagger** : Installé via Composer (`darkaonline/l5-swagger: ^8.5`)
2. **Configuration** : Fichier `config/l5-swagger.php` configuré
3. **Annotations Swagger** :
   - ✅ Controller principal (`app/Http/Controllers/Controller.php`)
   - ✅ LivreurController - Login et CRUD complet
   - ✅ CommandeController - CRUD complet
   - ✅ LivraisonController - CRUD complet
   - ✅ AssignationController
   - ✅ GeolocationController
   - ✅ DeliveryProofController
4. **Schémas de Modèles** :
   - ✅ Livreur
   - ✅ Commande
   - ✅ Livraison
   - ✅ DeliveryProof
5. **Variables d'environnement** : Configurées dans `.env`
6. **Documentation générée** : `storage/api-docs/api-docs.json` existe

---

## 🚀 Comment Accéder à Swagger

### Option 1 : Avec Docker (Recommandé - PHP 8.2)

```powershell
# 1. Démarrer Docker Desktop (manuellement)

# 2. Lancer les conteneurs
cd d:\MAGIE\progweb\TP_Livraison\backend
docker-compose up -d

# 3. Générer la documentation Swagger
docker-compose exec app php artisan l5-swagger:generate

# 4. Accéder à Swagger dans le navigateur
# URL: http://localhost:8001/api/documentation
```

### Option 2 : Sans Docker (Si PHP 8.2+ installé localement)

```powershell
# 1. Naviguer vers le backend
cd d:\MAGIE\progweb\TP_Livraison\backend

# 2. Installer les dépendances
composer install

# 3. Générer la documentation
php artisan l5-swagger:generate

# 4. Démarrer le serveur
php artisan serve

# 5. Accéder à Swagger
# URL: http://localhost:8000/api/documentation
```

**Note** : Votre système a actuellement PHP 7.4.6, mais ce projet nécessite PHP >= 8.2.0. Docker est donc la meilleure option.

---

## 📋 Endpoints Documentés dans Swagger

### 🚴 Livreurs
- **Login** : `POST /api/livreurs/login`
- **Liste** : `GET /api/livreurs`
- **Créer** : `POST /api/livreurs`
- **Détails** : `GET /api/livreurs/{id}`
- **Modifier** : `PUT /api/livreurs/{id}`
- **Supprimer** : `DELETE /api/livreurs/{id}`
- **Disponibles** : `GET /api/livreurs/disponibles`
- **Upload Photo** : `POST /api/livreurs/{id}/photo`

### 📦 Commandes
- **Liste** : `GET /api/commandes`
- **Créer** : `POST /api/commandes`
- **Détails** : `GET /api/commandes/{id}`
- **Modifier** : `PUT /api/commandes/{id}`
- **Supprimer** : `DELETE /api/commandes/{id}`
- **Par Numéro** : `GET /api/commandes/numero/{numero}`
- **Changer Statut** : `PATCH /api/commandes/{id}/statut`

### 🚚 Livraisons
- **Liste** : `GET /api/livraisons`
- **Créer** : `POST /api/livraisons`
- **Détails** : `GET /api/livraisons/{id}`
- **Modifier** : `PUT /api/livraisons/{id}`
- **Supprimer** : `DELETE /api/livraisons/{id}`
- **En Cours** : `GET /api/livraisons/en-cours`
- **Par Livreur** : `GET /api/livraisons/livreur/{id}`
- **Changer Statut** : `PATCH /api/livraisons/{id}/statut`

### 🔄 Assignation
- **Assigner** : `POST /api/assignation/commande/{cmdId}/livreur/{livId}`
- **Désassigner** : `DELETE /api/assignation/commande/{cmdId}/livreur`
- **Livreurs Disponibles** : `GET /api/assignation/livreurs-disponibles`
- **Auto-assignation** : `POST /api/assignation/auto`
- **Commandes Non Assignées** : `GET /api/assignation/commandes-non-assignees`

### 📍 Géolocalisation
- **Mettre à jour position** : `PUT /api/geolocation/livreur/{id}/position`
- **Récupérer position** : `GET /api/geolocation/livreur/{id}/position`
- **Livreurs actifs** : `GET /api/geolocation/livreurs/actifs`
- **Suivre livraison** : `GET /api/geolocation/livraison/{id}/tracking`
- **Livreurs proches** : `GET /api/geolocation/livreurs/proximite`
- **Mise à jour batch** : `POST /api/geolocation/batch-update`

### 📸 Preuves de Livraison
- **Upload Photo** : `POST /api/delivery-proof/photo`
- **Enregistrer Signature** : `POST /api/delivery-proof/signature`
- **Valider QR** : `POST /api/delivery-proof/qr-scan`
- **Par Livraison** : `GET /api/delivery-proof/livraison/{id}`
- **Supprimer** : `DELETE /api/delivery-proof/{id}`
- **Compléter Livraison** : `POST /api/delivery-proof/livraison/{id}/complete`
- **Générer QR** : `POST /api/delivery-proof/generate-qr/{cmdId}`

---

## ⚙️ Configuration

### Fichier `.env`

```env
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://localhost:8000/api
```

- `L5_SWAGGER_GENERATE_ALWAYS=true` : Régénère automatiquement la doc à chaque requête (DEV uniquement)
- `L5_SWAGGER_CONST_HOST` : URL de base de l'API

### Fichier `config/l5-swagger.php`

```php
return [
    'default' => 'default',
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'Delivery API - Documentation',
            ],
            'routes' => [
                'api' => 'api/documentation',  // URL d'accès
            ],
            'paths' => [
                'annotations' => [
                    base_path('app'),  // Scan le dossier app/
                ],
            ],
        ],
    ],
];
```

---

## 🧪 Tester les Endpoints

### Exemple 1 : Login d'un Livreur

1. Ouvrez `http://localhost:8001/api/documentation`
2. Cliquez sur **Livreurs** → **POST /livreurs/login**
3. Cliquez sur **Try it out**
4. Remplissez le JSON :

```json
{
  "email": "jean.mbarga@delivery.cm",
  "password": "password123"
}
```

5. Cliquez sur **Execute**

### Exemple 2 : Créer une Commande

```json
{
  "client_nom": "Marie Dupont",
  "client_telephone": "+237699887766",
  "client_email": "marie.dupont@email.com",
  "montant_total": 5000,
  "notes": "Appeler avant livraison"
}
```

---

## 🔄 Régénérer la Documentation

Si vous modifiez les annotations Swagger dans les contrôleurs :

### Avec Docker

```powershell
docker-compose exec app php artisan l5-swagger:generate
```

### Sans Docker (PHP 8.2+ local)

```powershell
php artisan l5-swagger:generate
```

---

## 🔒 Authentification (Optionnel)

Le système prend en charge l'authentification Bearer Token :

1. Cliquez sur **Authorize** (icône de cadenas)
2. Entrez votre token : `Bearer YOUR_TOKEN_HERE`
3. Cliquez sur **Authorize**
4. Tous les endpoints utiliseront ce token

---

## 🔧 Dépannage

### Erreur : "No API documentation was found"

```powershell
# Régénérer la documentation
docker-compose exec app php artisan l5-swagger:generate

# Vider les caches
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
```

### Erreur : "PHP version >= 8.2.0 required"

➡️ Utilisez Docker (PHP 8.2 est configuré dans le Dockerfile)

### Docker Desktop n'est pas démarré

1. Lancez **Docker Desktop** manuellement
2. Attendez qu'il soit complètement démarré
3. Relancez `docker-compose up -d`

---

## 📊 URLs de Référence

| Service | URL |
|---------|-----|
| **Swagger UI** | http://localhost:8001/api/documentation |
| **API JSON** | http://localhost:8001/docs/api-docs.json |
| **API Base** | http://localhost:8001/api |
| **Health Check** | http://localhost:8001/api/health |
| **PhpMyAdmin** | http://localhost:8080 |

---

## 📝 Structure des Fichiers Swagger

```
backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php                 ← @OA\Info, @OA\Server, @OA\Tag
│   │       └── Api/
│   │           ├── LivreurController.php      ← Annotations complètes
│   │           ├── CommandeController.php     ← Annotations complètes
│   │           ├── LivraisonController.php    ← Annotations complètes
│   │           ├── AssignationController.php
│   │           ├── GeolocationController.php
│   │           └── DeliveryProofController.php
│   └── Models/
│       ├── Livreur.php                        ← @OA\Schema
│       ├── Commande.php                       ← @OA\Schema
│       ├── Livraison.php                      ← @OA\Schema
│       └── DeliveryProof.php                  ← @OA\Schema
├── config/
│   └── l5-swagger.php                         ← Configuration
├── storage/
│   └── api-docs/
│       └── api-docs.json                      ← Documentation générée
└── .env                                       ← Variables Swagger
```

---

## ✅ Checklist de Vérification

- [x] **Package installé** : `darkaonline/l5-swagger`
- [x] **Configuration** : `config/l5-swagger.php`
- [x] **Annotations Controller** : Complètes dans tous les contrôleurs
- [x] **Annotations Models** : Schémas définis
- [x] **Variables .env** : Configurées
- [x] **Docker configuré** : PHP 8.2, Nginx, MySQL
- [x] **Routes API** : `routes/api.php` complet
- [x] **Documentation générée** : `storage/api-docs/api-docs.json`

---

## 📚 Ressources

- **L5-Swagger GitHub** : https://github.com/DarkaOnLine/L5-Swagger
- **OpenAPI Specification** : https://swagger.io/specification/
- **Guide de Déploiement** : Voir `GUIDE_DEPLOIEMENT.md`
- **Guide Swagger Détaillé** : Voir `GUIDE_SWAGGER.md`

---

**✨ Swagger est entièrement configuré et prêt à l'emploi ! 🚀**

Pour démarrer, il vous suffit de :
1. Lancer Docker Desktop
2. Exécuter `docker-compose up -d`
3. Accéder à http://localhost:8001/api/documentation
