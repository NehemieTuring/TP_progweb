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
        // Vérifier si l'utilisateur est connecté
        if (!API.isLoggedIn()) {
            this.showLoginModal();
            return;
        }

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
    },

    // Afficher la modal de connexion
    showLoginModal() {
        // Supprimer modal existante
        const existingModal = document.querySelector('.login-modal');
        if (existingModal) existingModal.remove();

        const modal = document.createElement('div');
        modal.className = 'login-modal';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        `;

        modal.innerHTML = `
            <div style="
                background: white;
                padding: 40px;
                border-radius: 12px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                max-width: 400px;
                width: 90%;
                text-align: center;
                animation: slideDown 0.3s ease;
            ">
                <i class="fa-solid fa-lock" style="font-size: 48px; color: #3B82F6; margin-bottom: 20px;"></i>
                <h2 style="margin: 0 0 15px 0; color: #333; font-size: 24px;">Connexion requise</h2>
                <p style="color: #666; margin-bottom: 30px; line-height: 1.6;">
                    Vous devez être connecté pour ajouter des produits au panier.
                </p>
                <div style="display: flex; gap: 10px; justify-content: center;">
                    <button class="btn-login" style="
                        padding: 12px 24px;
                        background: #3B82F6;
                        color: white;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 16px;
                        font-weight: 500;
                        font-family: 'Poppins', sans-serif;
                        transition: background 0.3s;
                    ">
                        Se connecter
                    </button>
                    <button class="btn-cancel" style="
                        padding: 12px 24px;
                        background: #E5E7EB;
                        color: #374151;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 16px;
                        font-weight: 500;
                        font-family: 'Poppins', sans-serif;
                        transition: background 0.3s;
                    ">
                        Annuler
                    </button>
                </div>
            </div>
        `;

        // Ajouter styles d'animation
        if (!document.querySelector('#modal-animations')) {
            const style = document.createElement('style');
            style.id = 'modal-animations';
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                @keyframes slideDown {
                    from { transform: translateY(-20px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
                .btn-login:hover {
                    background: #2563EB !important;
                }
                .btn-cancel:hover {
                    background: #D1D5DB !important;
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(modal);

        // Événement bouton connexion
        modal.querySelector('.btn-login').addEventListener('click', () => {
            window.location.href = './connexion.html?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
        });

        // Événement bouton annuler
        modal.querySelector('.btn-cancel').addEventListener('click', () => {
            modal.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => modal.remove(), 300);
        });

        // Clic en dehors de la modal
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => modal.remove(), 300);
            }
        });
    }
};

// Export global
window.App = App;
