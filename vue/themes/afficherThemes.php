<h1>Thèmes du groupe</h1>

<?php
if (isset($isAdmin) && $isAdmin || isset($isMode)&& $isMode) {
    echo "<a href='routeur.php?controleur=controleurSignalement&action=afficherSignalements&idE=".$idGroupe."' class='btn-signalements'>Ajouter un théme</a>";
}

if (empty($themes)) {
    echo "<p>Aucun thème disponible.</p>";
} else {
    foreach ($themes as $theme) {
        $theme->afficher();
    }
}
?>

<?php
if (isset($isAdmin) && $isAdmin||isset($isMode)&& $isMode) {
    echo "<a href='routeur.php?controleur=controleurSignalement&action=afficherSignalements&idE=".$idGroupe."' class='btn-signalements'>Voir les signalements</a>";
}
?>

<button class='btn-retour' onclick="history.back()">Retour</button>


