<?php
require_once("modele/role.php");

class controleurRole {
    public static function changerRoleUtilisateur() {
        $title = "Groupes de l'utilisateur";
        include("vue/debut.php");
        include("vue/menu.html");
        $groupes = Role::changerRoleUser($_POST["idUtilisateur"],$_POST["idGroupe"],$_POST["idRole"]);
        if (!$groupes) {
            echo"<script>alert('ca marche pas');</script>";
        } else {
            Header('Location: '.$_SERVER['PHP_SELF']);
            Exit(); 

        }
        include("vue/fin.html");
    }
}
?>
