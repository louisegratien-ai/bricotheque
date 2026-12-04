<?php
// Inscription (F4) : pseudo, e-mail et mot de passe. Chaque erreur est expliquée sous son champ
// et les valeurs déjà saisies sont conservées. RG1 : pseudo et e-mail uniques, mot de passe de 8 caractères dont un chiffre.
require __DIR__ . '/../../inc/fonction.php';

// Un membre déjà connecté n'a rien à faire sur cette page
if (user()) {
    redirect(url('index.php'));
}
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();

    // Échappement à l'entrée (méthode du projet) : les valeurs sont échappées dès leur réception
    $pseudo = trim(e($_POST['pseudo'] ?? ''));
    $email = trim(e($_POST['email'] ?? ''));
    // Pas de trim() sur le mot de passe : un espace en fait partie, et la connexion ne le retire pas
    $mdp = e($_POST['mdp'] ?? '');
    $mdp2 = e($_POST['mdp2'] ?? '');

    // RG1 : pseudo et email uniques, mot de passe de 8 caractères minimum dont un chiffre


    if ($pseudo === '') {
        $erreurs['pseudo'] = 'Le pseudo est obligatoire.';
    } elseif (!preg_match('/^[\p{L}0-9_-]{3,30}$/u', $pseudo)) {
        $erreurs['pseudo'] = 'Le pseudo doit contenir de 3 à 30 caractères : lettres, chiffres, tiret ou tiret bas.';
    } elseif (requete('SELECT COUNT(*) FROM membres WHERE pseudo = ?', [$pseudo])->fetchColumn() > 0) {
        $erreurs['pseudo'] = 'Ce pseudo est déjà utilisé, choisis-en un autre.';
    }

    if ($email === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide (exemple : nom@domaine.fr).";
    } elseif (requete('SELECT COUNT(*) FROM membres WHERE email = ?', [$email])->fetchColumn() > 0) {
        $erreurs['email'] = 'Un compte existe déjà avec cette adresse e-mail.';
    }

    if ($mdp === '') {
        $erreurs['mdp'] = 'Le mot de passe est obligatoire.';
    } elseif (mb_strlen($mdp) < 8) {
        $erreurs['mdp'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif (!preg_match('/\d/', $mdp)) {
        $erreurs['mdp'] = 'Le mot de passe doit contenir au moins un chiffre.';
    } elseif ($mdp !== $mdp2) {
        $erreurs['mdp2'] = 'Les deux mots de passe ne correspondent pas.';
    }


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
        redirect(url('index.php'));
    }
}

$titre = 'Créer un compte';
$metaDescription = "Création d'un compte gratuit sur La Bricothèque pour réserver des outils en ligne à Rouen. L'adhésion de 15 € par an se règle au local.";
require __DIR__ . '/../../inc/header.php';
?>
<section class="carte formulaire">
    <h1>Créer un compte</h1>

    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">Le formulaire contient des erreurs. Corrige les champs indiqués en rouge.</p>
    <?php endif; ?>

    <form method="post" action="inscription.php">
        <?= csrf_champ() ?>

        <div class="champ">
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" value="<?= ($pseudo ?? '') ?>" class="<?= classe_champ($erreurs, 'pseudo') ?>">
            <?= erreur_champ($erreurs, 'pseudo') ?>
        </div>

        <div class="champ">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= ($email ?? '')?>" class="<?= classe_champ($erreurs, 'email') ?>">
            <?= erreur_champ($erreurs, 'email') ?>
        </div>

        <div class="champ">
            <label for="mdp">Mot de passe <small>(8 caractères minimum, dont au moins un chiffre)</small></label>
            <input type="password" id="mdp" name="mdp" autocomplete="new-password" class="<?= classe_champ($erreurs, 'mdp') ?>">
            <?= erreur_champ($erreurs, 'mdp') ?>
        </div>

        <div class="champ">
            <label for="mdp2">Confirmation du mot de passe</label>
            <input type="password" id="mdp2" name="mdp2" autocomplete="new-password" class="<?= classe_champ($erreurs, 'mdp2') ?>">
            <?= erreur_champ($erreurs, 'mdp2') ?>
        </div>

        <button type="submit" class="btn btn-large">S'inscrire</button>
    </form>

    <p class="centre">Déjà membre ? <a href="connexion.php">Se connecter</a></p>
</section>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
