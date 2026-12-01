<?php
require __DIR__ . '/../inc/functions.php';
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $erreurs =[];
    $sql = "SELECT * FROM `membres` WHERE `membres`.`pseudo` = :pseudo";
    $recupPseudo = executeSql($pdo, $sql,['pseudo' =>  $_POST['pseudo']])-> fetch();
    $pseudoBase = $recupPseudo["pseudo"];
    $mdpBase = $recupPseudo["mdp"];
    if (password_verify($_POST["mdp"], $mdpBase) && $_POST["pseudo"] === $pseudoBase){
        session_start();
        $_SESSION["pseudo"]= $pseudoBase;
        $_SESSION["id"] = $recupPseudo["id"];
        $_SESSION["role"] = $recupPseudo["benevole"] === 1 ?  "benevole" : "adherent";
        header('location: accueil.php');
        exit();
    }else{
        echo "pseudo ou mot de passe incorrect";
    }

}
?>
<h1>Connexion</h1>

<form method="post" action="connexion.php">

    <div class="champ">
        <label for="pseudo">pseudo</label>
        <input id="pseudo" name="pseudo" autocomplete="pseudo">
    </div>

    <div class="champ">
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" autocomplete="current-password">
    </div>


    <button type="submit">Se connecter</button>

</form>