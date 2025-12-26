/**
 * Application principale JERMA SHOPPING
 * Gestion des interactions utilisateur
 */

document.addEventListener('DOMContentLoaded', function () {
    // Initialisation
    App.init();
});

const App = {
    // Initialisation
    init() {
        this.updateCartBadge();
        this.setupEventListeners();
        this.checkAuth();
    },

    // Configuration des événements
    setupEventListeners() {
        // Boutons "Ajouter au panier"
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const card = btn.closest('.product-card');
                const productId = card?.dataset.productId || Math.floor(Math.random() * 100) + 1;
                this.addToCart(productId);
            });
        });

        // Recherche
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.search(searchInput.value);
                }
            });
        }
    },

    // Vérifier l'authentification
    checkAuth() {
        const user = API.getCurrentUser();
        const userIcon = document.querySelector('.actions a[href*="connexion"]');

        if (user && userIcon) {
            userIcon.innerHTML = `<i class="fa-solid fa-user"></i> ${user.prenom}`;
            userIcon.href = './dashboad_user.html';
        }
    },

    // Ajouter au panier
    async addToCart(productId, quantity = 1) {
        try {
            // Animation du bouton
            const btn = event?.target?.closest('.add-to-cart');
            if (btn) {
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                btn.disabled = true;
            }

            await API.ajouterAuPanier(productId, quantity);

            // Mise à jour du badge
            this.updateCartBadge();

            // Notification
            this.showNotification('Produit ajouté au panier !', 'success');

            // Restaurer le bouton
            if (btn) {
                btn.innerHTML = '✓ Ajouté';
                btn.style.backgroundColor = '#10B981';
                setTimeout(() => {
                    btn.innerHTML = '+ Ajouter au panier';
                    btn.style.backgroundColor = '';
                    btn.disabled = false;
                }, 2000);
            }
        } catch (error) {
            this.showNotification('Erreur: ' + error.message, 'error');
            if (btn) {
                btn.innerHTML = '+ Ajouter au panier';
                btn.disabled = false;
            }
        }
    },

    // Mettre à jour le badge du panier
    async updateCartBadge() {
        try {
            const panier = await API.getPanier();
            const cartIcon = document.querySelector('.actions a[href*="panier"] i');

            if (cartIcon && panier.nombre_articles > 0) {
                // Créer ou mettre à jour le badge
                let badge = cartIcon.parentElement.querySelector('.cart-badge');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'cart-badge';
                    badge.style.cssText = `
                        position: absolute;
                        top: -8px;
                        right: -8px;
                        background: #EF4444;
                        color: white;
                        border-radius: 50%;
                        width: 20px;
                        height: 20px;
                        font-size: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    `;
                    cartIcon.parentElement.style.position = 'relative';
                    cartIcon.parentElement.appendChild(badge);
                }
                badge.textContent = panier.nombre_articles;
            }
        } catch (error) {
            console.log('Panier non disponible:', error.message);
        }
    },

    // Recherche de produits
    async search(query) {
        if (!query.trim()) return;
        window.location.href = `./recherche.html?q=${encodeURIComponent(query)}`;
    },

    // Afficher une notification
    showNotification(message, type = 'info') {
        // Supprimer les notifications existantes
        document.querySelectorAll('.notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = 'notification';

        const bgColor = {
            success: '#10B981',
            error: '#EF4444',
            warning: '#F59E0B',
            info: '#3B82F6'
        }[type] || '#3B82F6';

        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${bgColor};
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 10000;
            animation: slideIn 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        `;

        const icon = {
            success: '✓',
            error: '✕',
            warning: '⚠',
            info: 'ℹ'
        }[type] || 'ℹ';

        notification.innerHTML = `<span>${icon}</span> ${message}`;

        // Ajouter l'animation CSS si elle n'existe pas
        if (!document.querySelector('#notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(notification);

        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    },

    // Charger les produits depuis l'API
    async loadProducts(container, params = {}) {
        try {
            const products = await API.getProduits(params);
            this.renderProducts(container, products.data || products);
        } catch (error) {
            console.error('Erreur chargement produits:', error);
        }
    },

    // Afficher les produits
    renderProducts(container, products) {
        if (!container) return;

        container.innerHTML = products.map(product => `
            <div class="product-card" data-product-id="${product.id}">
                <a href="./page-produit.html?id=${product.id}" class="product-link">
                    <img src="${product.image_principale || 'https://via.placeholder.com/400'}" 
                         alt="${product.nom}" class="product-image">
                    <div class="product-info">
                        <div class="brand-name">${product.marque || 'JERMA'}</div>
                        <div class="product-desc">${product.nom}</div>
                        <div class="rating">
                            <span class="stars">${'★'.repeat(Math.floor(product.note_moyenne || 4))}${'☆'.repeat(5 - Math.floor(product.note_moyenne || 4))}</span>
                            <span>(${product.nombre_avis || 0})</span>
                        </div>
                        <div class="price-container">
                            ${product.prix_solde ? `<span class="original-price">${API.formatPrice(product.prix)}</span>` : ''}
                            <span class="sale-price">${API.formatPrice(product.prix_solde || product.prix)}</span>
                        </div>
                        <button class="add-to-cart">+ Ajouter au panier</button>
                    </div>
                </a>
            </div>
        `).join('');

        // Réattacher les événements
        this.setupEventListeners();
    }
};

// Export global
window.App = App;
