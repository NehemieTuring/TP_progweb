/**
 * Script d'inscription pour JERMA SHOPPING
 */

document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.form');
    const nameInput = form.querySelector('input[type="text"]');
    const emailInput = form.querySelector('input[type="email"]');
    const passwordInput = form.querySelector('input[type="password"]');
    const submitBtn = document.querySelector('.but2');

    // Gestionnaire de soumission
    submitBtn.addEventListener('click', async function (e) {
        e.preventDefault();

        // Récupération des valeurs
        const nom = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;

        // Validation basique
        if (!nom || !email || !password) {
            showNotification('Veuillez remplir tous les champs', 'error');
            return;
        }

        if (!validateEmail(email)) {
            showNotification('Adresse email invalide', 'error');
            return;
        }

        if (password.length < 6) {
            showNotification('Le mot de passe doit contenir au moins 6 caractères', 'error');
            return;
        }

        // Animation du bouton
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Inscription en cours...';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.6';

        try {
            // Séparer le nom en prénom et nom
            const nameParts = nom.split(' ');
            const prenom = nameParts[0];
            const nomFamille = nameParts.slice(1).join(' ') || prenom;

            // Appel à l'API
            const response = await API.register({
                nom: nomFamille,
                prenom: prenom,
                email: email,
                password: password,
                password_confirmation: password
            });

            if (response.success) {
                showNotification('Inscription réussie ! Redirection...', 'success');

                // Si un token est retourné, le sauvegarder
                if (response.token) {
                    API.setToken(response.token);
                    localStorage.setItem('user', JSON.stringify(response.client));
                }

                // Redirection vers la page de connexion ou l'accueil
                setTimeout(() => {
                    window.location.href = './connexion.html';
                }, 1500);
            } else {
                throw new Error(response.message || 'Erreur lors de l\'inscription');
            }
        } catch (error) {
            console.error('Erreur inscription:', error);

            let errorMessage = 'Erreur lors de l\'inscription';

            // Gérer les erreurs spécifiques
            if (error.message.includes('fetch')) {
                errorMessage = '⚠️ Impossible de se connecter au serveur. Vérifiez que le backend est démarré sur http://localhost:8000';
            } else if (error.message.includes('email')) {
                errorMessage = 'Cette adresse email est déjà utilisée';
            } else {
                errorMessage = error.message;
            }

            showNotification(errorMessage, 'error');
        } finally {
            // Restaurer le bouton
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
        }
    });

    // Validation email
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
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
            max-width: 400px;
            font-family: 'Poppins', sans-serif;
        `;

        const icon = {
            success: '✓',
            error: '✕',
            warning: '⚠',
            info: 'ℹ'
        }[type] || 'ℹ';

        notification.innerHTML = `<span style="font-size: 20px; margin-right: 10px;">${icon}</span> ${message}`;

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

        // Supprimer après 5 secondes
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }
});
