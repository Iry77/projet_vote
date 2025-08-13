<?php
require_once("modele/vote.php");

class controleurvote {
    public static function Voter() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idProposition']) && isset($_POST['choix'])) {
            $idProposition = (int)$_POST['idProposition'];
            $idUtilisateur = $_SESSION['id_utilisateur'];  
            $choix = htmlspecialchars($_POST['choix']);
            if ($idProposition <= 0) {
                echo "Proposition invalide.";
                exit;
            }
            Vote::creerVote($idProposition, $choix);
            echo "<p>Votre vote a été pris en compte avec succès.</p>";
            exit; 
        } else {
            echo "Formulaire non soumis correctement.";
        }
    }
    
    public static function afficherPageVote() {
        if (!isset($_GET['idProposition'])) {
            echo "Proposition non trouvée.";
            return;
        }
        $title = "Vote";
        include("vue/debut.php");
        include("vue/menu.html");
    
        $idProposition = $_GET['idProposition'];
        $userVote = Vote::getVoteByUser($idProposition, $_SESSION['id_utilisateur']);
        if ($userVote) {
            echo "<p>Vous avez déjà voté pour cette proposition.</p>";
            self::afficherResultatsVote($idProposition);
        } else {
            include ("vue/formulaires/formVote.html");
        }
        include("vue/fin.html");
    }

    public static function afficherResultatsVote($idProposition) {
        $resultats = Vote::getResultatsVote($idProposition);
        $pour = $resultats['pour'];
        $contre = $resultats['contre'];

        echo "
        <h3>Résultats du vote</h3>
        <div id='resultatGraphique'>
            <div class='graphique-bar' style='width: ".($pour * 100 / ($pour + $contre))."%; background-color: green;'>
                <span>Pour: $pour</span>
            </div>
            <div class='graphique-bar' style='width: ".($contre * 100 / ($pour + $contre))."%; background-color: red;'>
                <span>Contre: $contre</span>
            </div>
        </div>
        ";
    }
}
?>
