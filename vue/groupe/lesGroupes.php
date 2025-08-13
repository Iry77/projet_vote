<h2 class="TitreH2">Vos groupes</h2>

<?php
// Fonction pour convertir une couleur HEX en RGBA
function hexToRgba($hex, $alpha = 0.5) {
    // Si la couleur est en format court (ex: #FFF), la convertir en format long (#FFFFFF)
    if (strlen($hex) == 7) {
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
    } else {
        $r = hexdec(substr($hex, 1, 1).substr($hex, 1, 1));
        $g = hexdec(substr($hex, 2, 1).substr($hex, 2, 1));
        $b = hexdec(substr($hex, 3, 1).substr($hex, 3, 1));
    }

    // Retourner la couleur en format RGBA
    return "rgba($r, $g, $b, $alpha)";
}

foreach ($groupes as $grp) {
    // Convertir la couleur HEX en RGBA (ajout de l'opacité)
    $couleurBackground = hexToRgba($grp['couleurGroupe'], 0.6);  // Opacité de 0.6
    
    echo "<a class='lienAffichage' href='routeur.php?controleur=controleurTheme&action=afficherThemes&idE=".$grp["idGroupe"]."'>";
        echo "<section class='sectionAfficher' style='background-color: $couleurBackground;'>";  // Utilisation de la couleur RGBA
            echo "<h3>".$grp["nomGroupe"]."</h3>";
            echo "<p>Description : ".$grp["descriptionGroupe"]."</p>";
            if (Groupe::getRoleDansGroupe($grp["idGroupe"]) === 2) {
                echo "<a class='lienDansGroupe' href='routeur.php?controleur=controleurInvitation&action=AfficherFormulaireInvitation&idGroupe=".$grp["idGroupe"]."'>Inviter des utilisateurs à rejoindre ce groupe</a>";
                echo "<a class='lienDansGroupe' href='routeur.php?controleur=controleurGroupe&action=lireUtilisateursDuGroupe&idE=".$grp["idGroupe"]."'>Voir les utilisateurs</a>";
            }
        echo "</section>";
    echo "</a>";
}
?>
