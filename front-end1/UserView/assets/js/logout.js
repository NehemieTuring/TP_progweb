/**
 * Gestion de la déconnexion utilisateur
 * Ajouter ce script à dashboad_user.html et toutes les pages nécessitant une déconnexion
 */

async function handleLogout(event) {
    if (event) {
        event.preventDefault();
    }

    try {
        // Tentative de déconnexion côté serveur
        await API.logout();
    } catch (error) {
        console.error('Erreur lors de la déconnexion:', error);
        // Continuer quand même avec la déconnexion locale
    } finally {
        // Toujours nettoyer les données locales
        API.clearToken();
        localStorage.removeItem('user');
        localStorage.removeItem('session_id');

        // Rediriger vers la page de connexion avec le paramètre logout
        window.location.href = './connexion.html?logout=true';
    }
}

// Attacher l'événement au bouton de déconnexion
document.addEventListener('DOMContentLoaded', function () {
    // Chercher le bouton de déconnexion (icône de sortie dans le header)
    const logoutLink = document.querySelector('a[href="./index.html"] svg')?.parentElement;

    if (logoutLink && logoutLink.href && logoutLink.href.includes('index.html')) {
        logoutLink.href = '#';
        logoutLink.onclick = handleLogout;
        logoutLink.title = 'Se déconnecter';
    }
});
