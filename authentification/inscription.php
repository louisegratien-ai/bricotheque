<?php
require __DIR__ . '/../inc/functions.php';
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $erreurs = [];
    $pseudo = nettoyage($_POST['pseudo']);
    $email = nettoyage($_POST['email']);
    $mdp = nettoyage($_POST['mdp']);
    $regex = '/^(?=.*\d).{8,}$/u';

    if ($email === ''){
        $erreurs['email'] = "l'email est obligatoire.";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreurs['email'] = "l'email n'est pas valide.";
    }
    if ($pseudo === ''){
        $erreurs['pseudo'] = 'le pseudo est obligatoire';
    }
    if ($mdp === ''){
        $erreurs['mdp'] = 'le mot de passe est obligatoire';
    }elseif (!preg_match($regex, $mdp)){
        $erreurs['mdp'] = 'le mot de passe doit contenir au moins 8 caractères dont au moins 1 chiffre';
    }

    if (empty($erreurs)){
        $sql = "SELECT COUNT(`pseudo`) AS `total` FROM `membres` WHERE `membres`.`pseudo` = :pseudo";
        $nbPseudo = executeSql($pdo, $sql, (['pseudo' => $pseudo]))->fetch();
        $sql = "SELECT COUNT(`email`) AS `total` FROM `membres` WHERE `membres`.`email` = :email";
        $nbEmail = executeSql($pdo, $sql, (['email' => $email])) ->fetch();
        if ($nbEmail['total'] > 0){
            $erreurs['email'] = "l'email est déjà pris";
        }elseif ( $nbPseudo['total'] > 0){
            $erreurs['pseudo'] = "le pseudo est déjà pris";
        }else{

            $sql = "INSERT INTO `membres` (`pseudo`, `email`, `mdp`, `date_inscription`) VALUES (:pseudo, :email, :mdp, :date_inscription) ";
            try {
                executeSql($pdo, $sql, (['mdp' => mdpHash($mdp),
                    'pseudo' => $pseudo,
                    'email' => $email,
                    'date_inscription' => date('Y-m-d')
                ]));
                $sql = "SELECT * FROM `membres` WHERE `membres`.`pseudo` = :pseudo";
                $info = executeSql($pdo, $sql, (['pseudo' => $pseudo])) -> fetch();
                session_start();
                $_SESSION['id'] = $info['id'];
                $_SESSION['pseudo'] = $pseudo;
                $_SESSION['role'] = $info['benevole'] === 1 ? "benevole" : "adherent";
                header('location: accueil.php');
                exit;
            }catch (PDOException $e){
                echo $e->getMessage();
            }
        }

    }

}
?>
    <h2>formulaire ajout utilisateur</h2>
    <form action="inscription.php" method="post">
        <label for="">
            email
            <input type="email" name="email">
        </label>
        <label for="">
            mot de passe
            <input type="password" name="mdp">
        </label>
        <label for="">
            pseudo
            <input type="text" name="pseudo">
        </label>
        <input type="submit" value="envoyer">
    </form>

<?php var_dump($erreurs);
