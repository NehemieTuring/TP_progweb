/**
 * API Service pour JERMA SHOPPING
 * Connexion au backend Laravel
 */

const API = {
    baseUrl: 'http://localhost:8000/api',

    // Session ID pour le panier (anonyme)
    sessionId: localStorage.getItem('session_id') || (() => {
        const id = 'session_' + Math.random().toString(36).substring(2, 15);
        localStorage.setItem('session_id', id);
        return id;
    })(),

    // Token d'authentification
    getToken() {
        return localStorage.getItem('auth_token');
    },

    setToken(token) {
        localStorage.setItem('auth_token', token);
    },

    clearToken() {
        localStorage.removeItem('auth_token');
    },

    // Headers par défaut
    getHeaders(includeSession = true) {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        };
        const token = this.getToken();
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        if (includeSession) {
            headers['X-Session-ID'] = this.sessionId;
        }
        return headers;
    },

    // Méthode générique de requête
    async request(endpoint, options = {}) {
        const url = `${this.baseUrl}${endpoint}`;
        const config = {
            headers: this.getHeaders(),
            ...options
        };

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erreur serveur');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    // =====================================
    // PRODUITS
    // =====================================

    async getProduits(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        return this.request(`/produits?${queryString}`);
    },

    async getProduit(id) {
        return this.request(`/produits/${id}`);
    },

    async getProduitsFeatured() {
        return this.request('/produits/featured');
    },

    async getProduitsNouveautes() {
        return this.request('/produits/nouveautes');
    },

    async getProduitsSoldes() {
        return this.request('/produits/soldes');
    },

    async getProduitsParGenre(genre) {
        return this.request(`/produits/genre/${genre}`);
    },

    async rechercherProduits(query) {
        return this.request(`/produits?search=${encodeURIComponent(query)}`);
    },

    // =====================================
    // AUTHENTIFICATION CLIENT
    // =====================================

    async register(userData) {
        return this.request('/clients/register', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    },

    async login(email, password) {
        const response = await this.request('/clients/login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });

        if (response.success && response.token) {
            this.setToken(response.token);
            localStorage.setItem('user', JSON.stringify(response.client));
        }

        return response;
    },

    async logout() {
        await this.request('/clients/logout', { method: 'POST' });
        this.clearToken();
        localStorage.removeItem('user');
    },

    async getProfil() {
        return this.request('/clients/profil');
    },

    async updateProfil(data) {
        return this.request('/clients/profil', {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    },

    async getMesCommandes() {
        return this.request('/clients/mes-commandes');
    },

    isLoggedIn() {
        return !!this.getToken();
    },

    getCurrentUser() {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    },

    // =====================================
    // PANIER
    // =====================================

    async getPanier() {
        return this.request('/panier');
    },

    async ajouterAuPanier(produitId, quantite = 1, taille = null, couleur = null) {
        return this.request('/panier', {
            method: 'POST',
            body: JSON.stringify({
                produit_id: produitId,
                quantite: quantite,
                taille: taille,
                couleur: couleur
            })
        });
    },

    async modifierQuantitePanier(itemId, quantite) {
        return this.request(`/panier/${itemId}`, {
            method: 'PUT',
            body: JSON.stringify({ quantite })
        });
    },

    async supprimerDuPanier(itemId) {
        return this.request(`/panier/${itemId}`, { method: 'DELETE' });
    },

    async viderPanier() {
        return this.request('/panier', { method: 'DELETE' });
    },

    // =====================================
    // COMMANDES
    // =====================================

    async creerCommande(commandeData) {
        return this.request('/commandes', {
            method: 'POST',
            body: JSON.stringify(commandeData)
        });
    },

    async getCommande(id) {
        return this.request(`/commandes/${id}`);
    },

    async getCommandeByNumero(numero) {
        return this.request(`/commandes/numero/${numero}`);
    },

    // =====================================
    // UTILITAIRES
    // =====================================

    formatPrice(price) {
        return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
    }
};

// Export global
window.API = API;
