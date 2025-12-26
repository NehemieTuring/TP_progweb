// Configuration de l'API Delivery
export const API_CONFIG = {
    // URL de base de l'API
    // En développement local, utilisez l'adresse IP de votre machine au lieu de localhost
    // Pour Android Emulator: 10.0.2.2:8001
    // Pour iOS Simulator: localhost:8001
    // Pour appareil physique: adresse IP de votre machine (ex: 192.168.1.xxx:8001)
    BASE_URL: __DEV__
        ? 'http://10.0.2.2:8001/api'  // Pour Android Emulator
        : 'http://your-production-api.com/api',

    // Timeout pour les requêtes (en millisecondes)
    TIMEOUT: 10000,

    // Headers par défaut
    DEFAULT_HEADERS: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
};

// Endpoints de l'API
export const API_ENDPOINTS = {
    // Auth
    LOGIN: '/livreurs/login',

    // Livraisons
    DELIVERIES: '/livraisons',
    DELIVERY_BY_ID: (id: number): string => `/livraisons/${id}`,
    DELIVERIES_BY_LIVREUR: (livreurId: number): string => `/livreurs/${livreurId}/livraisons`,
    UPDATE_DELIVERY_STATUS: (id: number): string => `/livraisons/${id}/status`,
    UPLOAD_PROOF: (id: number): string => `/livraisons/${id}/proof`,

    // Livreurs
    LIVREURS: '/livreurs',
    LIVREUR_BY_ID: (id: number): string => `/livreurs/${id}`,

    // Commandes
    ORDERS: '/commandes',
    ORDER_BY_ID: (id: number): string => `/commandes/${id}`,
};
