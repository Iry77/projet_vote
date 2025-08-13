<?php
require_once("config/connexion.php");
Connexion::connect();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$controleur = "controleurGroupe";
$action = "lireGroupesUtilisateur";

if (!isset($_SESSION['id_utilisateur'])) {
    if (!isset($_GET['action']) || !in_array($_GET['action'], ["formConnexion", "connexion", "formInscription", "inscription","deconnecterUtilisateurWErr","formConnexionWERR"])) {
        
        // Vérifier si l'action contient "WERR"
        if (isset($_GET['action']) && strpos($_GET['action'], 'WERR') !== false) {
            // Si l'action contient "WERR", rediriger vers le formulaire de connexionWERR
            require_once("controleur/controleurUtilisateur.php");
            header("Location: routeur.php?controleur=controleurUtilisateur&action=formConnexionWERR");
            exit;
        }

        // Sinon, rediriger vers le formulaire de connexion normal
        require_once("controleur/controleurUtilisateur.php");
        header("Location: routeur.php?controleur=controleurUtilisateur&action=formConnexion");
        exit; 
    }
}


$tableauControleurs = [
    "controleurUtilisateur",    
    "controleurGroupe", 
    "controleurTheme", 
    "controleurProposition", 
    "controleurSignalement", 
    "controleurInvitation",
    "controleurRole",
    "controleurVote"
];
$actionsAutorisees = [
    "controleurUtilisateur" => ["formConnexion", "connexion", "formInscription", "inscription", "formCreerGroupe", "Creer Groupe", "MonProfil", "formModifierInfoUtilisateur", "modifierProfil", "deconnecterUtilisateur","deconnecterUtilisateurWErr"],
    "controleurGroupe" => ["lireGroupesUtilisateur", "CreerGroupe", "lireUtilisateursDuGroupe"],
    "controleurTheme" => ["afficherThemes", "voirTheme", "afficherPropositions", "afficherCommentaires"],
    "controleurProposition" => ["afficherPropositions", "PropositionParId"],
    "controleurSignalement" => ["afficherSignalements", "creerSignalementCommentaire", "signalerProposition", "supprimerSignalement", "supprimerSignalementProposition", "afficherPSignalement"],
   "controleurInvitation"=> ["LireInvitations","AfficherFormulaireInvitation", "NouvelleInvitation", "AccepterInvitation", "RefuserInvitation"],
    "controleurRole" => ["changerRoleUtilisateur"],
    "controleurVote"=>["Voter","afficherPageVote"]
];

if (isset($_GET['controleur']) && in_array($_GET['controleur'], $tableauControleurs)) {
    $controleur = $_GET['controleur'];
}

$action = isset($_GET['action']) && in_array($_GET['action'], $actionsAutorisees[$controleur] ?? []) 
    ? $_GET['action'] 
    : "lireGroupesUtilisateur";
echo "<script>console.log('Controleur: " . $controleur . " Action: " . $action . "');</script>";

require_once("controleur/$controleur.php");
if (isset($_GET['idE'])) {
    $controleur::$action($_GET["idE"]);
} else {
    $controleur::$action();
}
?>
