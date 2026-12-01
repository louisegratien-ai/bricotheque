<?php
require __DIR__ . '/inc/fonction.php';

// Un membre déjà connecté n'a rien à faire sur cette page
if (user()) {
    redirect('index.php');
}

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();

    // Données gardées brutes : l'échappement se fait à l'affichage avec e()
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    // Le mot de passe n'est jamais modifié avant d'être hashé
    $mdp = $_POST['mdp'] ?? '';
    $mdp2 = $_POST['mdp2'] ?? '';

    // RG1 : pseudo et email uniques, mot de passe de 8 caractères minimum dont un chiffre
    $erreurs = erreurs_compte($pseudo, $email, $mdp, $mdp2);

    if (empty($erreurs)) {
        requete(
            'INSERT INTO membres (pseudo, email, mdp, date_inscription) VALUES (?, ?, ?, ?)',
            [$pseudo, $email, password_hash($mdp, PASSWORD_DEFAULT), date('Y-m-d')]
        );

        // On ne devient pas bénévole en s'inscrivant : ces comptes sont attribués par l'association
        connecter([
            'id' => db()->lastInsertId(),
            'pseudo' => $pseudo,
            'est_benevole' => 0,
        ]);
        flash('Bienvenue ' . $pseudo . ', ton compte est créé !');
        redirect('index.php');
    }
}

$titre = 'Créer un compte';
require __DIR__ . '/inc/header.php';
?>
<h1>Créer un compte</h1>

<form method="post" action="inscription.php">
    <?= csrf_champ() ?>

    <div class="champ">
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" class="<?= classe_champ($erreurs, 'pseudo') ?>">
        <?= erreur_champ($erreurs, 'pseudo') ?>
    </div>

    <div class="champ">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" class="<?= classe_champ($erreurs, 'email') ?>">
        <?= erreur_champ($erreurs, 'email') ?>
    </div>

    <div class="champ">
        <label for="mdp">Mot de passe (8 caractères minimum, dont au moins 1 chiffre)</label>
        <input type="password" id="mdp" name="mdp" autocomplete="new-password" class="<?= classe_champ($erreurs, 'mdp') ?>">
        <?= erreur_champ($erreurs, 'mdp') ?>
    </div>

    <div class="champ">
        <label for="mdp2">Confirmation du mot de passe</label>
        <input type="password" id="mdp2" name="mdp2" autocomplete="new-password" class="<?= classe_champ($erreurs, 'mdp2') ?>">
        <?= erreur_champ($erreurs, 'mdp2') ?>
    </div>

    <button type="submit" class="btn">S'inscrire</button>
</form>

<p>Déjà membre ? <a href="connexion.php">Se connecter</a></p>

<?php require __DIR__ . '/inc/footer.php'; ?>
