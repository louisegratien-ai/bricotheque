<?php
// Connexion (F5) avec l'e-mail et le mot de passe.
require __DIR__ . '/../../inc/fonction.php';

// Un membre déjà connecté n'a rien à faire sur cette page
if (user()) {
    redirect(url('index.php'));
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();

    $email = trim(e($_POST['email'] ?? ''));
    $mdp = e($_POST['mdp'] ?? '');

    // F5 : la connexion se fait avec l'e-mail et le mot de passe
    $membre = requete('SELECT * FROM membres WHERE email = ?', [$email])->fetch();

    // Même message si l'e-mail est inconnu ou si le mot de passe est faux :
    // on ne donne aucun indice sur les comptes qui existent
    if ($membre && password_verify($mdp, $membre['mdp'])) {
        connecter($membre); // ne garde en session que l'id, le pseudo et le statut bénévole
        flash('Bonjour ' . $membre['pseudo'] . ', te revoilà !');
        redirect(url('index.php'));
    }
    $erreur = 'E-mail ou mot de passe incorrect.';
}

$titre = 'Connexion';
$metaDescription = "Connexion à l'espace membre de La Bricothèque pour réserver des outils et suivre ses emprunts.";
require __DIR__ . '/../../inc/header.php';
?>
<section class="carte formulaire">
    <h1>Connexion</h1>

    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="connexion.php">
        <?= csrf_champ() ?>

        <div class="champ">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= $email ?>" autocomplete="email">
        </div>

        <div class="champ">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-large">Se connecter</button>
    </form>

    <p class="centre">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</section>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
