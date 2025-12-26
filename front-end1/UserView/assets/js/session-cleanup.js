/**
 * Script de nettoyage automatique des sessions
 * À inclure dans toutes les pages pour éviter les reconnexions automatiques non désirées
 */

(function () {
    // Vérifier si on est sur la page de connexion
    const isLoginPage = window.location.pathname.includes('connexion.html');

    if (isLoginPage) {
        // Vérifier si le paramètre logout est présent
        const urlParams = new URLSearchParams(window.location.search);
        const fromLogout = urlParams.get('logout');
        const forceClean = urlParams.get('clean');

        // Si logout ou clean, nettoyer complètement
        if (fromLogout || forceClean) {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user');
            localStorage.removeItem('session_id');

            console.log('✅ Session nettoyée');

            // Nettoyer l'URL
            if (forceClean || fromLogout) {
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        }
    }

    // Fonction globale pour nettoyer manuellement
    window.clearUserSession = function () {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
        localStorage.removeItem('session_id');
        console.log('✅ Session utilisateur nettoyée');
        alert('Session nettoyée avec succès !');
    };
})();
