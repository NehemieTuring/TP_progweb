# TP Livraison - Projet Complet

## 📋 Description

Projet complet de gestion de livraisons e-commerce comprenant :
- **Backend Laravel** : API REST complète
- **Front-end 1** : Site e-commerce JERMA SHOPPING (HTML/CSS/JS)
- **Front-end 2** : Application Angular pour l'administration
- **Front-end 3** : Application React Native pour les livreurs

---

## 🚀 Guide de Démarrage Rapide

### 1. Backend Laravel

```bash
cd backend

# Installation des dépendances
composer install

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données avec Docker
docker-compose up -d

# Migrations
php artisan migrate

# Démarrer le serveur
php artisan serve
```

**API disponible sur** : `http://localhost:8000/api`

### 2. Front-end 1 (E-commerce HTML/CSS/JS)

```bash
# Option 1: Ouvrir directement dans le navigateur
# Double-cliquez sur: front-end1/index.html

# Option 2: Avec Live Server (VS Code)
# Clic droit sur index.html → "Open with Live Server"

# Option 3: Avec Python
cd front-end1
python -m http.server 8080
# Ouvrir http://localhost:8080
```

### 3. Front-end 2 (Angular Admin)

```bash
cd front-end2
npm install
ng serve
# Ouvrir http://localhost:4200
```

**Identifiants démo** : `admin@delivery.cm` / `admin123`

### 4. Front-end 3 (React Native Livreur)

```bash
cd front-end3
npm install
npx expo start
```

---

## 📁 Structure du Projet

```
TP_Livraison/
├── backend/                        # API Laravel
│   ├── app/Http/Controllers/Api/
│   │   ├── LivreurController.php      # CRUD Livreurs
│   │   ├── LivraisonController.php    # CRUD Livraisons
│   │   ├── CommandeController.php     # CRUD Commandes
│   │   ├── AssignationController.php  # Affectation livreurs
│   │   ├── GeolocationController.php  # Tracking GPS
│   │   ├── DeliveryProofController.php # Preuves livraison
│   │   ├── ProduitController.php      # CRUD Produits (e-commerce)
│   │   ├── ClientController.php       # Auth clients
│   │   └── PanierController.php       # Gestion panier
│   ├── database/migrations/
│   ├── routes/api.php
│   └── docker-compose.yml
│
├── front-end1/                     # Site E-commerce
│   ├── index.html                  # Page d'accueil principale
│   ├── UserView/                   # Vue client
│   │   ├── index.html              # Accueil boutique
│   │   ├── men_page.html           # Catégorie hommes
│   │   ├── women_page.html         # Catégorie femmes
│   │   ├── enfant.html             # Catégorie enfants
│   │   ├── solde.html              # Soldes
│   │   ├── panier.html             # Panier
│   │   ├── page-produit.html       # Détail produit
│   │   ├── connexion.html          # Login/Register
│   │   ├── dashboad_user.html      # Dashboard client
│   │   └── assets/js/
│   │       ├── api.js              # Service API
│   │       └── app.js              # Application JS
│   └── AdminView/                  # Vue admin
│       └── dashboard_admin.php
│
├── front-end2/                     # Angular Admin
│   └── src/app/
│       ├── pages/
│       │   ├── login/              # Connexion
│       │   ├── dashboard/          # Layout sidebar
│       │   ├── overview/           # Tableau de bord
│       │   ├── livreurs/           # Gestion livreurs
│       │   ├── livraisons/         # Gestion livraisons
│       │   ├── affectations/       # Affectation livreurs
│       │   ├── suivi/              # Tracking temps réel
│       │   ├── preuves/            # Preuves de livraison
│       │   └── rapports/           # Statistiques
│       └── services/
│           ├── api.service.ts
│           └── auth.service.ts
│
└── front-end3/                     # React Native Livreur
    └── app/
        ├── index.tsx               # Login
        ├── index2.tsx              # Dashboard livreur
        ├── composant/
        │   ├── DeliveryMap.tsx     # Carte itinéraire
        │   ├── Header.tsx
        │   └── Footer.tsx
        └── services/
            └── api.service.ts
```

---

## 🔗 Endpoints API

### Livraisons & Livreurs
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | /api/livreurs | Liste des livreurs |
| POST | /api/livreurs/login | Connexion livreur |
| GET | /api/livraisons | Liste des livraisons |
| PATCH | /api/livraisons/{id}/statut | Changer statut |
| POST | /api/assignation/commande/{id}/livreur/{id} | Affecter livreur |
| GET | /api/geolocation/livreurs/actifs | Livreurs actifs |
| POST | /api/delivery-proof/photo | Upload photo |

### E-commerce
| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | /api/produits | Liste produits |
| GET | /api/produits/nouveautes | Nouveautés |
| GET | /api/produits/soldes | Soldes |
| POST | /api/clients/register | Inscription |
| POST | /api/clients/login | Connexion |
| GET | /api/panier | Voir panier |
| POST | /api/panier | Ajouter au panier |
| POST | /api/commandes | Créer commande |

---

## ✅ Fonctionnalités Implémentées

### Backend (Laravel)
- [x] CRUD Livreurs, Livraisons, Commandes
- [x] Assignation automatique livreurs
- [x] Géolocalisation (mise à jour position, tracking)
- [x] Preuves de livraison (photo, signature, QR)
- [x] CRUD Produits, Clients, Panier
- [x] Authentification (token simple)
- [x] CORS configuré
- [x] Docker support

### Angular Admin
- [x] Dashboard avec statistiques
- [x] Gestion CRUD livreurs
- [x] Liste des livraisons avec filtres
- [x] Affectation visuelle livreurs
- [x] Suivi temps réel sur carte
- [x] Validation preuves de livraison
- [x] Rapports et exports

### React Native Livreur
- [x] Connexion via API
- [x] Liste des livraisons assignées
- [x] Mise à jour statut
- [x] Confirmation par photo
- [x] Confirmation par QR code
- [x] Carte itinéraire (Leaflet)
- [x] Géolocalisation GPS

### E-commerce HTML/CSS/JS
- [x] Catalogue produits
- [x] Catégories (Hommes, Femmes, Enfants, Soldes)
- [x] Page produit détaillée
- [x] Panier d'achat
- [x] Inscription/Connexion
- [x] Dashboard utilisateur
- [x] Connexion API backend

---

## 👤 Auteur

Projet réalisé dans le cadre du TP de Programmation Web.

## 📄 Licence

Ce projet est à usage éducatif.
