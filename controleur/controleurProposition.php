<?php
require_once("modele/proposition.php");

class controleurProposition {
    public static function afficherPropositions($idTheme) {
        $title = "Proposition ";
        include("vue/debut.php");
        include("vue/menu.html");
        if(isset($idTheme)){
            $propositions = Proposition::getPropositionsByTheme($idTheme);
            if(!$propositions){
                require("vue/proposition/aucuneProposition.php");
            }else require("vue/proposition/afficherPropositions.php");
        }
        include("vue/fin.html");
    }

    public static function PropositionParId($idProposition) {
        $title = "Proposition Signaler";
        include("vue/debut.php");
        include("vue/menu.html");
        if(isset($idProposition)){
            $propositions = Proposition::getPropositionById($idProposition);
            if(!$propositions){
                require("vue/proposition/aucuneProposition.php");
            }else require("vue/proposition/affichagePropositionSignaler.php");
        }
        include("vue/fin.html");
    }
}

?>
