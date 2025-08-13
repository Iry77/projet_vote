document.addEventListener("DOMContentLoaded", function () {
    // Exemple de récupération des données dynamiques depuis l'HTML
    const dureeDiscussionElement = document.getElementById("dureeDiscussion");

    if (dureeDiscussionElement) {
        const dureeDiscussion = parseInt(dureeDiscussionElement.dataset.duree); // Durée en minutes
        const dateSoumission = new Date(dureeDiscussionElement.dataset.soumission); // Date de soumission

        function lancerMinuteur() {
            const now = new Date();
            const elapsed = Math.floor((now - dateSoumission) / 60000); // Minutes écoulées
            const remainingTime = dureeDiscussion - elapsed;

            if (remainingTime > 0) {
                const minutes = Math.floor(remainingTime);
                const seconds = Math.floor((remainingTime * 60) % 60);
                document.getElementById("minuteur").textContent = `${minutes}m ${seconds}s`;
                setTimeout(lancerMinuteur, 1000); // Mise à jour chaque seconde
            } else {
                document.getElementById("minuteur").textContent = "Vote en cours...";
                // Facultatif : désactiver certaines interactions ou informer l'utilisateur
            }
        }

        lancerMinuteur();
    }
});
