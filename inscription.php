<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/inc/functions.php';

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
                $sql = "SELECT `id` AS `id` FROM `membres` WHERE `membres`.`pseudo` = :pseudo";
                $id = executeSql($pdo, $sql, (['pseudo' => $pseudo])) -> fetch();
                session_start();
                $_SESSION['membres'] = [
                    'id' => $id['id'],
                    'pseudo' => $pseudo,
                ];
                header('location: accueil.php');
                exit;
            }catch (PDOException $e){
                echo $e->getMessage();
            }
        }

    }

}
?>
<h1>Créer un compte</h1>

<?php if (!empty($erreurs)): ?>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="inscription.php">
    <div>
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>">
    </div>

    <div>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>

    <div>
        <label for="mdp">Mot de passe (8 caractères minimum, dont 1 lettre, 1 chiffre et 1 caractère spécial)</label>
        <input type="password" id="mdp" name="mdp">
    </div>

    <button type="submit">S'inscrire</button>
</form>
