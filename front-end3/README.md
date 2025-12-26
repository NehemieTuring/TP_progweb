# 📱 Delivery App - Frontend React Native

Application mobile de gestion de livraisons pour les livreurs.

## 🚀 Fonctionnalités

- ✅ Authentification des livreurs
- 📦 Liste des livraisons assignées
- 🔄 Mise à jour des statuts de livraison
- 📸 Capture de preuves de livraison (photo)
- 🔍 QR code scanning pour confirmation
- 📍 Géolocalisation et tracking
- 📊 Historique des livraisons

## 🛠️ Technologies Utilisées

- **React Native** avec **Expo**
- **TypeScript**
- **Expo Router** pour la navigation
- **AsyncStorage** pour le stockage local
- **Expo Image Picker** pour la capture photo
- **Expo Location** pour la géolocalisation

## 📦 Installation

```bash
# Installer les dépendances
npm install

# Ou avec yarn
yarn install
```

## ⚙️ Configuration

### Configuration de l'API

Modifiez le fichier `app/config/api.config.ts` pour pointer vers votre serveur backend:

```typescript
export const API_CONFIG = {
  BASE_URL: 'http://VOTRE_IP:8001/api',  // Remplacez par votre IP
  // ...
};
```

**Selon votre environnement:**
- **Android Emulator**: `http://10.0.2.2:8001/api`
- **iOS Simulator**: `http://localhost:8001/api`
- **Appareil physique**: `http://192.168.X.X:8001/api` (votre IP locale)

Pour trouver votre IP locale:
```bash
# Windows
ipconfig

# Mac/Linux
ifconfig
```

## 🏃 Démarrage

```bash
# Démarrer le serveur Expo
npm start

# Ou pour nettoyer le cache
npm start -- --clear
```

### Options de lancement:

- Appuyez sur `a` pour ouvrir sur **Android**
- Appuyez sur `i` pour ouvrir sur **iOS** (Mac seulement)
- Scannez le **QR code** avec l'app **Expo Go** sur votre téléphone

## 🔑 Comptes de Test

Utilisez ces identifiants pour vous connecter:

| Email | Mot de passe | Livreur |
|-------|--------------|---------|
| `jean.mbarga@delivery.cm` | `password123` | Jean Mbarga |
| `marie.nguema@delivery.cm` | `password123` | Marie Nguema |
| `paul.ebogo@delivery.cm` | `password123` | Paul Ebogo |

## 📁 Structure du Projet

```
livraison/
├── app/
│   ├── config/           # Configuration (API)
│   ├── services/         # Services API
│   ├── context/          # Contexts React (Auth, Notifications)
│   ├── composant/        # Composants réutilisables
│   ├── second/           # Pages secondaires
│   ├── index.tsx         # Page de login
│   ├── index2.tsx        # Page principale (liste livraisons)
│   └── _layout.tsx       # Layout principal
├── assets/               # Images, icônes, etc.
└── package.json
```

## 🔌 API Endpoints Utilisés

- `POST /livreurs/login` - Authentification
- `GET /livreurs/{id}/livraisons` - Liste des livraisons du livreur
- `PUT /livraisons/{id}/status` - Mise à jour du statut
- `POST /livraisons/{id}/proof` - Upload de preuve de livraison

## 📱 Utilisation

1. **Connexion**: Entrez votre email et mot de passe
2. **Lister les livraisons**: Voir toutes vos livraisons assignées
3. **Détails**: Cliquer sur "Détails" pour voir les informations complètes
4. **Changer le statut**: Cliquer sur "Statut" et sélectionner le nouveau statut
5. **Confirmer livraison**: Pour marquer comme "Livré", prenez une photo ou scannez le QR code

## 🐛 Dépannage

### L'application ne se connecte pas à l'API

1. Vérifiez que le backend est démarré
2. Vérifiez l'URL dans `app/config/api.config.ts`
3. Si vous utilisez un appareil physique, assurez-vous d'être sur le même réseau WiFi
4. Testez l'API dans votre navigateur: `http://localhost:8001/api/health`

### Erreur "Network request failed"

- Vérifiez votre connexion Internet
- Assurez-vous que l'URL de l'API est correcte
- Si sur un appareil physique, utilisez votre IP locale au lieu de `localhost`

### Les images ne s'envoient pas

- Vérifiez les permissions de la caméra sur votre appareil
- Android: Paramètres > Applications > Expo Go > Permissions > Appareil photo
- iOS: Réglages > Expo Go > Appareil photo

## 📚 Documentation

- [Expo Documentation](https://docs.expo.dev/)
- [React Native Documentation](https://reactnative.dev/)
- [Expo Router Documentation](https://expo.github.io/router/docs/)

## 🔄 Commandes Utiles

```bash
# Nettoyer le cache
npm start -- --clear

# Installer une nouvelle dépendance
npm install nom-du-package

# Lancer sur Android
npm run android

# Lancer sur iOS (Mac seulement)
npm run ios

# Lint du code
npm run lint
```

## 👨‍💻 Développement

Pour ajouter de nouvelles fonctionnalités:

1. Créez un nouveau composant dans `app/composant/`
2. Ajoutez une nouvelle page dans `app/` ou `app/second/`
3. Mettez à jour le routing dans `app/_layout.tsx` si nécessaire
4. Ajoutez les appels API dans `app/services/api.service.ts`

## 🔐 Sécurité

- Les mots de passe ne sont jamais stockés en clair
- L'authentification utilise AsyncStorage pour la persistance
- Les requêtes API incluent des headers d'authentification

## 📄 Licence

Propriétaire - Tous droits réservés

---

**Version**: 1.0.0  
**Auteur**: Équipe Delivery
**Date**: Décembre 2024
