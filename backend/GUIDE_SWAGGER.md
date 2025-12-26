# 📚 Guide Swagger - Delivery API

## 🎯 Accès à la Documentation Swagger

Une fois l'API démarrée, accédez à la documentation interactive :

**URL** : `http://localhost:8000/api/documentation`

---

## 🚀 Démarrage Rapide

### 1. Démarrer l'API avec Docker

```bash
cd d:\MAGIE\delivery-api

# Copier le fichier d'environnement (si pas fait)
copy .env.example .env

# Démarrer Docker
docker-compose up -d --build

# Installer les dépendances
docker-compose exec app composer install

# Générer la clé Laravel
docker-compose exec app php artisan key:generate

# Exécuter les migrations
docker-compose exec app php artisan migrate

# Générer la documentation Swagger
docker-compose exec app php artisan l5-swagger:generate
```

### 2. Accéder à Swagger

Ouvrez votre navigateur et allez sur :

**http://localhost:8000/api/documentation**

---

## 📋 Endpoints Disponibles dans Swagger

### 🚴 Livreurs
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/livreurs` | Liste tous les livreurs (paginé) |
| POST | `/api/livreurs` | Créer un nouveau livreur |
| GET | `/api/livreurs/{id}` | Détails d'un livreur |
| PUT | `/api/livreurs/{id}` | Modifier un livreur |
| DELETE | `/api/livreurs/{id}` | Supprimer un livreur |
| GET | `/api/livreurs/disponibles` | Livreurs disponibles |
| POST | `/api/livreurs/{id}/photo` | Uploader photo |

### 📦 Commandes
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/commandes` | Liste toutes les commandes |
| POST | `/api/commandes` | Créer une commande |
| GET | `/api/commandes/{id}` | Détails d'une commande |
| PUT | `/api/commandes/{id}` | Modifier une commande |
| DELETE | `/api/commandes/{id}` | Supprimer une commande |
| GET | `/api/commandes/numero/{num}` | Rechercher par numéro |
| PATCH | `/api/commandes/{id}/statut` | Mettre à jour le statut |

### 🚚 Livraisons
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/livraisons` | Liste toutes les livraisons |
| POST | `/api/livraisons` | Créer une livraison |
| GET | `/api/livraisons/{id}` | Détails d'une livraison |
| PUT | `/api/livraisons/{id}` | Modifier une livraison |
| DELETE | `/api/livraisons/{id}` | Supprimer une livraison |
| GET | `/api/livraisons/en-cours` | Livraisons en cours |
| GET | `/api/livraisons/livreur/{id}` | Livraisons d'un livreur |
| PATCH | `/api/livraisons/{id}/statut` | Mettre à jour le statut |

### 🔄 Assignation
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/assignation/commande/{cmdId}/livreur/{livId}` | Assigner livreur |
| DELETE | `/api/assignation/commande/{cmdId}/livreur` | Désassigner |
| GET | `/api/assignation/livreurs-disponibles` | Livreurs disponibles |
| POST | `/api/assignation/auto` | Assignation automatique |
| GET | `/api/assignation/commandes-non-assignees` | Commandes non assignées |

### 📍 Géolocalisation
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| PUT | `/api/geolocation/livreur/{id}/position` | Mettre à jour position |
| GET | `/api/geolocation/livreur/{id}/position` | Récupérer position |
| GET | `/api/geolocation/livreurs/actifs` | Livreurs actifs |
| GET | `/api/geolocation/livraison/{id}/tracking` | Suivre livraison |
| GET | `/api/geolocation/livreurs/proximite` | Livreurs proches |
| POST | `/api/geolocation/batch-update` | Mise à jour batch |

### 📸 Preuves de Livraison
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/delivery-proof/photo` | Upload photo |
| POST | `/api/delivery-proof/signature` | Enregistrer signature |
| POST | `/api/delivery-proof/qr-scan` | Valider QR code |
| GET | `/api/delivery-proof/livraison/{id}` | Preuves d'une livraison |
| DELETE | `/api/delivery-proof/{id}` | Supprimer preuve |
| POST | `/api/delivery-proof/livraison/{id}/complete` | Compléter livraison |
| POST | `/api/delivery-proof/generate-qr/{cmdId}` | Générer QR code |

---

## 🧪 Tester les Endpoints

### Exemple 1 : Créer un Livreur

1. Allez sur `/api/documentation`
2. Cliquez sur **Livreurs** → **POST /livreurs**
3. Cliquez sur **Try it out**
4. Remplissez le JSON :
```json
{
  "nom": "Kamdem",
  "prenom": "Jean",
  "telephone": "+237691234567",
  "email": "jean.kamdem@email.com",
  "adresse": "Douala, Cameroun",
  "vehicule_type": "moto"
}
```
5. Cliquez sur **Execute**

### Exemple 2 : Créer une Commande

```json
{
  "numero": "CMD-2024-001",
  "client_nom": "Marie Dupont",
  "client_telephone": "+237699887766",
  "adresse_pickup": "123 Rue du Commerce, Douala",
  "adresse_livraison": "456 Avenue de la Liberté, Douala",
  "latitude_pickup": 4.0511,
  "longitude_pickup": 9.7679,
  "latitude_livraison": 4.0611,
  "longitude_livraison": 9.7779,
  "montant": 5000,
  "notes": "Appeler avant livraison"
}
```

### Exemple 3 : Assigner un Livreur à une Commande

1. Allez sur **Assignation** → **POST /assignation/commande/{cmdId}/livreur/{livId}**
2. Entrez :
   - `cmdId` : 1 (ID de la commande)
   - `livId` : 1 (ID du livreur)
3. Cliquez sur **Execute**

---

## ⚙️ Configuration Swagger

### Fichier : `config/l5-swagger.php`

```php
return [
    'default' => 'default',
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'Delivery API - Documentation',
            ],
            'routes' => [
                'api' => 'api/documentation',
            ],
            // ...
        ],
    ],
    // ...
];
```

### Variables d'environnement (.env)

```env
# Générer la documentation à chaque requête (dev seulement)
L5_SWAGGER_GENERATE_ALWAYS=true

# URL de base de l'API
L5_SWAGGER_CONST_HOST=http://localhost:8000/api
```

---

## 🔄 Régénérer la Documentation

Après modification des annotations dans les controllers :

```bash
# Avec Docker
docker-compose exec app php artisan l5-swagger:generate

# Sans Docker (local)
php artisan l5-swagger:generate
```

---

## 📝 Structure des Annotations

### Dans les Controllers (`app/Http/Controllers/Api/`)

```php
/**
 * @OA\Get(
 *     path="/livreurs",
 *     summary="Liste tous les livreurs",
 *     description="Récupère la liste de tous les livreurs avec pagination",
 *     operationId="getLivreurs",
 *     tags={"Livreurs"},
 *     @OA\Parameter(
 *         name="page",
 *         in="query",
 *         description="Numéro de page",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Succès",
 *         @OA\JsonContent(...)
 *     )
 * )
 */
public function index(Request $request) { ... }
```

### Dans les Models (`app/Models/`)

```php
/**
 * @OA\Schema(
 *     schema="Livreur",
 *     type="object",
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="nom", type="string"),
 *     @OA\Property(property="prenom", type="string"),
 *     ...
 * )
 */
class Livreur extends Model { ... }
```

---

## 🔒 Authentification (Optionnel)

Si l'authentification est activée, vous pouvez utiliser le bouton **Authorize** dans Swagger :

1. Cliquez sur **Authorize** (icône de cadenas)
2. Entrez votre token Bearer
3. Cliquez sur **Authorize**
4. Tous les endpoints utiliseront ce token

---

## 🔧 Dépannage

### Erreur : "No API documentation was found"

```bash
# Régénérer la documentation
docker-compose exec app php artisan l5-swagger:generate

# Vider le cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
```

### Erreur : Page blanche

```bash
# Vérifier les logs
docker-compose logs -f app

# Vérifier les permissions
docker-compose exec app chmod -R 777 storage
```

### Erreur : "Could not find schema"

Vérifiez que les annotations `@OA\Schema` sont présentes dans les Models.

---

## 📊 URLs de Référence

| Service | URL |
|---------|-----|
| **API Base** | http://localhost:8000/api |
| **Swagger UI** | http://localhost:8000/api/documentation |
| **API JSON** | http://localhost:8000/docs/api-docs.json |
| **Health Check** | http://localhost:8000/api/health |
| **PhpMyAdmin** | http://localhost:8080 |

---

## ✅ Checklist Swagger

- [ ] Docker démarré avec `docker-compose up -d`
- [ ] Dépendances installées avec `composer install`
- [ ] Migrations exécutées avec `php artisan migrate`
- [ ] Documentation générée avec `php artisan l5-swagger:generate`
- [ ] Accès à http://localhost:8000/api/documentation

---

**Bonne exploration de l'API ! 🚀**
