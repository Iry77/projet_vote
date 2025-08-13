<h1>Propositions pour le thème</h1>

<?php
    foreach ($propositions as $proposition) {
        $proposition->afficher();
    }
?>
<button class='btn-retour' onclick="history.back()">Retour</button>

