# 🚀 Guide de Déploiement - TP Livraison

Ce guide explique comment déployer et exécuter les différentes parties du projet TP Livraison.

---

## 📋 Prérequis

### Logiciels requis

| Logiciel | Version | Téléchargement |
|----------|---------|----------------|
| PHP | 8.1+ | https://windows.php.net/download |
| Composer | 2.x | https://getcomposer.org/download |
| Node.js | 18+ | https://nodejs.org |
| Docker | Latest | https://docker.com/get-started |
| Git | Latest | https://git-scm.com |

### Vérification de l'installation

```bash
# Vérifier PHP
php --version

# Vérifier Composer
composer --version

# Vérifier Node.js et npm
node --version
npm --version

# Vérifier Docker
docker --version
```

---

## 1️⃣ Déploiement du Backend Laravel

### Étape 1 : Installation des dépendances

```bash
cd backend
composer install
```

### Étape 2 : Configuration de l'environnement

```bash
# Copier le fichier d'exemple
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### Étape 3 : Configuration de la base de données

**Option A : Avec Docker (recommandé)**

```bash
# Démarrer les conteneurs MySQL et phpMyAdmin
docker-compose up -d

# Vérifier que les conteneurs sont démarrés
docker ps
```

La base de données sera accessible sur `localhost:3306`
phpMyAdmin sera accessible sur `http://localhost:8080`

**Option B : Sans Docker (MySQL local)**

Modifiez le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=delivery_api
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### Étape 4 : Migrations de la base de données

```bash
# Créer les tables
php artisan migrate

# (Optionnel) Remplir avec des données de test
php artisan db:seed
```

### Étape 5 : Démarrage du serveur

```bash
php artisan serve
```

✅ **L'API est maintenant accessible sur : `http://localhost:8000/api`**

### Vérification de l'API

```bash
# Tester le health check
curl http://localhost:8000/api/health
```

Réponse attendue :
```json
{
    "status": "ok",
    "message": "Delivery API is running",
    "timestamp": "2024-12-25T12:00:00.000000Z"
}
```

---

## 2️⃣ Déploiement du Front-end 1 (E-commerce HTML/CSS/JS)

### Option A : Ouvrir directement (le plus simple)

1. Naviguez vers `front-end1/`
2. Double-cliquez sur `index.html`
3. Le site s'ouvre dans votre navigateur

### Option B : Avec Live Server (VS Code)

1. Installez l'extension **Live Server** dans VS Code
2. Ouvrez le dossier `front-end1` dans VS Code
3. Clic droit sur `index.html` → **Open with Live Server**

✅ **Le site sera accessible sur : `http://127.0.0.1:5500`**

### Option C : Avec un serveur Python

```bash
cd front-end1
python -m http.server 8080
```

✅ **Le site sera accessible sur : `http://localhost:8080`**

### Option D : Avec Node.js (serve)

```bash
cd front-end1
npx serve .
```

✅ **Le site sera accessible sur : `http://localhost:3000`**

### Configuration de l'API

Modifiez le fichier `front-end1/UserView/assets/js/api.js` si le backend n'est pas sur le port 8000 :

```javascript
const API = {
    baseUrl: 'http://localhost:8000/api',  // Modifier ici
    // ...
};
```

---

## 3️⃣ Déploiement du Front-end 2 (Angular Admin)

### Étape 1 : Installation des dépendances

```bash
cd front-end2
npm install
```

### Étape 2 : Configuration de l'environnement

Modifiez `src/environments/environment.ts` si nécessaire :

```typescript
export const environment = {
  production: false,
  apiUrl: 'http://localhost:8000/api'  // URL du backend
};
```

### Étape 3 : Démarrage en développement

```bash
ng serve
# ou
npm run start
```

✅ **L'application sera accessible sur : `http://localhost:4200`**

### Étape 4 : Build de production (optionnel)

```bash
ng build --configuration production
```

Les fichiers compilés seront dans `dist/delivery-admin/`

### Identifiants de connexion (démo)

| Email | Mot de passe |
|-------|--------------|
| admin@delivery.cm | admin123 |

---

## 4️⃣ Déploiement du Front-end 3 (React Native)

### Étape 1 : Installation des dépendances

```bash
cd front-end3
npm install
```

### Étape 2 : Configuration de l'API

Modifiez `app/services/api.service.ts` :

```typescript
const API_BASE_URL = 'http://VOTRE_IP:8000/api';  // IP de votre machine
```

> ⚠️ **Important** : Pour React Native, utilisez l'IP de votre machine (pas `localhost`) si vous testez sur un appareil physique.

### Étape 3 : Démarrage avec Expo

```bash
npx expo start
```

Options disponibles :
- Appuyez sur `a` pour ouvrir sur Android
- Appuyez sur `i` pour ouvrir sur iOS (Mac uniquement)
- Scannez le QR code avec l'app Expo Go sur votre téléphone

### Étape 4 : Build de production (optionnel)

```bash
# Build APK Android
eas build --platform android

# Build iOS
eas build --platform ios
```

---

## 🔧 Résolution des problèmes courants

### Erreur : "npm n'est pas reconnu"

Node.js n'est pas installé ou n'est pas dans le PATH.
- Téléchargez Node.js : https://nodejs.org
- Redémarrez votre terminal après l'installation

### Erreur : "php n'est pas reconnu"

PHP n'est pas installé ou n'est pas dans le PATH.
- Windows : Téléchargez PHP et ajoutez-le au PATH
- Alternative : Utilisez XAMPP ou Laragon

### Erreur : "CORS policy"

Le frontend ne peut pas communiquer avec le backend.
- Vérifiez que le backend est démarré sur le bon port
- Vérifiez la configuration CORS dans `backend/config/cors.php`

### Erreur : "Connection refused" sur le panier

Le backend n'est pas démarré ou l'URL est incorrecte.
- Lancez `php artisan serve` dans le dossier backend
- Vérifiez l'URL dans `api.js`

### Erreur : "ng n'est pas reconnu"

Angular CLI n'est pas installé globalement.
```bash
npm install -g @angular/cli
```

---

## 📊 Ports utilisés

| Service | Port | URL |
|---------|------|-----|
| Backend Laravel | 8000 | http://localhost:8000 |
| phpMyAdmin | 8080 | http://localhost:8080 |
| Front-end 1 (Live Server) | 5500 | http://localhost:5500 |
| Front-end 2 (Angular) | 4200 | http://localhost:4200 |
| Front-end 3 (Expo) | 8081 | http://localhost:8081 |
| MySQL (Docker) | 3306 | localhost:3306 |

---

## 🗂️ Ordre de démarrage recommandé

1. **Backend MySQL** (Docker)
   ```bash
   cd backend && docker-compose up -d
   ```

2. **Backend Laravel**
   ```bash
   cd backend && php artisan serve
   ```

3. **Front-end de votre choix**
   - Front-end 1 : Ouvrir `index.html`
   - Front-end 2 : `cd front-end2 && ng serve`
   - Front-end 3 : `cd front-end3 && npx expo start`

---

## 📞 Support

En cas de problème, vérifiez :
1. Que tous les prérequis sont installés
2. Que les ports ne sont pas déjà utilisés
3. Que les fichiers de configuration sont corrects
4. Les logs dans la console du navigateur (F12)

---

## 📝 Notes importantes

- Le backend doit être démarré **avant** les frontends
- Pour React Native sur appareil physique, utilisez l'IP de votre machine
- Les données de démo sont simulées côté frontend
- Pour une vraie base de données, exécutez les migrations et seeders

---

*Guide créé le 25/12/2024 - TP Programmation Web*
