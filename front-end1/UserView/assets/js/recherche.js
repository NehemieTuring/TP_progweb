/**
 * Script de recherche pour JERMA SHOPPING
 * Gère la recherche de produits avec filtres et affichage dynamique
 */

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.search-bar input[type="text"]');
    const searchCategory = document.querySelector('.search-bar select');
    const productGrid = document.querySelector('.grille-de-produits');
    const infoSection = document.querySelector('.info-section p');
    const filterTaille = document.getElementById('taille');
    const filterCategorie = document.getElementById('categorie');
    const filterPrix = document.getElementById('prix');
    const filterMarque = document.getElementById('marque');
    const filterTri = document.getElementById('tri');

    let currentQuery = '';
    let currentFilters = {};

    // Récupérer la requête depuis l'URL si présente
    const urlParams = new URLSearchParams(window.location.search);
    const urlQuery = urlParams.get('q');

    if (urlQuery) {
        currentQuery = urlQuery;
        searchInput.value = urlQuery;
        performSearch();
    } else {
        // Charger tous les produits par défaut
        loadAllProducts();
    }

    // Événement de recherche sur Enter
    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            currentQuery = searchInput.value.trim();
            performSearch();
        }
    });

    // Événements sur les filtres
    [filterTaille, filterCategorie, filterPrix, filterMarque, filterTri].forEach(filter => {
        if (filter) {
            filter.addEventListener('change', function () {
                applyFilters();
            });
        }
    });

    // Fonction principale de recherche
    async function performSearch() {
        if (!currentQuery) {
            loadAllProducts();
            return;
        }

        try {
            showLoading();

            const results = await API.rechercherProduits(currentQuery);

            if (results && results.data) {
                displayResults(results.data, results.total || results.data.length);
            } else if (results && Array.isArray(results)) {
                displayResults(results, results.length);
            } else {
                displayNoResults();
            }
        } catch (error) {
            console.error('Erreur de recherche:', error);
            displayError(error.message);
        }
    }

    // Charger tous les produits
    async function loadAllProducts() {
        try {
            showLoading();

            const response = await API.getProduits();

            if (response && response.data) {
                displayResults(response.data, response.total || response.data.length);
                updateInfoSection('Tous les produits', response.total || response.data.length);
            } else if (response && Array.isArray(response)) {
                displayResults(response, response.length);
                updateInfoSection('Tous les produits', response.length);
            } else {
                displayNoResults();
            }
        } catch (error) {
            console.error('Erreur de chargement:', error);
            displayError(error.message);
        }
    }

    // Appliquer les filtres
    function applyFilters() {
        currentFilters = {
            taille: filterTaille?.value || '',
            categorie: filterCategorie?.value || '',
            prix: filterPrix?.value || '',
            marque: filterMarque?.value || '',
            tri: filterTri?.value || ''
        };

        performSearch();
    }

    // Afficher les résultats
    function displayResults(products, total) {
        if (!products || products.length === 0) {
            displayNoResults();
            return;
        }

        // Appliquer les filtres locaux si nécessaire
        let filteredProducts = applyLocalFilters(products);

        productGrid.innerHTML = filteredProducts.map(product => createProductCard(product)).join('');

        updateInfoSection(currentQuery || 'Tous les produits', filteredProducts.length, total);

        // Ajouter les événements pour "Ajouter au panier"
        attachCartEvents();
    }

    // Appliquer les filtres côté client
    function applyLocalFilters(products) {
        let filtered = [...products];

        // Filtre par prix
        if (currentFilters.prix) {
            const maxPrix = parseInt(currentFilters.prix);
            filtered = filtered.filter(p => (p.prix_solde || p.prix) <= maxPrix);
        }

        // Filtre par marque
        if (currentFilters.marque && currentFilters.marque !== 'autres...') {
            filtered = filtered.filter(p =>
                p.marque?.toLowerCase() === currentFilters.marque.toLowerCase()
            );
        }

        // Tri
        if (currentFilters.tri) {
            switch (currentFilters.tri.toLowerCase()) {
                case 'prix':
                    filtered.sort((a, b) => (a.prix_solde || a.prix) - (b.prix_solde || b.prix));
                    break;
                case 'ordre alphabétique':
                    filtered.sort((a, b) => a.nom.localeCompare(b.nom));
                    break;
                case 'récent':
                    filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                    break;
            }
        }

        return filtered;
    }

    // Créer une carte produit
    function createProductCard(product) {
        const prix = product.prix_solde || product.prix || 0;
        const prixOriginal = product.prix_solde ? product.prix : null;
        const note = product.note_moyenne || 4;
        const nbAvis = product.nombre_avis || 0;
        const image = product.image_principale || product.image || 'https://via.placeholder.com/400';

        // Générer les étoiles
        const etoilesRemplies = Math.floor(note);
        const etoileDemi = note % 1 >= 0.5;
        const etoilesVides = 5 - Math.ceil(note);

        let starsHTML = '';
        starsHTML += '&#9733; '.repeat(etoilesRemplies);
        if (etoileDemi) starsHTML += '<span class="star half">&#9733;</span> ';
        starsHTML += '<span class="star empty">' + '&#9733; '.repeat(etoilesVides) + '</span>';

        return `
            <div class="produit" data-product-id="${product.id}">
                <figure>
                    <a href="./page-produit.html?id=${product.id}">
                        <img class="img" src="${image}" title="${product.nom}" alt="${product.nom}" />
                    </a>
                </figure>
                
                <div class="color-options">
                    ${product.couleurs ? generateColorDots(product.couleurs) : '<span class="color-dot color-black"></span>'}
                </div>
                
                <h4 style="margin-top: 0; margin-bottom: 0">${product.nom}</h4>
                
                <p style="margin-top: 5px; margin-bottom: 0">
                    ${product.description || product.marque || ''}
                </p>
                
                <div class="star-rating">
                    <span class="star filled">${starsHTML}</span>
                    <span style="font-size: 12px; color: green">(${nbAvis})</span>
                </div>
                
                <h2 style="margin-top: 5px; margin-bottom: 30px">
                    ${prixOriginal ? `<s style="font-size: 16px; color: #999;">${prixOriginal} XAF</s> ` : ''}
                    ${prix} XAF
                </h2>
                
                <div class="ajouter" data-product-id="${product.id}">
                    <span style="margin-right: 5px; font-size: 18px">&#43;</span>
                    Ajouter au panier
                </div>
            </div>
        `;
    }

    // Générer les points de couleur
    function generateColorDots(couleurs) {
        if (typeof couleurs === 'string') {
            couleurs = couleurs.split(',');
        }

        if (!Array.isArray(couleurs)) return '';

        const maxVisible = 5;
        let html = '';

        couleurs.slice(0, maxVisible).forEach(couleur => {
            const colorClass = couleur.trim().toLowerCase().replace(/\s+/g, '-');
            html += `<span class="color-dot color-${colorClass}"></span>`;
        });

        if (couleurs.length > maxVisible) {
            html += `<span class="color-dot more-colors">+${couleurs.length - maxVisible}</span>`;
        }

        return html;
    }

    // Mettre à jour la section d'info
    function updateInfoSection(query, count, total) {
        const displayTotal = total || count;
        const start = count > 0 ? 1 : 0;
        const end = Math.min(count, 12);

        infoSection.innerHTML = `
            ${start}-${end} sur ${displayTotal > 1000 ? 'plus de 1000' : displayTotal} résultats pour <strong>${query}</strong>
        `;
    }

    // Afficher état de chargement
    function showLoading() {
        productGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fa-solid fa-spinner fa-spin" style="font-size: 48px; color: #666;"></i>
                <p style="margin-top: 20px; font-size: 18px; color: #666;">Recherche en cours...</p>
            </div>
        `;
    }

    // Afficher aucun résultat
    function displayNoResults() {
        productGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fa-solid fa-search" style="font-size: 64px; color: #ddd;"></i>
                <h3 style="margin-top: 20px; color: #666;">Aucun produit trouvé</h3>
                <p style="color: #999;">Essayez avec d'autres mots-clés ou filtres</p>
            </div>
        `;

        infoSection.innerHTML = `0 résultat pour <strong>${currentQuery || 'votre recherche'}</strong>`;
    }

    // Afficher une erreur
    function displayError(message) {
        productGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fa-solid fa-exclamation-triangle" style="font-size: 64px; color: #EF4444;"></i>
                <h3 style="margin-top: 20px; color: #EF4444;">Erreur de recherche</h3>
                <p style="color: #666;">${message}</p>
                <button onclick="location.reload()" style="margin-top: 20px; padding: 10px 20px; background: #3B82F6; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Réessayer
                </button>
            </div>
        `;
    }

    // Attacher les événements "Ajouter au panier"
    function attachCartEvents() {
        document.querySelectorAll('.ajouter').forEach(btn => {
            btn.addEventListener('click', async function (e) {
                e.preventDefault();
                e.stopPropagation();

                // Vérifier si l'utilisateur est connecté
                if (!API.isLoggedIn()) {
                    showLoginModal();
                    return;
                }

                const productId = this.dataset.productId;
                if (!productId) return;

                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                this.style.pointerEvents = 'none';

                try {
                    await API.ajouterAuPanier(productId, 1);

                    this.innerHTML = '✓ Ajouté';
                    this.style.backgroundColor = '#10B981';

                    showNotification('Produit ajouté au panier !', 'success');

                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.backgroundColor = '';
                        this.style.pointerEvents = '';
                    }, 2000);
                } catch (error) {
                    this.innerHTML = originalText;
                    this.style.pointerEvents = '';
                    showNotification('Erreur: ' + error.message, 'error');
                }
            });
        });
    }

    // Afficher la modal de connexion
    function showLoginModal() {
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

    // Afficher une notification
    function showNotification(message, type = 'info') {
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
            font-family: 'Poppins', sans-serif;
        `;

        const icon = {
            success: '✓',
            error: '✕',
            warning: '⚠',
            info: 'ℹ'
        }[type] || 'ℹ';

        notification.innerHTML = `<span style="font-size: 20px; margin-right: 10px;">${icon}</span> ${message}`;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Gestion des recherches associées
    document.querySelectorAll('.search-tags button').forEach(btn => {
        btn.addEventListener('click', function () {
            const searchText = this.textContent.trim();
            searchInput.value = searchText;
            currentQuery = searchText;
            performSearch();

            // Scroll vers le haut
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
});
